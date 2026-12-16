<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_store_category(): void
    {
        $response = $this->post(route('categories.store'), [
            'name' => 'Elektronik',
        ]);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseCount('categories', 0);
    }

    public function test_authenticated_user_can_create_update_and_delete_category(): void
    {
        $user = User::factory()->create();

        $storeResponse = $this->actingAs($user)->post(route('categories.store'), [
            'name' => 'Elektronik',
            'description' => 'Alat ukur dan elektronika.',
        ]);

        $storeResponse->assertRedirect(route('categories.index'))
            ->assertSessionHas('success');

        $category = Category::where('name', 'Elektronik')->firstOrFail();

        $updateResponse = $this->actingAs($user)->put(route('categories.update', $category), [
            'name' => 'Elektronik Lab',
            'description' => 'Deskripsi terbaru.',
        ]);

        $updateResponse->assertRedirect(route('categories.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Elektronik Lab',
            'description' => 'Deskripsi terbaru.',
        ]);

        $deleteResponse = $this->actingAs($user)->delete(route('categories.destroy', $category));

        $deleteResponse->assertRedirect(route('categories.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_store_category_requires_unique_name(): void
    {
        $user = User::factory()->create();
        Category::create([
            'name' => 'Audio Visual',
            'description' => 'Kamera dan proyektor.',
        ]);

        $response = $this->actingAs($user)
            ->from(route('categories.create'))
            ->post(route('categories.store'), [
                'name' => 'Audio Visual',
            ]);

        $response->assertRedirect(route('categories.create'))
            ->assertSessionHasErrors('name');
    }

    public function test_categories_index_create_and_edit_pages_render(): void
    {
        $user = User::factory()->create();
        $category = Category::create([
            'name' => 'Perlengkapan',
            'description' => 'Kabel dan tripod.',
        ]);

        $this->actingAs($user)->get(route('categories.index'))
            ->assertOk()
            ->assertSee('Perlengkapan')
            ->assertSee('Kabel dan tripod.');

        $this->actingAs($user)->get(route('categories.create'))
            ->assertOk()
            ->assertSee('Tambah Kategori Barang');

        $this->actingAs($user)->get(route('categories.edit', $category))
            ->assertOk()
            ->assertSee('Edit Kategori Barang')
            ->assertSee('Perlengkapan');
    }
}
