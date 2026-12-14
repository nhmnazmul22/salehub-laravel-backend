<?php

namespace Tests\Feature;

use App\Models\Unit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UnitTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test admin can create unit
     */
    public function test_admin_can_create_unit()
    {
        // Arrange
        $payload = [
            'key' => 'Kg',
            'value' => 1,
        ];

        // Act
        $response = $this->withHeaders($this->authHeaders())
            ->postJson(route('v1.units.store'), $payload);

        // Assert
        $response->assertStatus(201);
        $response->assertJson([
            'success' => true,
            'message' => 'Unit created successful',
        ]);
        $this->assertDatabaseHas('units', [
            'key' => 'Kg',
            'value' => 1,
        ]);
    }

    /**
     * Test admin can list all units
     */
    public function test_admin_can_list_unit()
    {
        // Arrange
        Unit::factory()->create();

        // Act
        $response = $this
            ->withHeaders($this->authHeaders())
            ->getJson(route('v1.units.index'));

        // Assert
        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Unit retrieved successful',
        ]);
        $response->assertJsonStructure([
            'success',
            'message',
            'data' => [
                '*' => [
                    'unitId',
                    'cuid',
                    'key',
                    'value',
                    'isActive',
                    'created_at',
                    'updated_at',
                ],
            ],
        ]);
    }

    /**
     * Test admin can show the specific unit
     */
    public function test_admin_can_show_unit()
    {
        // Arrange
        $unit = Unit::factory()->create();

        // Act
        $response = $this
            ->withHeaders($this->authHeaders())
            ->getJson(route('v1.units.show', [$unit->cuid]));

        // Assert
        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Unit retrieved successful',
        ]);
        $response->assertJsonStructure([
            'success',
            'message',
            'data' => [
                'unitId',
                'cuid',
                'key',
                'value',
                'isActive',
                'created_at',
                'updated_at',
            ],
        ]);
    }

    /**
     * Test admin can update unit
     */
    public function test_admin_can_update_unit()
    {
        // Arrange
        $unit = Unit::factory()->create();
        $updatePayload = [
            'key' => 'Gram',
            'value' => '1000',
            'isActive' => false,
        ];

        // Act
        $response = $this->withHeaders($this->authHeaders())
            ->putJson(route('v1.units.update', [$unit->cuid]), $updatePayload);

        // Assert
        $response->assertStatus(202);
        $response->assertJson([
            'success' => true,
            'message' => 'Unit updated successful',
        ]);
        $this->assertDatabaseHas('units', [
            'unitId' => $unit->unitId,
            'key' => 'Gram',
            'value' => '1000',
            'isActive' => false,
        ]);
    }

    /**
     * Test admin can delete unit
     */
    public function test_admin_can_delete_unit()
    {
        // Arrange
        $unit = Unit::factory()->create();

        // Act
        $response = $this->withHeaders($this->authHeaders())
            ->deleteJson(route('v1.units.destroy', [$unit->cuid]));

        // Assert
        $response->assertStatus(204);
        $this->assertSoftDeleted('units', [
            'unitId' => $unit->unitId,
        ]);
    }
}
