<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Website;
use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Default Admin User
        User::updateOrCreate(
            ['email' => 'zetsu680@gmail.com'],
            [
                'name' => 'Fazal',
                'username' => 'admin',
                'password' => Hash::make('admin'), // Password default untuk login: admin
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // 2. Seed Website settings
        Website::updateOrCreate(
            ['id' => 1],
            [
                'nama' => 'Toko Sembako Eli',
                'deskripsi' => 'Toko Sembako Eli - Sembako Lengkap Berkualitas Terpercaya',
                'keyword' => 'toko sembako eli, agen sembako, sembako murah',
                'icon' => 'icon.png',
                'logo' => 'logo.png',
            ]
        );

        // 3. Seed Kategori Sembako
        $categoriesData = [
            ['id' => 1, 'nama' => 'Beras & Gandum', 'foto' => null],
            ['id' => 2, 'nama' => 'Minyak & Mentega', 'foto' => null],
            ['id' => 3, 'nama' => 'Gula & Garam', 'foto' => null],
            ['id' => 4, 'nama' => 'Bumbu Dapur', 'foto' => null],
            ['id' => 5, 'nama' => 'Minuman & Susu', 'foto' => null],
            ['id' => 6, 'nama' => 'Mie & Makanan Instan', 'foto' => null],
        ];

        foreach ($categoriesData as $cat) {
            Kategori::updateOrCreate(
                ['id' => $cat['id']],
                [
                    'nama' => $cat['nama'],
                    'foto' => $cat['foto'],
                ]
            );
        }

        // 4. Seed Minimal 20 Produk Sembako
        $productsData = [
            // Beras & Gandum (ID 1)
            [
                'kategori_id' => 1,
                'nama' => 'Beras Pandan Wangi 5kg',
                'deskripsi' => 'Beras Pandan Wangi super pulen berkualitas tinggi asli Cianjur.',
                'hargamodal' => 65000,
                'hargajual' => 75000,
                'stok' => 25,
                'stok_minimal' => 5,
            ],
            [
                'kategori_id' => 1,
                'nama' => 'Tepung Terigu Segitiga Biru 1kg',
                'deskripsi' => 'Tepung terigu protein sedang serbaguna untuk aneka kue dan gorengan.',
                'hargamodal' => 11000,
                'hargajual' => 13000,
                'stok' => 40,
                'stok_minimal' => 8,
            ],
            [
                'kategori_id' => 1,
                'nama' => 'Beras Merah Organik 1kg',
                'deskripsi' => 'Beras merah organik sehat kaya serat dan vitamin.',
                'hargamodal' => 22000,
                'hargajual' => 26000,
                'stok' => 15,
                'stok_minimal' => 3,
            ],
            [
                'kategori_id' => 1,
                'nama' => 'Tepung Tapioka Rose Brand 500g',
                'deskripsi' => 'Tepung tapioka Rose Brand terbuat dari singkong pilihan berkualitas.',
                'hargamodal' => 6000,
                'hargajual' => 7500,
                'stok' => 30,
                'stok_minimal' => 5,
            ],

            // Minyak & Mentega (ID 2)
            [
                'kategori_id' => 2,
                'nama' => 'Minyak Goreng Bimoli 2L',
                'deskripsi' => 'Minyak goreng kelapa sawit murni berkualitas tinggi.',
                'hargamodal' => 32000,
                'hargajual' => 36500,
                'stok' => 35,
                'stok_minimal' => 6,
            ],
            [
                'kategori_id' => 2,
                'nama' => 'Margarin Blue Band 200g',
                'deskripsi' => 'Mentega margarin serbaguna diperkaya vitamin untuk olesan dan memasak.',
                'hargamodal' => 8000,
                'hargajual' => 9500,
                'stok' => 50,
                'stok_minimal' => 10,
            ],
            [
                'kategori_id' => 2,
                'nama' => 'Minyak Goreng Filma 1L',
                'deskripsi' => 'Minyak goreng non-kolesterol diproses higienis.',
                'hargamodal' => 16500,
                'hargajual' => 18500,
                'stok' => 20,
                'stok_minimal' => 5,
            ],
            [
                'kategori_id' => 2,
                'nama' => 'Mentega Wijsman 200g',
                'deskripsi' => 'Mentega kaleng mentega tawar premium rasa gurih aromatik.',
                'hargamodal' => 68000,
                'hargajual' => 74000,
                'stok' => 10,
                'stok_minimal' => 2,
            ],

            // Gula & Garam (ID 3)
            [
                'kategori_id' => 3,
                'nama' => 'Gula Pasir Gulaku 1kg',
                'deskripsi' => 'Gula pasir kristal putih bersih alami produksi Gulaku.',
                'hargamodal' => 14000,
                'hargajual' => 16000,
                'stok' => 60,
                'stok_minimal' => 12,
            ],
            [
                'kategori_id' => 3,
                'nama' => 'Garam Dapur Cap Kapal 250g',
                'deskripsi' => 'Garam dapur beryodium Cap Kapal penambah cita rasa masakan.',
                'hargamodal' => 2000,
                'hargajual' => 3000,
                'stok' => 100,
                'stok_minimal' => 15,
            ],
            [
                'kategori_id' => 3,
                'nama' => 'Gula Merah Batok 1kg',
                'deskripsi' => 'Gula merah asli nira kelapa, manis gurih alami tanpa pengawet.',
                'hargamodal' => 18000,
                'hargajual' => 21000,
                'stok' => 18,
                'stok_minimal' => 4,
            ],

            // Bumbu Dapur (ID 4)
            [
                'kategori_id' => 4,
                'nama' => 'Kecap Manis Bango 520ml',
                'deskripsi' => 'Kecap manis kental dari kedelai hitam pilihan.',
                'hargamodal' => 20000,
                'hargajual' => 23500,
                'stok' => 24,
                'stok_minimal' => 5,
            ],
            [
                'kategori_id' => 4,
                'nama' => 'Saus Sambal ABC 335ml',
                'deskripsi' => 'Saus sambal pedas nikmat terbuat dari cabai segar pilihan.',
                'hargamodal' => 13000,
                'hargajual' => 15000,
                'stok' => 20,
                'stok_minimal' => 5,
            ],
            [
                'kategori_id' => 4,
                'nama' => 'Penyedap Masako Rasa Ayam 250g',
                'deskripsi' => 'Bumbu ekstrak daging ayam berkualitas untuk masakan lezat.',
                'hargamodal' => 9000,
                'hargajual' => 10500,
                'stok' => 30,
                'stok_minimal' => 6,
            ],
            [
                'kategori_id' => 4,
                'nama' => 'Merica Bubuk Ladaku Renceng',
                'deskripsi' => 'Merica bubuk murni Ladaku sasetan renceng isi 12.',
                'hargamodal' => 10000,
                'hargajual' => 12000,
                'stok' => 15,
                'stok_minimal' => 3,
            ],

            // Minuman & Susu (ID 5)
            [
                'kategori_id' => 5,
                'nama' => 'Teh Celup Sosro Isi 30',
                'deskripsi' => 'Teh celup Sosro dengan keharuman melati yang khas.',
                'hargamodal' => 5500,
                'hargajual' => 6800,
                'stok' => 35,
                'stok_minimal' => 8,
            ],
            [
                'kategori_id' => 5,
                'nama' => 'Kopi Kapal Api Spesial 165g',
                'deskripsi' => 'Kopi bubuk murni hitam Kapal Api dengan rasa mantap.',
                'hargamodal' => 12500,
                'hargajual' => 14500,
                'stok' => 28,
                'stok_minimal' => 6,
            ],
            [
                'kategori_id' => 5,
                'nama' => 'Frisian Flag Cokelat Kaleng 370g',
                'deskripsi' => 'Susu kental manis cokelat Frisian Flag kalengan.',
                'hargamodal' => 11000,
                'hargajual' => 13000,
                'stok' => 22,
                'stok_minimal' => 4,
            ],

            // Mie & Makanan Instan (ID 6)
            [
                'kategori_id' => 6,
                'nama' => 'Indomie Goreng Spesial',
                'deskripsi' => 'Mie instan goreng rasa spesial legendaris terfavorit.',
                'hargamodal' => 2700,
                'hargajual' => 3200,
                'stok' => 150,
                'stok_minimal' => 20,
            ],
            [
                'kategori_id' => 6,
                'nama' => 'Indomie Soto Mie',
                'deskripsi' => 'Mie instan kuah dengan rasa kuah soto khas Indonesia.',
                'hargamodal' => 2700,
                'hargajual' => 3200,
                'stok' => 120,
                'stok_minimal' => 20,
            ],
            [
                'kategori_id' => 6,
                'nama' => 'Sarden ABC Saus Cabai 155g',
                'deskripsi' => 'Ikan sarden kalengan saus cabai pedas kaya nutrisi.',
                'hargamodal' => 8500,
                'hargajual' => 10500,
                'stok' => 18,
                'stok_minimal' => 4,
            ],
        ];

        foreach ($productsData as $prod) {
            Produk::updateOrCreate(
                ['nama' => $prod['nama']],
                [
                    'kategori_id' => $prod['kategori_id'],
                    'deskripsi' => $prod['deskripsi'],
                    'hargamodal' => $prod['hargamodal'],
                    'hargajual' => $prod['hargajual'],
                    'stok' => $prod['stok'],
                    'stok_minimal' => $prod['stok_minimal'],
                    'foto' => null, // seeded default to no photo
                ]
            );
        }
    }
}
