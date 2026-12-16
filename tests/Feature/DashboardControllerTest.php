<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_dashboard(): void
    {
        $response = $this->get(route('dashboard'));

        $response->assertRedirect(route('login'));
    }

    public function test_dashboard_displays_inventory_totals_and_five_latest_loans(): void
    {
        $user = User::factory()->create();
        $category = Category::create([
            'name' => 'Elektronik',
            'description' => 'Perangkat elektronik laboratorium.',
        ]);

        $itemOne = Item::create([
            'category_id' => $category->id,
            'item_code' => 'ELK-001',
            'name' => 'Oscilloscope',
            'stock' => 4,
            'condition' => 'baik',
        ]);

        $itemTwo = Item::create([
            'category_id' => $category->id,
            'item_code' => 'ELK-002',
            'name' => 'Multimeter',
            'stock' => 6,
            'condition' => 'baik',
        ]);

        for ($i = 1; $i <= 4; $i++) {
            Loan::create([
                'user_id' => $user->id,
                'item_id' => $itemOne->id,
                'borrower_name' => "Peminjam {$i}",
                'borrower_nim' => "22041110000{$i}",
                'borrower_phone' => '081234567890',
                'quantity' => 1,
                'loan_date' => now()->subDays(10 - $i)->toDateString(),
                'return_date' => null,
                'status' => 'dipinjam',
            ]);
        }

        for ($i = 5; $i <= 6; $i++) {
            Loan::create([
                'user_id' => $user->id,
                'item_id' => $itemTwo->id,
                'borrower_name' => "Peminjam {$i}",
                'borrower_nim' => "22041110000{$i}",
                'borrower_phone' => '081234567890',
                'quantity' => 1,
                'loan_date' => now()->subDays(10 - $i)->toDateString(),
                'return_date' => now()->toDateString(),
                'status' => 'dikembalikan',
            ]);
        }

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk()
            ->assertViewIs('dashboard')
            ->assertViewHas('totalItems', 2)
            ->assertViewHas('totalStock', 10)
            ->assertViewHas('activeLoansCount', 4)
            ->assertViewHas('returnedLoansCount', 2)
            ->assertViewHas('recentLoans', function ($recentLoans): bool {
                return $recentLoans->count() === 5
                    && $recentLoans->first()->borrower_name === 'Peminjam 6';
            });
    }
}
