<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        DB::table("kategori")->insert([
            ["nama_kategori" => "Artificial Flowers", "created_at" => now(), "updated_at" => now()],
            ["nama_kategori" => "Bloom/Gift Box", "created_at" => now(), "updated_at" => now()],
            ["nama_kategori" => "Fresh Flowers", "created_at" => now(), "updated_at" => now()],
            ["nama_kategori" => "Fruit Bouquets", "created_at" => now(), "updated_at" => now()],
            ["nama_kategori" => "Money Bouquets", "created_at" => now(), "updated_at" => now()],
            ["nama_kategori" => "Snack Bouquets", "created_at" => now(), "updated_at" => now()],
            ["nama_kategori" => "Soap Flowers", "created_at" => now(), "updated_at" => now()],
            ["nama_kategori" => "Vas", "created_at" => now(), "updated_at" => now()],
        ]);
    }
}
