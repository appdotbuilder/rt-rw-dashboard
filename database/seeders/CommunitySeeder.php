<?php

namespace Database\Seeders;

use App\Models\CorrespondenceLetter;
use App\Models\FinancialTransaction;
use App\Models\Resident;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CommunitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create residents
        $residents = Resident::factory(50)
            ->create();

        // Create some head of families
        Resident::factory(15)
            ->headOfFamily()
            ->active()
            ->create();

        // Create financial transactions
        FinancialTransaction::factory(30)
            ->income()
            ->create();

        FinancialTransaction::factory(25)
            ->expense()
            ->create();

        // Create correspondence letters using existing residents
        $existingResidents = Resident::active()->get();
        
        if ($existingResidents->count() > 0) {
            foreach ($existingResidents->take(20) as $resident) {
                CorrespondenceLetter::factory()
                    ->issued()
                    ->create(['resident_id' => $resident->id]);
            }
        }
    }
}