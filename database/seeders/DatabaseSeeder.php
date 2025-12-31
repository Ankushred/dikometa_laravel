<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Insert Users
        // Note: Password '62f04...' is MD5 for '123456'
        DB::table('users')->insert([
            ['id' => 1, 'username' => 'admin', 'password' => '62f04a011fbb80030bb0a13701c20b41', 'role' => 'admin', 'status' => 'Active'],
            ['id' => 2, 'username' => 'staff1', 'password' => '62f04a011fbb80030bb0a13701c20b41', 'role' => 'admin', 'status' => 'Active'],
            ['id' => 3, 'username' => 'staff2', 'password' => '62f04a011fbb80030bb0a13701c20b41', 'role' => 'admin', 'status' => 'Active'],
            ['id' => 4, 'username' => 'manager', 'password' => '62f04a011fbb80030bb0a13701c20b41', 'role' => 'admin', 'status' => 'Active'],
        ]);

        // 2. Insert Members
        DB::table('members')->insert([
            ['id' => 1, 'username' => null, 'password' => null, 'name' => 'Budi Santoso', 'status' => 'Active', 'joined_date' => '2024-01-10'],
            ['id' => 2, 'username' => null, 'password' => null, 'name' => 'Siti Aminah', 'status' => 'Active', 'joined_date' => '2024-02-15'],
            ['id' => 3, 'username' => null, 'password' => null, 'name' => 'Joko Anwar', 'status' => 'Inactive', 'joined_date' => '2023-11-20'],
            ['id' => 4, 'username' => null, 'password' => null, 'name' => 'Rina Nose', 'status' => 'Active', 'joined_date' => '2025-12-01'],
            ['id' => 5, 'username' => null, 'password' => null, 'name' => 'Dummy 1', 'status' => 'Inactive', 'joined_date' => '2025-12-28'],
            ['id' => 6, 'username' => null, 'password' => null, 'name' => 'Dummy 2', 'status' => 'Active', 'joined_date' => '2025-12-28'],
        ]);

        // 3. Insert Transactions
        DB::table('transactions')->insert([
            ['id' => 11, 'member_id' => 5, 'type' => 'saving_in', 'amount' => 4000000.00, 'trans_date' => '2025-12-29', 'status' => 'pending'],
        ]);
    }
}