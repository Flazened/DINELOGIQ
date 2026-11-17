<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminEmail = env('ADMIN_DEFAULT_EMAIL', 'flazened@gmail.com');
        $adminPassword = env('ADMIN_DEFAULT_PASSWORD', 'vQ8!rN4#zL2@pX7$kM9^dT6&');
        $adminName = env('ADMIN_DEFAULT_NAME', 'Admin Dinelogiq');

        // Provision primary administrator account if not exists
        $admin = User::where('email', $adminEmail)->first();
        if (!$admin) {
            User::create([
                'name' => $adminName,
                'email' => $adminEmail,
                'password' => Hash::make($adminPassword),
                'is_admin' => true,
            ]);
        } else {
            // Ensure is_admin is true without overwriting password
            if (!$admin->is_admin) {
                $admin->is_admin = true;
                $admin->save();
            }
        }

        // Clean up or secure insecure default seed account
        $oldDefault = User::where('email', 'admin@dinelogiq.com')->first();
        if ($oldDefault) {
            // Remove insecure legacy seed account or deactivate admin status
            $oldDefault->delete();
        }
    }
}
