<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Device;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class DeviceTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate');
    }

    protected function createUser(): User
    {
        return User::factory()->create();
    }

    protected function createDevice(User $user, array $attributes = []): array
    {
        $data = array_merge([
            'name' => $this->faker->word,
            'location' => $this->faker->city,
            'purchase_date' => $this->faker->date(),
            'in_use' => false,
            'user_id' => $user->id
        ], $attributes);

        return Device::create($data);
    }

    public function test_user_can_create_device()
    {
        $user = $this->createUser();
        Sanctum::actingAs($user);

        $deviceData = [
            'name' => 'iPhone 15',
            'location' => 'Escritório',
            'purchase_date' => '2023-01-01',
            'in_use' => false
        ];

        $response = $this->postJson('/api/devices', $deviceData);

        $response->assertStatus(201)
                 ->assertJson([
                     'success' => true,
                     'message' => 'Device created successfully'
                 ]);

        $this->assertDatabaseHas('devices', [
            'name' => 'iPhone 15',
            'location' => 'Escritório',
            'user_id' => $user->id
        ]);
    }

    public function test_device_creation_requires_name()
    {
        $user = $this->createUser();
        Sanctum::actingAs($user);

        $response = $this->postJson('/api/devices', [
            'location' => 'Escritório',
            'purchase_date' => '2023-01-01'
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['name']);
    }

    public function test_device_creation_requires_location()
    {
        $user = $this->createUser();
        Sanctum::actingAs($user);

        $response = $this->postJson('/api/devices', [
            'name' => 'iPhone 15',
            'purchase_date' => '2023-01-01'
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['location']);
    }

    public function test_purchase_date_cannot_be_future()
    {
        $user = $this->createUser();
        Sanctum::actingAs($user);

        $futureDate = now()->addDays(1)->format('Y-m-d');

        $response = $this->postJson('/api/devices', [
            'name' => 'iPhone 15',
            'location' => 'Escritório',
            'purchase_date' => $futureDate
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['purchase_date']);
    }

    public function test_user_can_list_their_devices()
    {
        $user = $this->createUser();
        $otherUser = $this->createUser();
        
        Sanctum::actingAs($user);

        // Create devices for user
        $this->createDevice($user, ['name' => 'Device 1']);
        $this->createDevice($user, ['name' => 'Device 2']);
        
        // Create device for other user (should not appear)
        $this->createDevice($otherUser, ['name' => 'Other Device']);

        $response = $this->getJson('/api/devices');

        $response->assertStatus(200)
                 ->assertJson([
                     'success' => true,
                     'message' => 'Devices retrieved successfully'
                 ]);

        $data = $response->json('data.data');
        $this->assertCount(2, $data);
    }

    public function test_user_can_filter_devices_by_in_use()
    {
        $user = $this->createUser();
        Sanctum::actingAs($user);

        $this->createDevice($user, ['name' => 'Device In Use', 'in_use' => true]);
        $this->createDevice($user, ['name' => 'Device Not In Use', 'in_use' => false]);

        $response = $this->getJson('/api/devices?in_use=1');

        $response->assertStatus(200);
        $data = $response->json('data.data');
        $this->assertCount(1, $data);
        $this->assertEquals('Device In Use', $data[0]['name']);
    }

    public function test_user_can_filter_devices_by_location()
    {
        $user = $this->createUser();
        Sanctum::actingAs($user);

        $this->createDevice($user, ['location' => 'Escritório']);
        $this->createDevice($user, ['location' => 'Casa']);

        $response = $this->getJson('/api/devices?location=Escritório');

        $response->assertStatus(200);
        $data = $response->json('data.data');
        $this->assertCount(1, $data);
        $this->assertEquals('Escritório', $data[0]['location']);
    }

    public function test_user_can_update_their_device()
    {
        $user = $this->createUser();
        Sanctum::actingAs($user);

        $device = $this->createDevice($user);

        $updateData = [
            'name' => 'Updated Device',
            'location' => 'Updated Location',
            'purchase_date' => '2023-02-01',
            'in_use' => true
        ];

        $response = $this->putJson("/api/devices/{$device['id']}", $updateData);

        $response->assertStatus(200)
                 ->assertJson([
                     'success' => true,
                     'message' => 'Device updated successfully'
                 ]);

        $this->assertDatabaseHas('devices', [
            'id' => $device['id'],
            'name' => 'Updated Device',
            'location' => 'Updated Location'
        ]);
    }

    public function test_user_cannot_update_other_users_device()
    {
        $user = $this->createUser();
        $otherUser = $this->createUser();
        
        $device = $this->createDevice($otherUser);
        
        Sanctum::actingAs($user);

        $response = $this->putJson("/api/devices/{$device['id']}", [
            'name' => 'Updated Device',
            'location' => 'Updated Location',
            'purchase_date' => '2023-02-01'
        ]);

        $response->assertStatus(404);
    }

    public function test_user_can_soft_delete_their_device()
    {
        $user = $this->createUser();
        Sanctum::actingAs($user);

        $device = $this->createDevice($user);

        $response = $this->deleteJson("/api/devices/{$device['id']}");

        $response->assertStatus(200)
                 ->assertJson([
                     'success' => true,
                     'message' => 'Device deleted successfully'
                 ]);

        $this->assertDatabaseHas('devices', [
            'id' => $device['id']
        ]);

        $this->assertDatabaseMissing('devices', [
            'id' => $device['id'],
            'deleted_at' => null
        ]);
    }

    public function test_user_can_toggle_device_usage()
    {
        $user = $this->createUser();
        Sanctum::actingAs($user);

        $device = $this->createDevice($user, ['in_use' => false]);

        $response = $this->patchJson("/api/devices/{$device['id']}/use");

        $response->assertStatus(200)
                 ->assertJson([
                     'success' => true,
                     'message' => 'Device status updated successfully'
                 ]);

        $this->assertDatabaseHas('devices', [
            'id' => $device['id'],
            'in_use' => true
        ]);
    }

    public function test_unauthenticated_user_cannot_access_devices()
    {
        $response = $this->getJson('/api/devices');
        $response->assertStatus(401);
    }
}
