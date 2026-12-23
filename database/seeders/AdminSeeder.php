<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $password = Str::password(14, symbols: false);
        User::forceCreate([
            'name' => 'Admin', 'email' => 'admin@puskesmas.test',
            'password' => Hash::make($password), 'is_admin' => true,
        ]);
        $this->command->info("Login: admin@puskesmas.test / {$password}");
    }
}
