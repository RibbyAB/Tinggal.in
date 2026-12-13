<?php

namespace Database\Seeders;

use App\Models\Bill;
use App\Models\Complaint;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\Room;
use App\Models\Tenant;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Data demo: 18 kamar, 7 penghuni aktif, riwayat tagihan 6 bulan.
 * Akun demo: owner@tinggal.in, admin@tinggal.in, tenant@tinggal.in (password: password123).
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seeder demo jangan jalan di produksi (akun dengan password umum).
        if (app()->environment('production') && ! env('ALLOW_DEMO_SEED', false)) {
            $this->command->error('Seeder demo ditolak di production.');
            $this->command->line('Buat akun owner dengan: php artisan tinggal:create-owner email@domain.com');

            return;
        }

        Model::unguarded(function () {
            $password = Hash::make('password123');

            // ---- Akun ----
            User::create(['name' => 'Budi Santoso', 'email' => 'owner@tinggal.in', 'password' => $password, 'phone' => '081200000001', 'role' => 'OWNER']);
            User::create(['name' => 'Siti Admin', 'email' => 'admin@tinggal.in', 'password' => $password, 'phone' => '081200000002', 'role' => 'ADMIN']);
            $owner = User::where('role', 'OWNER')->first();

            // ---- Kamar: 3 lantai x 6 kamar ----
            $types = [1 => 'DELUXE', 2 => 'VIP', 3 => 'STANDARD', 4 => 'DELUXE', 5 => 'VIP', 6 => 'STANDARD'];
            $prices = ['STANDARD' => 1200000, 'DELUXE' => 1800000, 'VIP' => 2500000];
            $facilities = [
                'STANDARD' => 'Kipas angin, Kamar mandi luar, WiFi, Lemari pakaian, Parkir motor',
                'DELUXE' => 'AC, Kamar mandi dalam, WiFi, Lemari pakaian, Meja belajar, Parkir motor',
                'VIP' => 'AC, Kamar mandi dalam, Water heater, WiFi, Lemari pakaian, Meja belajar, Smart TV, Parkir motor',
            ];
            $rooms = [];
            for ($floor = 1; $floor <= 3; $floor++) {
                for ($n = 1; $n <= 6; $n++) {
                    $number = (string) ($floor * 100 + $n);
                    $type = $types[$n];
                    $rooms[$number] = Room::create([
                        'room_number' => $number,
                        'floor' => $floor,
                        'type' => $type,
                        'price' => $prices[$type],
                        'capacity' => $type === 'STANDARD' ? 1 : 2,
                        'status' => 'AVAILABLE',
                        'facilities' => $facilities[$type],
                        'description' => "Kamar {$type} di lantai {$floor}, bersih dan siap huni.",
                    ]);
                }
            }
            $rooms['306']->update(['status' => 'MAINTENANCE']);

            // ---- Penghuni + sewa ----
            $people = [
                ['101', 'Tenant Demo', 'tenant@tinggal.in'],
                ['102', 'Andi Pratama', 'andi@tinggal.in'],
                ['103', 'Dewi Lestari', 'dewi@tinggal.in'],
                ['104', 'Rizky Ramadhan', 'rizky@tinggal.in'],
                ['105', 'Maya Anggraini', 'maya@tinggal.in'],
                ['106', 'Fajar Nugroho', 'fajar@tinggal.in'],
                ['201', 'Putri Wulandari', 'putri@tinggal.in'],
            ];

            $start = Carbon::now()->subMonths(5)->startOfMonth();
            $rentals = [];
            foreach ($people as $i => [$roomNumber, $name, $email]) {
                $user = User::create(['name' => $name, 'email' => $email, 'password' => $password, 'phone' => '0812'.str_pad((string) random_int(0, 99999999), 8, '0', STR_PAD_LEFT), 'role' => 'TENANT']);
                $tenant = Tenant::create([
                    'user_id' => $user->id,
                    'ktp_number' => '3174'.str_pad((string) ($i + 1), 12, '0', STR_PAD_LEFT),
                    'emergency_contact' => '0813'.str_pad((string) random_int(0, 99999999), 8, '0', STR_PAD_LEFT),
                    'address' => 'Jl. Contoh No. '.($i + 10).', Jakarta',
                ]);
                $room = $rooms[$roomNumber];
                $room->update(['status' => 'OCCUPIED']);
                $rentals[$roomNumber] = Rental::create([
                    'tenant_id' => $tenant->id,
                    'room_id' => $room->id,
                    'monthly_price' => $room->price,
                    'start_date' => $start->copy()->addDays($i),
                    'status' => 'ACTIVE',
                ]);
            }

            // ---- Tagihan 6 bulan: lama = lunas, bulan lalu = 4 menunggu verifikasi, bulan ini = belum bayar ----
            $waiting = ['101', '102', '103', '104'];
            $methods = ['BANK_TRANSFER', 'E_WALLET', 'BANK_TRANSFER', 'E_WALLET'];
            foreach ($rentals as $roomNumber => $rental) {
                $roomNumber = (string) $roomNumber; // kunci array numerik otomatis jadi int
                for ($m = 5; $m >= 0; $m--) {
                    $month = Carbon::now()->subMonths($m)->startOfMonth();
                    $due = $month->copy()->day(10);
                    $isCurrent = $m === 0;
                    $isPrevious = $m === 1;
                    $pending = $isPrevious && in_array($roomNumber, $waiting, true);

                    $bill = Bill::create([
                        'rental_id' => $rental->id,
                        'bill_month' => $month->month,
                        'bill_year' => $month->year,
                        'amount' => $rental->monthly_price,
                        'due_date' => $due,
                        'status' => $isCurrent ? 'UNPAID' : ($pending ? 'PENDING_VERIFICATION' : 'PAID'),
                    ]);

                    if ($isCurrent) {
                        continue;
                    }

                    $paidAt = $due->copy()->subDays(rand(1, 3));
                    $payment = Payment::create([
                        'bill_id' => $bill->id,
                        'amount' => $bill->amount,
                        'method' => $pending ? $methods[array_search($roomNumber, $waiting)] : 'BANK_TRANSFER',
                        'proof_file_path' => 'db',
                        'status' => $pending ? 'PENDING' : 'APPROVED',
                        'paid_at' => $paidAt,
                        'verified_by_id' => $pending ? null : $owner->id,
                        'verified_at' => $pending ? null : $paidAt->copy()->addDay(),
                    ]);
                    $payment->proof()->create(['mime' => 'image/jpeg', 'data' => $this->samplePng($roomNumber, $month)]);
                }
            }

            // ---- Komplain ----
            $complaints = [
                ['101', 'AC tidak dingin', 'AC di kamar tidak mengeluarkan udara dingin sejak kemarin.', 'FACILITY', 'MEDIUM', 'OPEN'],
                ['104', 'Lampu kamar mati', 'Lampu utama kamar mati dan perlu diganti.', 'ELECTRICITY', 'HIGH', 'IN_PROGRESS'],
                ['105', 'Area parkir kurang bersih', 'Area parkir motor banyak sampah daun.', 'CLEANLINESS', 'LOW', 'OPEN'],
            ];
            foreach ($complaints as [$roomNumber, $title, $description, $category, $priority, $status]) {
                Complaint::create([
                    'tenant_id' => $rentals[$roomNumber]->tenant_id,
                    'title' => $title,
                    'description' => $description,
                    'category' => $category,
                    'priority' => $priority,
                    'status' => $status,
                ]);
            }
        });
    }

    /** Gambar bukti contoh (JPEG base64) dibuat dengan GD. */
    private function samplePng(string $room, Carbon $month): string
    {
        if (! function_exists('imagecreatetruecolor')) {
            return base64_encode('');
        }
        $img = imagecreatetruecolor(360, 220);
        imagefill($img, 0, 0, imagecolorallocate($img, 244, 247, 243));
        imagefilledrectangle($img, 0, 0, 360, 36, imagecolorallocate($img, 53, 122, 69));
        $ink = imagecolorallocate($img, 31, 42, 34);
        imagestring($img, 5, 12, 10, 'BUKTI TRANSFER (CONTOH)', imagecolorallocate($img, 255, 255, 255));
        imagestring($img, 4, 12, 70, 'Kamar '.$room, $ink);
        imagestring($img, 4, 12, 100, $month->format('F Y'), $ink);
        imagestring($img, 3, 12, 190, 'Data demo - bukan transaksi asli', imagecolorallocate($img, 120, 120, 120));
        ob_start();
        imagejpeg($img, null, 80);

        return base64_encode((string) ob_get_clean());
    }
}
