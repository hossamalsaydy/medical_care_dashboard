<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'مدير النظام',
            'email' => 'hossam@gmail.com',
            'password' => Hash::make('778470907'),
            'phone' => '778470907',
            'type' => 'admin',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);
        
        // يمكنك إضافة المزيد من المستخدمين إذا أردت
        User::create([
            'name' => 'موظف',
            'email' => 'emp@gmail.com',
            'password' => Hash::make('emp123'),
            'phone' => '0511111111',
            'type' => 'employee',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);
        
        User::create([
            'name' => 'عميل',
            'email' => 'user@gmail.com',
            'password' => Hash::make('user123'),
            'phone' => '0522222222',
            'type' => 'customer',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);
    }
}
