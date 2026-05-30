<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class MakeDemoAdmin extends Seeder
{
    public function run(): void
    {
        $demoUser = User::where('email', 'demo@example.com')->first();
        if ($demoUser) {
            $demoUser->makeAdmin();
            $this->command->info('✓ demo@example.com is now an admin');
        }
    }
}
