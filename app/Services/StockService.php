<?php

namespace App\Services;

use App\Enums\AdjustmentDirection;
use App\Enums\StockMovementType;
use App\Exceptions\InsufficientStockException;
use App\Models\Item;
use App\Models\ItemGodownStock;
use App\Models\StockMovement;
use App\Repositories\Contracts\ItemRepositoryInterface;
use App\Repositories\Contracts\StockMovementRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class StockService
{
    public function __construct(
        protected ItemRepositoryInterface $itemRepository,
        protected StockMovementRepositoryInterface $stockMovementRepository
    ) {}

    /**
     * Post an atomic stock movement with concurrency protection and optional godown isolation.
     *
     * @throws InsufficientStockException
     * @throws InvalidArgumentException
     */
    public function postMovement(
        Item $item,
        StockMovementType $type,
        float $quantity,
        ?string $remarks = null,
        ?Model $reference = null,
        ?int $userId = null,
        ?AdjustmentDirection $adjustmentDirection = null,
        ?int $godownId = null
    ): StockMovement {
        if ($quantity <= 0) {
            throw new InvalidArgumentException('Stock movement quantity must be greater than zero.');
        }

        return DB::transaction(function () use ($item, $type, $quantity, $remarks, $reference, $userId, $adjustmentDirection, $godownId) {
            /** @var Item $lockedItem */
            $lockedItem = $this->itemRepository->findForUpdate($item->id);

            if (! $lockedItem) {
                throw new InvalidArgumentException("Item #{$item->id} could not be locked for stock transaction.");
            }

            $currentBalance = (float) $lockedItem->current_stock;
            $isInbound = $type->isInbound($adjustmentDirection);
            $effectiveGodownId = $godownId;

            if ($effectiveGodownId !== null) {
                $hasGodownTracking = ItemGodownStock::where('item_id', $lockedItem->id)->exists();

                if ($isInbound) {
                    $godownStock = $this->lockOrCreateGodownStock($lockedItem->id, $effectiveGodownId);
                    $godownStock->update([
                        'current_stock' => round((float) $godownStock->current_stock + $quantity, 4),
                    ]);
                } elseif ($hasGodownTracking) {
                    $godownStock = $this->lockOrCreateGodownStock($lockedItem->id, $effectiveGodownId);
                    $godownBalance = (float) $godownStock->current_stock;

                    if ($quantity > $godownBalance) {
                        throw new InsufficientStockException(
                            "{$lockedItem->name} (Godown #{$effectiveGodownId})",
                            $godownBalance,
                            $quantity
                        );
                    }

                    $godownStock->update([
                        'current_stock' => round($godownBalance - $quantity, 4),
                    ]);
                } else {
                    // Item has only unallocated opening/global stock: draw from unallocated ledger bucket
                    $effectiveGodownId = null;
                }
            }

            if (! $isInbound) {
                if ($quantity > $currentBalance) {
                    throw new InsufficientStockException($lockedItem->name, $currentBalance, $quantity);
                }
                $newBalance = round($currentBalance - $quantity, 4);
            } else {
                $newBalance = round($currentBalance + $quantity, 4);
            }

            $this->itemRepository->update($lockedItem, [
                'current_stock' => $newBalance,
            ]);

            $movement = $this->stockMovementRepository->create([
                'item_id' => $lockedItem->id,
                'godown_id' => $effectiveGodownId,
                'type' => $type,
                'adjustment_direction' => $adjustmentDirection,
                'quantity' => $quantity,
                'balance_after' => $newBalance,
                'reference_type' => $reference ? $reference->getMorphClass() : null,
                'reference_id' => $reference?->getKey(),
                'remarks' => $remarks,
                'created_by' => $userId ?? auth()->id(),
            ]);

            activity()
                ->performedOn($lockedItem)
                ->causedBy($userId ?? auth()->user())
                ->withProperties([
                    'type' => $type->value,
                    'direction' => $adjustmentDirection?->value,
                    'godown_id' => $effectiveGodownId,
                    'quantity' => $quantity,
                    'balance_after' => $newBalance,
                    'remarks' => $remarks,
                ])
                ->log("Posted {$type->value} stock movement of {$quantity} {$lockedItem->unit} for item {$lockedItem->item_code}");

            $item->current_stock = $newBalance;

            return $movement;
        });
    }

    /**
     * Atomically adjust stock balance (global or per-godown) to a specific target quantity.
     *
     * @throws InsufficientStockException
     * @throws InvalidArgumentException
     */
    public function adjustStock(Item $item, float $newQuantity, string $reason, ?int $userId = null, ?int $godownId = null): StockMovement
    {
        if ($newQuantity < 0) {
            throw new InvalidArgumentException('New stock quantity cannot be negative.');
        }

        return DB::transaction(function () use ($item, $newQuantity, $reason, $userId, $godownId) {
            $lockedItem = $this->itemRepository->findForUpdate($item->id);
            if (! $lockedItem) {
                throw new InvalidArgumentException("Item #{$item->id} not found.");
            }

            if ($godownId !== null) {
                $godownStock = $this->lockOrCreateGodownStock($lockedItem->id, $godownId);
                $currentStock = (float) $godownStock->current_stock;
            } else {
                $currentStock = (float) $lockedItem->current_stock;
            }

            $delta = round($newQuantity - $currentStock, 4);

            if ($delta == 0.0) {
                throw new InvalidArgumentException("New quantity ({$newQuantity}) is identical to current stock level.");
            }

            $direction = $delta > 0 ? AdjustmentDirection::Increase : AdjustmentDirection::Decrease;

            return $this->postMovement(
                item: $lockedItem,
                type: StockMovementType::Adjustment,
                quantity: abs($delta),
                remarks: $reason,
                reference: null,
                userId: $userId,
                adjustmentDirection: $direction,
                godownId: $godownId
            );
        });
    }

    /**
     * Get current stock for an item within a specific godown.
     */
    public function getGodownStock(Item|int $item, int $godownId): float
    {
        $itemId = $item instanceof Item ? $item->id : $item;

        return (float) (ItemGodownStock::where('item_id', $itemId)
            ->where('godown_id', $godownId)
            ->value('current_stock') ?? 0.0);
    }

    /**
     * Retrieve paginated movement history for an item.
     *
     * @param  array<string, mixed>  $filters
     */
    public function getMovementHistory(Item $item, array $filters = []): LengthAwarePaginator
    {
        return $this->stockMovementRepository->historyForItem($item, $filters);
    }

    protected function lockOrCreateGodownStock(int $itemId, int $godownId): ItemGodownStock
    {
        $record = ItemGodownStock::where('item_id', $itemId)
            ->where('godown_id', $godownId)
            ->lockForUpdate()
            ->first();

        if ($record) {
            return $record;
        }

        ItemGodownStock::create([
            'item_id' => $itemId,
            'godown_id' => $godownId,
            'current_stock' => 0,
        ]);

        /** @var ItemGodownStock */
        return ItemGodownStock::where('item_id', $itemId)
            ->where('godown_id', $godownId)
            ->lockForUpdate()
            ->firstOrFail();
    }
}
