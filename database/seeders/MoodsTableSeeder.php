<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MoodsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ID user yang akan diasosiasikan dengan data mood
        // Ganti dengan user_id yang sesuai di database Anda
        $userId = 1;

        // Inisialisasi tanggal
        $startDate = Carbon::create(2025, 8, 1); // 1 Agustus 2025
        $endDate = Carbon::create(2025, 8, 31); // 31 Agustus 2025

        $moodsData = [];

        // Generate data untuk setiap hari dalam bulan Agustus 2025
        for ($date = $startDate; $date->lte($endDate); $date->addDay()) {
            $moodValue = rand(1, 4); // Nilai mood acak antara 1-4

            // Opsional: tambahkan catatan berdasarkan nilai mood
            $note = $this->generateNote($moodValue);

            $moodsData[] = [
                'user_id' => $userId,
                'mood' => $moodValue,
                'note' => $note,
                'date' => $date->format('Y-m-d'),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // Masukkan data ke dalam tabel moods
        DB::table('moods')->insert($moodsData);

        $this->command->info('Seeder MoodsTableSeeder berhasil dijalankan! Data mood untuk Agustus 2025 telah ditambahkan.');
    }

    /**
     * Generate catatan berdasarkan nilai mood
     */
    private function generateNote(int $moodValue): string
    {
        $notes = [
            1 => 'Hari yang cukup menantang. Butuh waktu untuk diri sendiri.',
            2 => 'Ada beberapa hal yang bisa disyukuri hari ini.',
            3 => 'Hari yang cukup baik. Beberapa momen menyenangkan terjadi.',
            4 => 'Hari yang luar biasa! Penuh energi dan semangat.'
        ];

        return $notes[$moodValue] ?? 'Catatan harian.';
    }
}