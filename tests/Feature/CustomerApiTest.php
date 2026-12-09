<?php

namespace Tests\Feature;

use App\Models\Customer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_customers(): void
    {
        $customer = Customer::create([
            'name' => 'Jane Customer',
            'email' => 'jane@example.com',
            'phone_number' => '555-0100',
            'address' => '1 Example Street',
        ]);

        $this->getJson('/api/customers')
            ->assertOk()
            ->assertJsonPath('data.0.id', $customer->getKey())
            ->assertJsonPath('data.0.email', 'jane@example.com')
            ->assertJsonPath('meta.total', 1);
    }

    public function test_index_searches_customers_by_name_email_phone_and_address(): void
    {
        Customer::create([
            'name' => 'Jane Customer',
            'email' => 'jane@example.com',
            'phone_number' => '555-0100',
            'address' => '1 Example Street',
        ]);

        foreach (['Jane', 'jane@example.com', '555-0100', 'Example Street'] as $term) {
            $this->getJson('/api/customers?search='.urlencode($term))
                ->assertOk()
                ->assertJsonPath('meta.total', 1)
                ->assertJsonPath('data.0.email', 'jane@example.com');
        }
    }

    public function test_store_creates_a_customer(): void
    {
        $this->postJson('/api/customers', [
            'name' => 'Jane Customer',
            'email' => 'jane@example.com',
            'phone_number' => '555-0100',
            'address' => '1 Example Street',
        ])
            ->assertCreated()
            ->assertJsonPath('data.name', 'Jane Customer')
            ->assertJsonPath('data.phone_number', '555-0100');

        $this->assertDatabaseHas('customers', [
            'email' => 'jane@example.com',
            'phone_number' => '555-0100',
        ]);
    }

    public function test_store_validates_required_customer_fields(): void
    {
        $this->postJson('/api/customers', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'phone_number']);
    }

    public function test_show_returns_the_requested_customer(): void
    {
        $customer = Customer::create([
            'name' => 'Jane Customer',
            'email' => 'jane@example.com',
            'phone_number' => '555-0100',
            'address' => null,
        ]);

        $this->getJson('/api/customers/'.$customer->getKey())
            ->assertOk()
            ->assertJsonPath('data.id', $customer->getKey())
            ->assertJsonPath('data.email', 'jane@example.com');
    }

    public function test_update_changes_customer_fields(): void
    {
        $customer = Customer::create([
            'name' => 'Jane Customer',
            'email' => 'jane@example.com',
            'phone_number' => '555-0100',
            'address' => 'Old address',
        ]);

        $this->patchJson('/api/customers/'.$customer->getKey(), [
            'name' => 'Jane Updated',
            'phone_number' => '555-0199',
            'address' => 'New address',
        ])
            ->assertOk()
            ->assertJsonPath('data.name', 'Jane Updated')
            ->assertJsonPath('data.phone_number', '555-0199')
            ->assertJsonPath('data.address', 'New address');

        $this->assertDatabaseHas('customers', [
            'id' => $customer->getKey(),
            'name' => 'Jane Updated',
            'phone_number' => '555-0199',
            'address' => 'New address',
        ]);
    }

    public function test_update_rejects_an_email_used_by_another_customer(): void
    {
        $customer = Customer::create([
            'name' => 'Jane Customer',
            'email' => 'jane@example.com',
            'phone_number' => '555-0100',
            'address' => null,
        ]);
        Customer::create([
            'name' => 'John Customer',
            'email' => 'john@example.com',
            'phone_number' => '555-0101',
            'address' => null,
        ]);

        $this->patchJson('/api/customers/'.$customer->getKey(), [
            'email' => 'john@example.com',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('email');
    }

    public function test_destroy_deletes_the_customer(): void
    {
        $customer = Customer::create([
            'name' => 'Jane Customer',
            'email' => 'jane@example.com',
            'phone_number' => '555-0100',
            'address' => null,
        ]);

        $this->deleteJson('/api/customers/'.$customer->getKey())
            ->assertOk()
            ->assertJsonPath('message', 'Data Berhasil Dihapus');

        $this->assertDatabaseMissing('customers', ['id' => $customer->getKey()]);
    }
}
