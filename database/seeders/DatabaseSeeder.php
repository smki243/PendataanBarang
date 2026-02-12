<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Kategori;
use App\Models\Barang;
use App\Models\Supplier;
use App\Models\StokLog;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // ============================================
        // 1. SEED USERS
        // ============================================
        $admin = User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@inventory.com',
            'password' => Hash::make('password123'),
            'phone' => '081234567890',
            'role' => 'admin',
            'address' => 'Jl. Merdeka No. 123, Jakarta',
            'bio' => 'Administrator utama sistem inventory',
            'email_verified_at' => now(),
            'last_login_at' => now(),
        ]);

        $staff = User::create([
            'name' => 'Staff Gudang',
            'email' => 'staff@inventory.com',
            'password' => Hash::make('password123'),
            'phone' => '081298765432',
            'role' => 'staff',
            'address' => 'Jl. Sudirman No. 456, Jakarta',
            'bio' => 'Staff pengelola gudang',
            'email_verified_at' => now(),
            'last_login_at' => now(),
        ]);

        $user = User::create([
            'name' => 'User Biasa',
            'email' => 'user@inventory.com',
            'password' => Hash::make('password123'),
            'phone' => '081311223344',
            'role' => 'user',
            'address' => 'Jl. Gatot Subroto No. 789, Jakarta',
            'bio' => 'Pengguna biasa sistem inventory',
            'email_verified_at' => now(),
            'last_login_at' => now(),
        ]);

        echo "✓ Users created\n";

        // ============================================
        // 2. SEED KATEGORI
        // ============================================
        $kategoris = [
            ['NamaKategori' => 'Elektronik', 'Deskripsi' => 'Barang-barang elektronik'],
            ['NamaKategori' => 'Perkakas', 'Deskripsi' => 'Alat-alat perkakas'],
            ['NamaKategori' => 'Bahan Bangunan', 'Deskripsi' => 'Material bangunan'],
            ['NamaKategori' => 'Alat Tulis', 'Deskripsi' => 'Kebutuhan alat tulis kantor'],
            ['NamaKategori' => 'Pembersih', 'Deskripsi' => 'Bahan pembersih'],
        ];

        foreach ($kategoris as $kategori) {
            Kategori::create($kategori);
        }
        echo "✓ Categories created\n";

        // ============================================
        // 3. SEED SUPPLIER
        // ============================================
        $suppliers = [
            [
                'name' => 'PT. Elektronik Maju',
                'email' => 'elektronik@supplier.com',
                'phone' => '0211234567',
                'address' => 'Jl. Industri No. 1, Jakarta'
            ],
            [
                'name' => 'CV. Perkakas Jaya',
                'email' => 'perkakas@supplier.com',
                'phone' => '0217654321',
                'address' => 'Jl. Raya No. 2, Bandung'
            ],
            [
                'name' => 'UD. Bangunan Sejahtera',
                'email' => 'bangunan@supplier.com',
                'phone' => '0219876543',
                'address' => 'Jl. Konstruksi No. 3, Surabaya'
            ],
            [
                'name' => 'PT. Alat Tulis Mandiri',
                'email' => 'atk@supplier.com',
                'phone' => '0215551234',
                'address' => 'Jl. Kantor No. 4, Yogyakarta'
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }
        echo "✓ Suppliers created\n";

        // ============================================
        // 4. SEED BARANG
        // ============================================
        $barangs = [
            [
                'KategoriID' => 1,
                'NamaBarang' => 'Laptop Dell XPS 13',
                'KodeBarang' => 'ELK-001',
                'Deskripsi' => 'Laptop premium dengan prosesor i7',
                'Harga' => 15000000,
                'Stok' => 10,
                'Satuan' => 'Unit',
            ],
            [
                'KategoriID' => 1,
                'NamaBarang' => 'Smartphone Samsung S23',
                'KodeBarang' => 'ELK-002',
                'Deskripsi' => 'Smartphone flagship Samsung',
                'Harga' => 12000000,
                'Stok' => 25,
                'Satuan' => 'Unit',
            ],
            [
                'KategoriID' => 2,
                'NamaBarang' => 'Bor Listrik',
                'KodeBarang' => 'PRK-001',
                'Deskripsi' => 'Bor listrik 13mm',
                'Harga' => 450000,
                'Stok' => 15,
                'Satuan' => 'Unit',
            ],
            [
                'KategoriID' => 2,
                'NamaBarang' => 'Palu Besi',
                'KodeBarang' => 'PRK-002',
                'Deskripsi' => 'Palu besi 500g',
                'Harga' => 75000,
                'Stok' => 30,
                'Satuan' => 'Pcs',
            ],
            [
                'KategoriID' => 3,
                'NamaBarang' => 'Semen Tiga Roda',
                'KodeBarang' => 'BB-001',
                'Deskripsi' => 'Semen 50kg',
                'Harga' => 65000,
                'Stok' => 100,
                'Satuan' => 'Sak',
            ],
            [
                'KategoriID' => 3,
                'NamaBarang' => 'Cat Tembok Dulux',
                'KodeBarang' => 'BB-002',
                'Deskripsi' => 'Cat tembok 5kg',
                'Harga' => 120000,
                'Stok' => 40,
                'Satuan' => 'Kaleng',
            ],
            [
                'KategoriID' => 4,
                'NamaBarang' => 'Buku Tulis Sidu',
                'KodeBarang' => 'ATK-001',
                'Deskripsi' => 'Buku tulis 58 lembar',
                'Harga' => 5000,
                'Stok' => 200,
                'Satuan' => 'Pcs',
            ],
            [
                'KategoriID' => 4,
                'NamaBarang' => 'Pulpen Standard',
                'KodeBarang' => 'ATK-002',
                'Deskripsi' => 'Pulpen hitam',
                'Harga' => 3000,
                'Stok' => 150,
                'Satuan' => 'Pcs',
            ],
            [
                'KategoriID' => 5,
                'NamaBarang' => 'Sabun Cuci Piring',
                'KodeBarang' => 'CLN-001',
                'Deskripsi' => 'Sabun cuci piring 500ml',
                'Harga' => 15000,
                'Stok' => 60,
                'Satuan' => 'Botol',
            ],
            [
                'KategoriID' => 5,
                'NamaBarang' => 'Pel Lantai',
                'KodeBarang' => 'CLN-002',
                'Deskripsi' => 'Pel lantai premium',
                'Harga' => 25000,
                'Stok' => 35,
                'Satuan' => 'Pcs',
            ],
        ];

        foreach ($barangs as $barang) {
            $createdBarang = Barang::create($barang);
            
            // Buat stok log awal
            StokLog::create([
                'barang_id' => $createdBarang->BarangID,
                'user_id' => $admin->id,
                'jumlah' => $barang['Stok'],
                'tipe' => 'masuk',
                'created_at' => now()->subDays(rand(1, 30)),
            ]);
        }
        echo "✓ Items and stock logs created\n";

        // ============================================
        // 5. SEED STOK LOG TAMBAHAN
        // ============================================
        $logTypes = ['masuk', 'keluar'];
        $barangIds = Barang::pluck('BarangID')->toArray();
        $userIds = User::pluck('id')->toArray();

        for ($i = 0; $i < 50; $i++) {
            StokLog::create([
                'barang_id' => $barangIds[array_rand($barangIds)],
                'user_id' => $userIds[array_rand($userIds)],
                'jumlah' => rand(1, 20),
                'tipe' => $logTypes[array_rand($logTypes)],
                'created_at' => now()->subDays(rand(1, 60)),
            ]);
        }
        echo "✓ Additional stock logs created\n";

        // ============================================
        // 6. UPDATE STOK BARANG BERDASARKAN LOG
        // ============================================
        $allBarangs = Barang::all();
        foreach ($allBarangs as $barang) {
            $totalMasuk = $barang->stokLogs()->where('tipe', 'masuk')->sum('jumlah');
            $totalKeluar = $barang->stokLogs()->where('tipe', 'keluar')->sum('jumlah');
            $currentStock = $totalMasuk - $totalKeluar;
            
            $barang->update(['Stok' => $currentStock]);
        }
        echo "✓ Stock quantities updated\n";

        // ============================================
        // 7. SEED NOTIFICATION (OPSIONAL)
        // ============================================
        if (class_exists('App\Models\Notification')) {
            $notifications = [
                [
                    'user_id' => $admin->id,
                    'type' => 'stok',
                    'data' => json_encode(['message' => 'Stok Laptop Dell XPS 13 menipis', 'barang_id' => 1]),
                    'read_at' => null,
                ],
                [
                    'user_id' => $admin->id,
                    'type' => 'system',
                    'data' => json_encode(['message' => 'Selamat datang di sistem inventory', 'action' => 'welcome']),
                    'read_at' => now(),
                ],
                [
                    'user_id' => $staff->id,
                    'type' => 'stok',
                    'data' => json_encode(['message' => 'Stok Semen Tiga Roda hampir habis', 'barang_id' => 5]),
                    'read_at' => null,
                ],
            ];

            foreach ($notifications as $notification) {
                \App\Models\Notification::create($notification);
            }
            echo "✓ Notifications created\n";
        }

        echo "\n============================================\n";
        echo "SEEDING COMPLETE!\n";
        echo "============================================\n";
        echo "Admin Login:\n";
        echo "Email: admin@inventory.com\n";
        echo "Password: password123\n";
        echo "============================================\n";
        echo "Staff Login:\n";
        echo "Email: staff@inventory.com\n";
        echo "Password: password123\n";
        echo "============================================\n";
        echo "User Login:\n";
        echo "Email: user@inventory.com\n";
        echo "Password: password123\n";
        echo "============================================\n";
    }
}