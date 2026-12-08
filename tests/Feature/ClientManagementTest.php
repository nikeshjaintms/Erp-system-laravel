<?php

namespace Tests\Feature;

use App\Models\clients;
use App\Models\User;
use App\Models\WorkOrder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class ClientManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        Permission::findOrCreate('manage-customers', 'web');

        $this->user = User::factory()->create();
        $this->user->givePermissionTo('manage-customers');
    }

    public function test_clients_index_page_can_be_rendered(): void
    {
        clients::create([
            'name' => 'Acme Corp',
            'email' => 'contact@acme.test',
            'phone' => '9876543210',
        ]);

        $response = $this->actingAs($this->user)->get(route('admin.clients.index'));

        $response->assertOk();
        $response->assertViewIs('admin.clients.index');
        $response->assertSee('Clients Directory');
    }

    public function test_clients_datatables_ajax_returns_json_with_pagination_and_search(): void
    {
        clients::create([
            'name' => 'Tata Steel Projects',
            'email' => 'tata@projects.com',
            'phone' => '9876543210',
            'gst_number' => '27AAACT0000A1Z5',
        ]);
        clients::create([
            'name' => 'Adani Ports Ltd',
            'email' => 'adani@ports.com',
            'phone' => '9123456780',
            'gst_number' => '24AAACA0000A1Z5',
        ]);

        $response = $this->actingAs($this->user)->getJson(route('admin.clients.index'), [
            'HTTP_X-Requested-With' => 'XMLHttpRequest',
        ]);

        $response->assertOk();
        $response->assertJsonStructure([
            'draw',
            'recordsTotal',
            'recordsFiltered',
            'data',
        ]);

        $searchResponse = $this->actingAs($this->user)->getJson(route('admin.clients.index', [
            'draw' => 1,
            'start' => 0,
            'length' => 10,
            'search' => ['value' => 'Tata Steel'],
        ]), [
            'HTTP_X-Requested-With' => 'XMLHttpRequest',
        ]);

        $searchResponse->assertOk();
        $json = $searchResponse->json();
        $this->assertEquals(1, $json['recordsFiltered']);
        $this->assertStringContainsString('Tata Steel Projects', $json['data'][0]['name']);
    }

    public function test_client_can_be_created_with_valid_10_digit_phone(): void
    {
        $payload = [
            'name' => 'Test Client Pvt Ltd',
            'email' => 'info@testclient.com',
            'phone' => '9988776655',
            'gst_number' => '27ABCDE1234F1Z5',
            'site_address' => 'Plot 42, Industrial Area, Pune',
            'permanent_address' => 'HQ Tower, Mumbai',
        ];

        $response = $this->actingAs($this->user)->post(route('admin.clients.store'), $payload);

        $response->assertRedirect(route('admin.clients.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('clients', [
            'name' => 'Test Client Pvt Ltd',
            'email' => 'info@testclient.com',
            'phone' => '9988776655',
        ]);
    }

    public function test_client_phone_must_be_exactly_10_digits(): void
    {
        $payloadShort = [
            'name' => 'Invalid Phone Client',
            'email' => 'invalid@example.com',
            'phone' => '98765', // only 5 digits
        ];

        $response = $this->actingAs($this->user)->post(route('admin.clients.store'), $payloadShort);
        $response->assertSessionHasErrors([
            'phone' => 'The Phone Number must be exactly 10 digits (e.g. 9876543210).',
        ]);

        $payloadAlpha = [
            'name' => 'Alpha Phone Client',
            'email' => 'alpha@example.com',
            'phone' => '98765ABCDE',
        ];

        $responseAlpha = $this->actingAs($this->user)->post(route('admin.clients.store'), $payloadAlpha);
        $responseAlpha->assertSessionHasErrors([
            'phone' => 'The Phone Number must be exactly 10 digits (e.g. 9876543210).',
        ]);
    }

    public function test_client_email_must_be_valid_email_format(): void
    {
        $payload = [
            'name' => 'Invalid Email Client',
            'email' => 'not-an-email',
            'phone' => '9876543210',
        ];

        $response = $this->actingAs($this->user)->post(route('admin.clients.store'), $payload);
        $response->assertSessionHasErrors([
            'email' => 'Please provide a valid email address (e.g. client@company.com).',
        ]);
    }

    public function test_client_can_be_updated(): void
    {
        $client = clients::create([
            'name' => 'Old Name Ltd',
            'email' => 'old@example.com',
            'phone' => '9876543210',
        ]);

        $response = $this->actingAs($this->user)->put(route('admin.clients.update', $client), [
            'name' => 'New Name Ltd',
            'email' => 'old@example.com',
            'phone' => '9999999999',
        ]);

        $response->assertRedirect(route('admin.clients.index'));
        $client->refresh();
        $this->assertEquals('New Name Ltd', $client->name);
        $this->assertEquals('9999999999', $client->phone);
    }

    public function test_client_can_be_deleted(): void
    {
        $client = clients::create([
            'name' => 'Delete Me',
            'email' => 'delete@example.com',
            'phone' => '9876543210',
        ]);

        $response = $this->actingAs($this->user)->delete(route('admin.clients.destroy', $client));

        $response->assertRedirect(route('admin.clients.index'));
        $this->assertDatabaseMissing('clients', [
            'id' => $client->id,
        ]);
    }

    public function test_client_create_show_edit_pages_and_duplicate_email_validation(): void
    {
        $this->actingAs($this->user)->get(route('admin.clients.create'))
            ->assertOk()
            ->assertViewIs('admin.clients.create');

        $client = clients::create([
            'name' => 'Unique Client Ltd',
            'email' => 'unique@client.com',
            'phone' => '9876543210',
        ]);

        $this->actingAs($this->user)->get(route('admin.clients.show', $client))
            ->assertOk()
            ->assertSee('Unique Client Ltd');

        $this->actingAs($this->user)->get(route('admin.clients.edit', $client))
            ->assertOk()
            ->assertViewIs('admin.clients.edit')
            ->assertSee('unique@client.com');

        $dupResponse = $this->actingAs($this->user)->post(route('admin.clients.store'), [
            'name' => 'Duplicate Email Client',
            'email' => 'unique@client.com',
            'phone' => '9123456789',
        ]);
        $dupResponse->assertSessionHasErrors(['email']);
    }

    public function test_gst_format_validation_and_linked_client_delete_protection(): void
    {
        $badGst = $this->actingAs($this->user)->post(route('admin.clients.store'), [
            'name' => 'Bad GST Client',
            'email' => 'badgst@client.com',
            'phone' => '9876543210',
            'gst_number' => 'INVALID-GST-123',
        ]);
        $badGst->assertSessionHasErrors(['gst_number']);

        $this->actingAs($this->user)->post(route('admin.clients.store'), [
            'name' => 'Valid Lowercase GST Client',
            'email' => 'validgst@client.com',
            'phone' => '9876543210',
            'gst_number' => '24abcde1234f1z5',
        ])->assertRedirect(route('admin.clients.index'));

        $client = clients::where('email', 'validgst@client.com')->firstOrFail();
        $this->assertEquals('24ABCDE1234F1Z5', $client->gst_number);

        WorkOrder::factory()->create(['client_id' => $client->id]);

        $this->actingAs($this->user)
            ->delete(route('admin.clients.destroy', $client))
            ->assertRedirect(route('admin.clients.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('clients', ['id' => $client->id]);
    }
}
