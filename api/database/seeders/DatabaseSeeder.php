<?php

namespace Database\Seeders;

use App\Models\position;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $data = [
            'Frontend Engineer' => [
                ['Ada Okafor', 'new'],
                ['Tunde Bello', 'new'],
                ['Chioma Eze', 'shortlisted'],
                ['Ibrahim Musa', 'declined'],
            ],
            'Backend Engineer' => [
                ['Grace Adeyemi', 'new'],
                ['Emeka Nwosu', 'new'],
                ['Fatima Sani', 'shortlisted'],
            ],
        ];

        foreach ($data as $title => $applicants) {
            $role = position::create(['title' => $title]);

            foreach ($applicants as [$name, $status]) {
                $role->applications()->create(['applicant_name' => $name, 'status' => $status]);
            }
        }
    }
}
