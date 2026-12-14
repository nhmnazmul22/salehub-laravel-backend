<?php

namespace Tests\Feature;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    private Category $category;

    public function setUp(): void
    {
        parent::setUp();

        $this->category = Category::factory()->create();
    }

    /**
     * Test admin can create new category
     */
    public function test_admin_can_create_new_category(): void
    {
        // Arrange
        $payload = [
            'name' => "Electronics",
            'image' => "https://330px-Arduino_ftdi_chip-1.jpg",
        ];
        // Act
        $response = $this->withHeaders($this->authHeaders())
            ->postJson(route('v1.categories.store'), $payload);

        // Assert
        $response->assertStatus(201);
        $response->assertJson([
            'success' => true,
            'message' => "Category successfully created"
        ]);
        $this->assertDatabaseHas('categories', [
            'name' => "Electronics",
            'image' => "https://330px-Arduino_ftdi_chip-1.jpg",
        ]);
    }


    /**
     * Test admin can create new child category
     */
    public function test_admin_can_create_new_child_category(): void
    {
        // Arrange
        $payload = [
            'name' => "Electronics",
            'image' => "https://330px-Arduino_ftdi_chip-1.jpg",
            'parentId' => $this->category->categoryId
        ];
        // Act
        $response = $this->withHeaders($this->authHeaders())
            ->postJson(route('v1.categories.store'), $payload);

        // Assert
        $response->assertStatus(201);
        $response->assertJson([
            'success' => true,
            'message' => "Category successfully created"
        ]);
        $this->assertDatabaseHas('categories', [
            'name' => "Electronics",
            'image' => "https://330px-Arduino_ftdi_chip-1.jpg",
            'parentId' => $this->category->categoryId
        ]);
    }

    /**
     * Test admin can list category with children
     */
    public function test_admin_can_list_category_with_children()
    {
        // Arrange
        $category2 = Category::factory()->create(['parentId' => $this->category->categoryId]);
        Category::factory()->create(['parentId' => $category2->categoryId]);

        // Act
        $response = $this->withHeaders($this->authHeaders())
            ->get(route('v1.categories.index'));

        // Assert
        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Category retrieved successfully'
        ]);

        $response->assertJsonStructure([
            'success',
            'message',
            'data' => [
                'meta' => [
                    'currentPage',
                    'lastPage',
                    'perPage',
                    'total'
                ],
                'result' => [
                    "*" => [
                        'categoryId',
                        'cuid',
                        'name',
                        'image',
                        'isActive',
                        'children' => [
                            "*" => [
                                'categoryId',
                                'cuid',
                                'name',
                                'image',
                                'isActive',
                                'children' => [
                                    '*' => [
                                        'categoryId',
                                        'cuid',
                                        'name',
                                        'image',
                                        'isActive',
                                        'created_at',
                                        'updated_at',
                                    ]
                                ],
                                'created_at',
                                'updated_at',
                            ]
                        ],
                        'created_at',
                        'updated_at',
                    ]
                ]
            ],
        ]);
    }

    /**
     * Test admin can show specific category with children
     */
    public function test_admin_can_show_specific_category_with_children()
    {
        // Arrange
        $parentCategory = Category::factory()->create(['name' => 'Parent category']);
        Category::factory()->create(['parentId' => $parentCategory->categoryId]);

        // Act
        $response = $this->withHeaders($this->authHeaders())
            ->get(route(
                'v1.categories.show',
                ['category' => $parentCategory]
            ));

        // Assert
        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Category retrieved successfully'
        ]);

        $response->assertJsonStructure([
            'success',
            'message',
            'data' => [
                'categoryId',
                'cuid',
                'name',
                'image',
                'isActive',
                'children' => [
                    "*" => [
                        'categoryId',
                        'cuid',
                        'name',
                        'image',
                        'isActive',
                        'children',
                        'created_at',
                        'updated_at',
                    ]
                ],
                'created_at',
                'updated_at',
            ],
        ]);
    }


    /**
     * Test admin can update specific category
     */
    public function test_admin_can_update_specific_category()
    {
        // Arrange
        $payload = [
            'name' => "Electronics",
            'image' => "https://330px-Arduino_ftdi_chip-1.jpg",
        ];
        // Act
        $response = $this->withHeaders($this->authHeaders())
            ->putJson(route(
                'v1.categories.update',
                ['category' => $this->category]
            ),
                $payload);

        // Assert
        $response->assertStatus(202);
        $response->assertJson([
            'success' => true,
            'message' => "Category update successful"
        ]);
        $this->assertDatabaseHas('categories', [
            'categoryId' => $this->category->categoryId,
            'name' => "Electronics",
            'image' => "https://330px-Arduino_ftdi_chip-1.jpg",
        ]);
    }


    /**
     * Test admin can delete specific category
     */
    public function test_admin_can_delete_specific_category()
    {
        // Arrange
        $category = Category::factory()->create(['name' => 'Testing category']);

        // Act
        $response = $this->withHeaders($this->authHeaders())
            ->deleteJson(route(
                'v1.categories.destroy',
                ['category' => $category]
            ));

        // Assert
        $response->assertStatus(204);

        $this->assertSoftDeleted('categories', [
            'categoryId' => $category->categoryId,
            'name' => "Testing category",
        ]);
    }


    /**
     * Test admin can't delete category when it have children
     */
    public function test_admin_can_delete_category_when_it_have_children()
    {
        // Arrange
        $category = Category::factory()->create(['name' => 'Testing category']);
        Category::factory()->create(['name' => 'child category', 'parentId' => $category->categoryId]);

        // Act
        $response = $this->withHeaders($this->authHeaders())
            ->deleteJson(route(
                'v1.categories.destroy',
                ['category' => $category]
            ));

        // Assert
        $response->assertStatus(422);
        $response->assertJson([
            'success' => false,
            'message' => 'Please remove the child category first.'
        ]);

        $this->assertDatabaseHas('categories', [
            'categoryId' => $category->categoryId,
            'name' => "Testing category",
        ]);
    }

}
