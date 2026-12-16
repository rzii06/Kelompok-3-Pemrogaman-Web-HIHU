<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin InvenLab',
            'email' => 'admin@invenlab.ac.id',
        ]);

        $assistant = User::factory()->create([
            'name' => 'Asisten Laboratorium',
            'email' => 'asisten@invenlab.ac.id',
        ]);

        $elektronik = Category::create([
            'name' => 'Elektronik',
            'description' => 'Perangkat pengukuran, mikrokontroler, dan komponen elektronika laboratorium.',
        ]);

        $audioVisual = Category::create([
            'name' => 'Audio Visual',
            'description' => 'Peralatan presentasi, dokumentasi video, kamera, dan sistem audio.',
        ]);

        $perlengkapan = Category::create([
            'name' => 'Perlengkapan',
            'description' => 'Perlengkapan pendukung kegiatan praktikum seperti kabel, tripod, dan perkakas.',
        ]);

        Item::create([
            'category_id' => $elektronik->id,
            'item_code' => 'ELK-001',
            'name' => 'Oscilloscope Digital Rigol DS1054Z',
            'stock' => 4,
            'condition' => 'baik',
        ]);

        $multimeter = Item::create([
            'category_id' => $elektronik->id,
            'item_code' => 'ELK-002',
            'name' => 'Multimeter Digital Fluke 117',
            'stock' => 10,
            'condition' => 'baik',
        ]);

        Item::create([
            'category_id' => $elektronik->id,
            'item_code' => 'ELK-003',
            'name' => 'Arduino Uno R3 Starter Kit',
            'stock' => 15,
            'condition' => 'rusak_ringan',
        ]);

        $proyektor = Item::create([
            'category_id' => $audioVisual->id,
            'item_code' => 'AVS-001',
            'name' => 'Proyektor Epson EB-X500',
            'stock' => 3,
            'condition' => 'baik',
        ]);

        Item::create([
            'category_id' => $audioVisual->id,
            'item_code' => 'AVS-002',
            'name' => 'Kamera Mirrorless Sony A6400',
            'stock' => 2,
            'condition' => 'baik',
        ]);

        Item::create([
            'category_id' => $audioVisual->id,
            'item_code' => 'AVS-003',
            'name' => 'Mic Wireless Boya BY-WM8 Pro',
            'stock' => 2,
            'condition' => 'perbaikan',
        ]);

        $tripod = Item::create([
            'category_id' => $perlengkapan->id,
            'item_code' => 'PRL-001',
            'name' => 'Tripod Takara Rover 66',
            'stock' => 5,
            'condition' => 'baik',
        ]);

        Item::create([
            'category_id' => $perlengkapan->id,
            'item_code' => 'PRL-002',
            'name' => 'Kabel Roll Stop Kontak 10 Meter',
            'stock' => 8,
            'condition' => 'rusak_ringan',
        ]);

        Loan::create([
            'user_id' => $admin->id,
            'item_id' => $multimeter->id,
            'borrower_name' => 'Rizky Pratama',
            'borrower_nim' => '220411100045',
            'borrower_phone' => '081234567890',
            'quantity' => 2,
            'loan_date' => '2026-12-14',
            'return_date' => null,
            'status' => 'dipinjam',
        ]);

        Loan::create([
            'user_id' => $assistant->id,
            'item_id' => $proyektor->id,
            'borrower_name' => 'Siti Nurhaliza',
            'borrower_nim' => '230411100112',
            'borrower_phone' => '085712345678',
            'quantity' => 1,
            'loan_date' => '2026-12-15',
            'return_date' => null,
            'status' => 'dipinjam',
        ]);

        Loan::create([
            'user_id' => $admin->id,
            'item_id' => $tripod->id,
            'borrower_name' => 'Budi Santoso',
            'borrower_nim' => '210411100089',
            'borrower_phone' => '082198765432',
            'quantity' => 1,
            'loan_date' => '2026-12-10',
            'return_date' => '2026-12-12',
            'status' => 'dikembalikan',
        ]);
    }
}
