<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $email = (string) env('AL_OWNER_EMAIL', 'alstudio@owner.id');
        $password = (string) env('AL_OWNER_PASSWORD', '');

        if ($password === '' || str_starts_with($password, 'CHANGE-THIS')) {
            throw new RuntimeException('Set AL_OWNER_PASSWORD in the private .env before running db:seed.');
        }

        $owner = User::firstOrNew(['email' => $email]);
        $owner->name = 'AL';
        $owner->password = Hash::make($password);
        $owner->role = 'owner';
        $owner->email_verified_at = now();
        $owner->save();
    }
}
