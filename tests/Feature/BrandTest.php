<?php

namespace Tests\Feature;

use App\Models\Brand;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BrandTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test admin can create brand
     */
    public function test_admin_can_create_brand()
    {
        // Arrange
        $payload = [
            'name' => 'Samsung',
            'shortName' => 'Samsung',
        ];

        // Act
        $response = $this->withHeaders($this->authHeaders())
            ->postJson(route('v1.brands.store'), $payload);

        // Assert
        $response->assertStatus(201);
        $response->assertJson([
            'success' => true,
            'message' => 'Brand created successful',
        ]);
        $this->assertDatabaseHas('brands', [
            'name' => 'Samsung',
            'shortName' => 'Samsung',
        ]);
    }

    /**
     * Test admin can list all brands
     */
    public function test_admin_can_list_brand()
    {
        // Arrange
        Brand::factory()->create();

        // Act
        $response = $this
            ->withHeaders($this->authHeaders())
            ->getJson(route('v1.brands.index'));

        // Assert
        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Brand retrieved successful',
        ]);
        $response->assertJsonStructure([
            'success',
            'message',
            'data' => [
                '*' => [
                    'brandId',
                    'cuid',
                    'name',
                    'shortName',
                    'isActive',
                    'created_at',
                    'updated_at',
                ],
            ],
        ]);
    }

    /**
     * Test admin can show the specific brand
     */
    public function test_admin_can_show_brand()
    {
        // Arrange
        $brand = Brand::factory()->create();

        // Act
        $response = $this
            ->withHeaders($this->authHeaders())
            ->getJson(route('v1.brands.show', [$brand->cuid]));

        // Assert
        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Brand retrieved successful',
        ]);
        $response->assertJsonStructure([
            'success',
            'message',
            'data' => [
                'brandId',
                'cuid',
                'name',
                'shortName',
                'isActive',
                'created_at',
                'updated_at',
            ],
        ]);
    }

    /**
     * Test admin can update brand
     */
    public function test_admin_can_update_brand()
    {
        // Arrange
        $brand = Brand::factory()->create();
        $updatePayload = [
            'name' => 'Samsung Electronics',
            'shortName' => 'Samsung',
            'isActive' => false,
        ];

        // Act
        $response = $this->withHeaders($this->authHeaders())
            ->putJson(route('v1.brands.update', [$brand->cuid]), $updatePayload);

        // Assert
        $response->assertStatus(202);
        $response->assertJson([
            'success' => true,
            'message' => 'Brand updated successful',
        ]);
        $this->assertDatabaseHas('brands', [
            'brandId' => $brand->brandId,
            'name' => 'Samsung Electronics',
            'shortName' => 'Samsung',
            'isActive' => false,
        ]);
    }

    /**
     * Test admin can delete brand
     */
    public function test_admin_can_delete_brand()
    {
        // Arrange
        $brand = Brand::factory()->create();

        // Act
        $response = $this->withHeaders($this->authHeaders())
            ->deleteJson(route('v1.brands.destroy', [$brand->cuid]));

        // Assert
        $response->assertStatus(204);
        $this->assertSoftDeleted('brands', [
            'brandId' => $brand->brandId,
        ]);
    }
}
