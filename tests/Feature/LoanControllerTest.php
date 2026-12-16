<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoanControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_create_or_return_loan(): void
    {
        $category = Category::create(['name' => 'Elektronik']);
        $user = User::factory()->create();
        $item = Item::create([
            'category_id' => $category->id,
            'item_code' => 'ELK-001',
            'name' => 'Multimeter',
            'stock' => 5,
            'condition' => 'baik',
        ]);
        $loan = Loan::create([
            'user_id' => $user->id,
            'item_id' => $item->id,
            'borrower_name' => 'Budi',
            'borrower_nim' => '220411100001',
            'borrower_phone' => '081234567890',
            'quantity' => 1,
            'loan_date' => now()->toDateString(),
            'status' => 'dipinjam',
        ]);

        $this->post(route('loans.store'), [])->assertRedirect(route('login'));
        $this->patch(route('loans.return', $loan))->assertRedirect(route('login'));
    }

    public function test_creating_loan_assigns_logged_in_user_and_decrements_item_stock(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Elektronik']);
        $item = Item::create([
            'category_id' => $category->id,
            'item_code' => 'ELK-001',
            'name' => 'Multimeter',
            'stock' => 10,
            'condition' => 'baik',
        ]);

        $response = $this->actingAs($user)->post(route('loans.store'), [
            'item_id' => $item->id,
            'borrower_name' => 'Rizky Pratama',
            'borrower_nim' => '220411100045',
            'borrower_phone' => '081234567890',
            'quantity' => 3,
            'loan_date' => '2026-12-17',
        ]);

        $response->assertRedirect(route('loans.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('loans', [
            'user_id' => $user->id,
            'item_id' => $item->id,
            'borrower_name' => 'Rizky Pratama',
            'quantity' => 3,
            'status' => 'dipinjam',
            'return_date' => null,
        ]);

        $this->assertSame(7, $item->fresh()->stock);
    }

    public function test_creating_loan_rejects_quantity_exceeding_available_stock(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Elektronik']);
        $item = Item::create([
            'category_id' => $category->id,
            'item_code' => 'ELK-002',
            'name' => 'Oscilloscope',
            'stock' => 2,
            'condition' => 'baik',
        ]);

        $response = $this->actingAs($user)
            ->from(route('loans.create'))
            ->post(route('loans.store'), [
                'item_id' => $item->id,
                'borrower_name' => 'Siti Nurhaliza',
                'borrower_nim' => '230411100112',
                'borrower_phone' => '085712345678',
                'quantity' => 5,
                'loan_date' => '2026-12-17',
            ]);

        $response->assertRedirect(route('loans.create'))
            ->assertSessionHasErrors('quantity')
            ->assertSessionHas('error');

        $this->assertDatabaseCount('loans', 0);
        $this->assertSame(2, $item->fresh()->stock);
    }

    public function test_returning_loan_marks_returned_sets_return_date_and_restores_stock(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Audio Visual']);
        $item = Item::create([
            'category_id' => $category->id,
            'item_code' => 'AVS-001',
            'name' => 'Proyektor',
            'stock' => 3,
            'condition' => 'baik',
        ]);

        $loan = Loan::create([
            'user_id' => $user->id,
            'item_id' => $item->id,
            'borrower_name' => 'Siti Nurhaliza',
            'borrower_nim' => '230411100112',
            'borrower_phone' => '085712345678',
            'quantity' => 2,
            'loan_date' => '2026-12-15',
            'return_date' => null,
            'status' => 'dipinjam',
        ]);

        $response = $this->actingAs($user)->patch(route('loans.return', $loan));

        $response->assertRedirect(route('loans.index'))
            ->assertSessionHas('success');

        $loan->refresh();
        $this->assertSame('dikembalikan', $loan->status);
        $this->assertNotNull($loan->return_date);
        $this->assertSame(5, $item->fresh()->stock);

        $secondResponse = $this->actingAs($user)->patch(route('loans.return', $loan));

        $secondResponse->assertRedirect(route('loans.index'))
            ->assertSessionHas('error');

        $this->assertSame(5, $item->fresh()->stock);
    }

    public function test_updating_and_deleting_borrowed_loan_synchronizes_item_stock(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Perlengkapan']);
        $item = Item::create([
            'category_id' => $category->id,
            'item_code' => 'PRL-001',
            'name' => 'Tripod',
            'stock' => 5,
            'condition' => 'baik',
        ]);

        $loan = Loan::create([
            'user_id' => $user->id,
            'item_id' => $item->id,
            'borrower_name' => 'Budi Santoso',
            'borrower_nim' => '210411100089',
            'borrower_phone' => '082198765432',
            'quantity' => 2,
            'loan_date' => '2026-12-15',
            'return_date' => null,
            'status' => 'dipinjam',
        ]);

        // Simulate stock after initial borrow
        $item->update(['stock' => 3]);

        // Exceeds available stock (3 + 2 = 5)
        $overUpdate = $this->actingAs($user)
            ->from(route('loans.edit', $loan))
            ->put(route('loans.update', $loan), [
                'item_id' => $item->id,
                'borrower_name' => 'Budi Santoso',
                'borrower_nim' => '210411100089',
                'borrower_phone' => '082198765432',
                'quantity' => 6,
                'loan_date' => '2026-12-15',
            ]);

        $overUpdate->assertRedirect(route('loans.edit', $loan))
            ->assertSessionHasErrors('quantity')
            ->assertSessionHas('error');
        $this->assertSame(3, $item->fresh()->stock);

        // Valid update from 2 to 4 -> remaining stock becomes 1
        $validUpdate = $this->actingAs($user)->put(route('loans.update', $loan), [
            'item_id' => $item->id,
            'borrower_name' => 'Budi Santoso',
            'borrower_nim' => '210411100089',
            'borrower_phone' => '082198765432',
            'quantity' => 4,
            'loan_date' => '2026-12-15',
        ]);

        $validUpdate->assertRedirect(route('loans.index'))
            ->assertSessionHas('success');
        $this->assertSame(1, $item->fresh()->stock);

        // Deleting active borrowed loan restores stock back to 5
        $deleteResponse = $this->actingAs($user)->delete(route('loans.destroy', $loan));

        $deleteResponse->assertRedirect(route('loans.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('loans', ['id' => $loan->id]);
        $this->assertSame(5, $item->fresh()->stock);
    }

    public function test_loans_index_create_and_edit_pages_render_with_return_button(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['name' => 'Audio Visual']);
        $item = Item::create([
            'category_id' => $category->id,
            'item_code' => 'AVS-001',
            'name' => 'Proyektor Epson',
            'stock' => 3,
            'condition' => 'baik',
        ]);

        $loan = Loan::create([
            'user_id' => $user->id,
            'item_id' => $item->id,
            'borrower_name' => 'Siti Nurhaliza',
            'borrower_nim' => '230411100112',
            'borrower_phone' => '085712345678',
            'quantity' => 1,
            'loan_date' => '2026-12-15',
            'return_date' => null,
            'status' => 'dipinjam',
        ]);

        $this->actingAs($user)->get(route('loans.index'))
            ->assertOk()
            ->assertSee('Siti Nurhaliza')
            ->assertSee(route('loans.return', $loan))
            ->assertSee('Kembalikan');

        $this->actingAs($user)->get(route('loans.create'))
            ->assertOk()
            ->assertSee('AVS-001 — Proyektor Epson');

        $this->actingAs($user)->get(route('loans.edit', $loan))
            ->assertOk()
            ->assertSee('Siti Nurhaliza');
    }
}
