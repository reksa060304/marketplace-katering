<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $merchants = [
            ['merchant@demo.test', 'Budi', 'Dapur Sehat Katering', 'Jl. Melati No. 10, Bandung', '081200000001', [
                ['Nasi Box Ayam Bakar', 'Nasi Box', 30000],
                ['Nasi Box Rendang', 'Nasi Box', 35000],
                ['Nasi Box Ikan Goreng', 'Nasi Box', 28000],
                ['Paket Prasmanan Sunda', 'Prasmanan', 45000],
                ['Salad Ayam Panggang', 'Menu Sehat', 32000],
                ['Nasi Merah Tumis Tahu', 'Menu Sehat', 27000],
            ]],
            ['merchant2@demo.test', 'Sari', 'Rasa Nusantara', 'Jl. Sudirman No. 5, Jakarta', '081200000002', [
                ['Nasi Liwet Komplit', 'Nasi Box', 33000],
                ['Nasi Uduk Betawi', 'Nasi Box', 25000],
                ['Prasmanan Jawa', 'Prasmanan', 50000],
                ['Prasmanan Padang', 'Prasmanan', 55000],
                ['Snack Box Rapat', 'Snack Box', 18000],
                ['Snack Box Premium', 'Snack Box', 25000],
            ]],
        ];

        foreach ($merchants as [$email, $name, $company, $address, $phone, $menus]) {
            $user = $this->account($email, $name, User::ROLE_MERCHANT, $company, $address, $phone);

            $merchant = $user->merchant()->firstOrCreate([], [
                'company_name' => $company,
                'address' => $address,
                'contact' => $phone,
                'description' => 'Katering makan siang untuk kantor.',
            ]);

            foreach ($menus as [$menuName, $type, $price]) {
                $merchant->menus()->firstOrCreate(['name' => $menuName], [
                    'food_type' => $type,
                    'description' => $menuName.' dengan bahan segar, dikirim siap santap.',
                    'price' => $price,
                ]);
            }
        }

        $this->account('customer@demo.test', 'Andi', User::ROLE_CUSTOMER, 'PT Maju Bersama', 'Jl. Asia Afrika No. 1, Bandung', '081200000003');
    }

    private function account(string $email, string $name, string $role, string $company, string $address, string $phone): User
    {
        return User::firstOrCreate(['email' => $email], [
            'name' => $name,
            'password' => Hash::make('password123'),
            'role' => $role,
            'company_name' => $company,
            'address' => $address,
            'phone' => $phone,
        ]);
    }
}
