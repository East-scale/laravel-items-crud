<?php

namespace Tests\Feature;

use App\Models\Item;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ItemCrudTest extends TestCase
{
    use RefreshDatabase;

    public function setUp(): void
    {
        parent::setUp();
        // This runs before each test method
    }

    public function tearDown(): void
    {
        // This runs after each test method
        parent::tearDown();
    }

    public function test_items_index_displays_all_items()
    {
        // Create test items
        $item1 = Item::create(['summary' => 'Test Item 1', 'details' => 'Details for item 1']);
        $item2 = Item::create(['summary' => 'Test Item 2', 'details' => 'Details for item 2']);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Test Item 1');
        $response->assertSee('Test Item 2');
    }

    public function test_item_show_displays_single_item()
    {
        $item = Item::create(['summary' => 'Test Item', 'details' => 'Test details']);

        $response = $this->get("/items/{$item->id}");

        $response->assertStatus(200);
        $response->assertSee('Test Item');
        $response->assertSee('Test details');
    }

    public function test_item_create_form_displays()
    {
        $response = $this->get('/items/create');

        $response->assertStatus(200);
        $response->assertSee('Add New Item');
    }

    public function test_item_can_be_created()
    {
        $itemData = [
            'summary' => 'New Test Item',
            'details' => 'New test details'
        ];

        $response = $this->post('/items', $itemData);

        $this->assertDatabaseHas('items', $itemData);
        
        $item = Item::where('summary', 'New Test Item')->first();
        $response->assertRedirect("/items/{$item->id}");
    }

    public function test_item_edit_form_displays()
    {
        $item = Item::create(['summary' => 'Test Item', 'details' => 'Test details']);

        $response = $this->get("/items/{$item->id}/edit");

        $response->assertStatus(200);
        $response->assertSee('Edit Item');
        $response->assertSee('Test Item');
    }

    public function test_item_can_be_updated()
    {
        $item = Item::create(['summary' => 'Original Summary', 'details' => 'Original details']);

        $updatedData = [
            'summary' => 'Updated Summary',
            'details' => 'Updated details'
        ];

        $response = $this->put("/items/{$item->id}", $updatedData);

        $this->assertDatabaseHas('items', array_merge(['id' => $item->id], $updatedData));
        $response->assertRedirect("/items/{$item->id}");
    }

    public function test_item_can_be_deleted()
    {
        $item = Item::create(['summary' => 'Test Item', 'details' => 'Test details']);

        $response = $this->delete("/items/{$item->id}");

        $this->assertDatabaseMissing('items', ['id' => $item->id]);
        $response->assertRedirect('/');
    }

    public function test_item_validation_requires_summary()
    {
        $response = $this->post('/items', [
            'summary' => '',
            'details' => 'Test details'
        ]);

        $response->assertSessionHasErrors('summary');
    }

    public function test_item_validation_requires_details()
    {
        $response = $this->post('/items', [
            'summary' => 'Test Summary',
            'details' => ''
        ]);

        $response->assertSessionHasErrors('details');
    }
}