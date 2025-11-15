<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ActivityLog;
use App\Models\User;

class ActivityLogSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();

        $actions = [
            ['action' => 'Tambah Buku', 'target' => 'BookSeeder'],
            ['action' => 'Update Stok Buku', 'target' => 'OrderSeeder'],
        ];

        foreach ($actions as $log) {
            ActivityLog::create([
                'admin_id' => $admin->id,
                'action' => $log['action'],
                'target' => $log['target'],
            ]);
        }
    }
}
