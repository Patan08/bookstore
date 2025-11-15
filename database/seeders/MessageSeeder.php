<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Message;
use App\Models\User;

class MessageSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil semua user dengan role 'user'
        $users = User::where('role', 'user')->get();

        foreach ($users as $user) {

            // Buat beberapa thread untuk tiap user
            for ($i = 1; $i <= 3; $i++) {
                // Pesan awal dari user
                $rootMessage = Message::create([
                    'user_id' => $user->id,
                    'message' => "Halo Admin, ini pertanyaan nomor $i dari " . $user->name,
                    'parent_id' => null,
                ]);

                // Balasan admin
                Message::create([
                    'admin_id' => 1, // ID admin, pastikan ada admin
                    'user_id' => $user->id,
                    'message' => "Halo " . $user->name . ", terima kasih atas pertanyaannya. Ini balasan untuk pesan nomor $i.",
                    'parent_id' => $rootMessage->id,
                ]);

                // Balasan lanjutan user
                Message::create([
                    'user_id' => $user->id,
                    'message' => "Terima kasih admin! Saya mengerti untuk pesan nomor $i.",
                    'parent_id' => $rootMessage->id,
                ]);
            }
        }
    }
}
