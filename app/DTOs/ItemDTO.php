<?php

namespace App\DTOs;

use App\Http\Requests\Items\StoreItemRequest;
use App\Http\Requests\Items\UpdateItemRequest;
use App\Models\Item;

readonly class ItemDTO
{
    public function __construct(
        public string $item_code,
        public string $name,
        public ?string $description = null,
        public string $unit = 'PCS',
        public ?string $category = null,
        public float $opening_stock = 0.0,
        public ?string $opening_stock_date = null,
        public float $reorder_level = 0.0,
        public float $cost_price = 0.0,
        public float $unit_price = 0.0,
        public bool $is_active = true,
    ) {}

    /**
     * Instantiate DTO from a Store or Update FormRequest.
     */
    public static function fromRequest(StoreItemRequest|UpdateItemRequest $request): self
    {
        $validated = $request->validated();
        $routeItem = $request->route('item');
        $existingItem = $routeItem instanceof Item ? $routeItem : null;

        $unit = ! empty($validated['unit'])
            ? strtoupper((string) $validated['unit'])
            : ($existingItem?->unit ?? 'PCS');

        return new self(
            item_code: strtoupper((string) $validated['item_code']),
            name: (string) $validated['name'],
            description: $validated['description'] ?? $existingItem?->description ?? null,
            unit: $unit,
            category: $validated['category'] ?? $existingItem?->category ?? null,
            opening_stock: (float) ($validated['opening_stock'] ?? $existingItem?->opening_stock ?? 0),
            opening_stock_date: $validated['opening_stock_date'] ?? $existingItem?->opening_stock_date ?? now()->toDateString(),
            reorder_level: (float) ($validated['reorder_level'] ?? $existingItem?->reorder_level ?? 0),
            cost_price: (float) ($validated['cost_price'] ?? $existingItem?->cost_price ?? 0),
            unit_price: (float) ($validated['unit_price'] ?? $existingItem?->unit_price ?? 0),
            is_active: $request->has('is_active') ? $request->boolean('is_active') : ($existingItem?->is_active ?? true),
        );
    }

    /**
     * Convert DTO to array for model persistence.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'item_code' => $this->item_code,
            'name' => $this->name,
            'description' => $this->description,
            'unit' => $this->unit,
            'category' => $this->category,
            'opening_stock' => $this->opening_stock,
            'opening_stock_date' => $this->opening_stock_date,
            'reorder_level' => $this->reorder_level,
            'cost_price' => $this->cost_price,
            'unit_price' => $this->unit_price,
            'is_active' => $this->is_active,
        ];
    }
}
