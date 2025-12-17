<?php

namespace Database\Seeders;

use App\Models\Config;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'thelastpc24@gmail.com'],
            [
                'name' => 'Rahmadahya',
                'password' => Hash::make('password')
            ]
        );

        $user = User::firstOrCreate(
            ['email' => 'user@user.com'],
            [
                'name' => 'User Dummy',
                'password' => Hash::make('password')
            ]
        );

        $permissions = [
            'view dashboard',

            // USER
            'view user',
            'edit user',
            'delete user',

            // ROLE 
            'view role',
            'edit role',
            'delete role',

            // SUPPLIER
            'view supplier',
            'edit supplier',
            'delete supplier',

            // PRODUCT CATEGORY
            'view category',
            'edit category',
            'delete category',

            // PRODUCT
            'view product',
            'edit product',
            'delete product',

            // WAREHOUSE
            'view warehouse',
            'edit warehouse',
            'delete warehouse',

            // STOCK
            'view stock',

            // PURCHASES
            'view purchase',
            'edit purchase',
            'delete purchase',

            // PURCHASE DETAILS
            'view purchase-detail',
            'edit purchase-detail',
            'delete purchase-detail',

            // FIFO 
            'view fifo-layers',
            'edit fifo-layers',
            'delete fifo-layers',

            // FIFO 
            'view fifo-usages',
            'edit fifo-usages',
            'delete fifo-usages',

            // RECEIPT
            'view receipt',
            'edit receipt',
            'delete receipt',

            // RECEIPT DETAILS
            'view receipt-detail',
            'edit receipt-detail',
            'delete receipt-detail',

            // PRODUCT PRICES
            'view price',
            'edit price',
            'delete price',

            // CUSTOMERS
            'view customer',
            'edit customer',
            'delete customer',

            // SALES ORDER
            'view sales-order',
            'edit sales-order',
            'delete sales-order',

            // SALES ORDER DETAILS
            'view sales-order-detail',
            'edit sales-order-detail',
            'delete sales-order-detail',

            // INVOICE
            'view sales-invoice',
            'edit sales-invoice',
            'delete sales-invoice',

            // INVOICE DETAILS
            'view sales-invoice-detail',
            'edit sales-invoice-detail',
            'delete sales-invoice-detail',

            // REPORT
            'view report-produk',
            'view report-stok',
            'view report-penjualan',
            'view report-pembelian',
            'view report-fifo',

            // CONFIG
            'view config',
            'edit config',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $role = Role::firstOrCreate(['name' => 'admin']);

        $staffRole = Role::firstOrCreate(['name' => 'staff']);

        $role->syncPermissions($permissions);
        $staffRole->syncPermissions($permissions);

        if (!$admin->hasRole($role->name)) {
            $admin->assignRole($role);
        }

        if (!$user->hasRole($role->name)) {
            $user->assignRole($staffRole);
        }

        Config::firstOrCreate(
            ['config' => 'nama_toko'],
            [
                'value' => 'Toko Ana',
            ]
        );

        Config::firstOrCreate(
            ['config' => 'alamat_toko'],
            [
                'value' => 'Batulicin',
            ]
        );

        Config::firstOrCreate(
            ['config' => 'telepon_toko'],
            [
                'value' => '081247189174',
            ]
        );

        Config::firstOrCreate(
            ['config' => 'email_toko'],
            [
                'value' => 'toko@gmail.com',
            ]
        );
    }
}
