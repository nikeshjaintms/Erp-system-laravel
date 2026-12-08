<?php

namespace Tests\Feature;

use App\Enums\StockMovementType;
use App\Models\ClientIssue;
use App\Models\clients;
use App\Models\Godown;
use App\Models\Item;
use App\Models\User;
use App\Services\StockService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class GodownManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        Permission::findOrCreate('manage-inventory', 'web');

        $this->user = User::factory()->create();
        $this->user->givePermissionTo('manage-inventory');
    }

    public function test_godown_index_page_renders_successfully(): void
    {
        $godown = Godown::factory()->create([
            'name' => 'Gandhinagar Depot',
            'code' => 'GDN-GNR',
        ]);

        $response = $this->actingAs($this->user)->get(route('admin.godowns.index'));

        $response->assertOk();
        $response->assertViewIs('admin.godowns.index');
        $response->assertSee('Godown Master');
    }

    public function test_godown_datatables_ajax_returns_json(): void
    {
        Godown::factory()->count(3)->create();

        $response = $this->actingAs($this->user)->getJson(route('admin.godowns.index'), [
            'HTTP_X-Requested-With' => 'XMLHttpRequest',
        ]);

        $response->assertOk();
        $response->assertJsonStructure([
            'draw',
            'recordsTotal',
            'recordsFiltered',
            'data',
        ]);
    }

    public function test_godown_create_page_renders_successfully(): void
    {
        $response = $this->actingAs($this->user)->get(route('admin.godowns.create'));

        $response->assertOk();
        $response->assertViewIs('admin.godowns.create');
        $response->assertSee('Create New Warehouse / Godown Facility');
    }

    public function test_can_store_new_godown(): void
    {
        $payload = [
            'name' => 'Rajkot Shuttering Yard',
            'code' => 'SHT-RJK',
            'city' => 'Rajkot',
            'address' => 'Metoda GIDC Gate #2, Rajkot, Gujarat',
            'incharge_name' => 'Bhavin Mehta',
            'contact_number' => '9825112233',
            'is_active' => true,
            'notes' => 'New scaffolding storage hub for Saurashtra region',
        ];

        $response = $this->actingAs($this->user)->post(route('admin.godowns.store'), $payload);

        $response->assertRedirect(route('admin.godowns.index'));
        $this->assertDatabaseHas('godowns', [
            'code' => 'SHT-RJK',
            'name' => 'Rajkot Shuttering Yard',
            'city' => 'Rajkot',
        ]);
    }

    public function test_can_update_godown(): void
    {
        $godown = Godown::factory()->create([
            'name' => 'Old Yard Name',
            'code' => 'OLD-01',
            'city' => 'Surat',
        ]);

        $payload = [
            'name' => 'Surat Central Mega Godown',
            'code' => 'OLD-01',
            'city' => 'Surat East',
            'address' => 'Hazira Highway, Surat',
            'incharge_name' => 'Ketan Dave',
            'contact_number' => '9825445566',
            'is_active' => true,
        ];

        $response = $this->actingAs($this->user)->put(route('admin.godowns.update', $godown), $payload);

        $response->assertRedirect(route('admin.godowns.index'));
        $this->assertDatabaseHas('godowns', [
            'id' => $godown->id,
            'name' => 'Surat Central Mega Godown',
            'city' => 'Surat East',
        ]);
    }

    public function test_can_delete_godown(): void
    {
        $godown = Godown::factory()->create([
            'name' => 'Temporary Depot',
            'code' => 'TMP-99',
        ]);

        $response = $this->actingAs($this->user)->delete(route('admin.godowns.destroy', $godown));

        $response->assertRedirect(route('admin.godowns.index'));
        $this->assertDatabaseMissing('godowns', [
            'id' => $godown->id,
        ]);
    }

    public function test_issue_to_client_create_page_fetches_godowns_from_godown_master(): void
    {
        $customGodown = Godown::factory()->create([
            'name' => 'Navsari Regional Storehouse',
            'code' => 'NAV-01',
            'city' => 'Navsari',
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->user)->get(route('admin.issue-to-client.create'));

        $response->assertOk();
        $response->assertSee('Navsari Regional Storehouse');
    }

    public function test_godown_edit_page_and_linked_issue_delete_protection(): void
    {
        $godown = Godown::factory()->create([
            'name' => 'Protected Yard',
            'code' => 'PRT-01',
        ]);

        $this->actingAs($this->user)->get(route('admin.godowns.edit', $godown))
            ->assertOk()
            ->assertViewIs('admin.godowns.edit')
            ->assertSee('Protected Yard');

        $client = clients::create([
            'name' => 'Linked Client',
            'email' => 'linked@client.com',
            'phone' => '9876543210',
        ]);

        ClientIssue::create([
            'issue_no' => 'SHI-LINK-1',
            'date' => now()->toDateString(),
            'client_id' => $client->id,
            'godown_id' => $godown->id,
            'godown' => $godown->name,
            'total_quantity' => 10,
            'status' => 'Dispatched',
        ]);

        $deleteResponse = $this->actingAs($this->user)->delete(route('admin.godowns.destroy', $godown));
        $deleteResponse->assertRedirect(route('admin.godowns.index'));
        $deleteResponse->assertSessionHas('error');
        $this->assertDatabaseHas('godowns', ['id' => $godown->id]);

        // Also protected when stock movements exist against the godown
        $stockGodown = Godown::factory()->create(['name' => 'Stocked Yard', 'code' => 'STK-99']);
        $item = Item::factory()->create(['current_stock' => 0]);
        app(StockService::class)->postMovement(
            item: $item,
            type: StockMovementType::Received,
            quantity: 25,
            remarks: 'Initial yard receipt',
            godownId: $stockGodown->id
        );

        $this->actingAs($this->user)
            ->delete(route('admin.godowns.destroy', $stockGodown))
            ->assertRedirect(route('admin.godowns.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('godowns', ['id' => $stockGodown->id]);
    }
}
