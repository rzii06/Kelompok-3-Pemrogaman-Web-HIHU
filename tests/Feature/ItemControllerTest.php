<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ItemControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_store_item(): void
    {
        $response = $this->post(route('items.store'), [
            'name' => 'Proyektor',
        ]);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseCount('items', 0);
    }

    public function test_authenticated_user_can_create_update_and_delete_item(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Audio Visual']);

        $storeResponse = $this->actingAs($user)->post(route('items.store'), [
            'category_id' => $category->id,
            'item_code' => 'AVS-001',
            'name' => 'Proyektor Epson EB-X500',
            'stock' => 5,
            'condition' => 'baik',
        ]);

        $storeResponse->assertRedirect(route('items.index'))
            ->assertSessionHas('success');

        $item = Item::where('item_code', 'AVS-001')->firstOrFail();

        $updateResponse = $this->actingAs($user)->put(route('items.update', $item), [
            'category_id' => $category->id,
            'item_code' => 'AVS-001',
            'name' => 'Proyektor Epson EB-X500 Baru',
            'stock' => 4,
            'condition' => 'rusak_ringan',
        ]);

        $updateResponse->assertRedirect(route('items.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('items', [
            'id' => $item->id,
            'name' => 'Proyektor Epson EB-X500 Baru',
            'stock' => 4,
            'condition' => 'rusak_ringan',
        ]);

        $deleteResponse = $this->actingAs($user)->delete(route('items.destroy', $item));

        $deleteResponse->assertRedirect(route('items.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('items', ['id' => $item->id]);
    }

    public function test_store_item_validates_unique_item_code_and_condition_enum(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Elektronik']);
        Item::create([
            'category_id' => $category->id,
            'item_code' => 'ELK-001',
            'name' => 'Multimeter',
            'stock' => 3,
            'condition' => 'baik',
        ]);

        $response = $this->actingAs($user)
            ->from(route('items.create'))
            ->post(route('items.store'), [
                'category_id' => $category->id,
                'item_code' => 'ELK-001',
                'name' => 'Multimeter Duplikat',
                'stock' => -1,
                'condition' => 'hancur',
            ]);

        $response->assertRedirect(route('items.create'))
            ->assertSessionHasErrors(['item_code', 'stock', 'condition']);
    }

    public function test_cannot_delete_item_with_active_borrowed_loan(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Perlengkapan']);
        $item = Item::create([
            'category_id' => $category->id,
            'item_code' => 'PRL-001',
            'name' => 'Tripod',
            'stock' => 2,
            'condition' => 'baik',
        ]);

        Loan::create([
            'user_id' => $user->id,
            'item_id' => $item->id,
            'borrower_name' => 'Rizky',
            'borrower_nim' => '220411100045',
            'borrower_phone' => '081234567890',
            'quantity' => 1,
            'loan_date' => now()->toDateString(),
            'return_date' => null,
            'status' => 'dipinjam',
        ]);

        $response = $this->actingAs($user)->delete(route('items.destroy', $item));

        $response->assertRedirect(route('items.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('items', ['id' => $item->id]);
    }

    public function test_items_index_supports_search_and_create_edit_pages_render_categories(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Elektronik']);
        $oscilloscope = Item::create([
            'category_id' => $category->id,
            'item_code' => 'ELK-001',
            'name' => 'Oscilloscope Rigol',
            'stock' => 4,
            'condition' => 'baik',
        ]);
        Item::create([
            'category_id' => $category->id,
            'item_code' => 'ELK-002',
            'name' => 'Multimeter Fluke',
            'stock' => 8,
            'condition' => 'rusak_ringan',
        ]);

        $this->actingAs($user)->get(route('items.index', ['search' => 'ELK-001']))
            ->assertOk()
            ->assertSee('Oscilloscope Rigol')
            ->assertDontSee('Multimeter Fluke');

        $this->actingAs($user)->get(route('items.index', ['search' => 'Multimeter']))
            ->assertOk()
            ->assertSee('Multimeter Fluke')
            ->assertDontSee('Oscilloscope Rigol');

        $this->actingAs($user)->get(route('items.create'))
            ->assertOk()
            ->assertSee('Elektronik');

        $this->actingAs($user)->get(route('items.edit', $oscilloscope))
            ->assertOk()
            ->assertSee('Oscilloscope Rigol')
            ->assertSee('Elektronik');
    }
}
