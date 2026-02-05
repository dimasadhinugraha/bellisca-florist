<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Delete existing admin first
        Admin::where('username', 'admin')->delete();
        
        Admin::create([
            "username" => "admin",
            "password" => Hash::make("password"),
            "nama_lengkap" => "Administrator",
            "email" => "admin@belliscaflorist.com",
        ]);
    }
}
