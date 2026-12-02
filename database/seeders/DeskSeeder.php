<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\HouseholdCard::query()->updateOrCreate(
            ['household' => 'Household 1'],
            [
                'household' => 'Household 1',
                'ministry' => 'Ministry 1',
                'joined_on' => '2026-12-02',
                'printable' => true,
                'adults' => 3,
                'status' => 'member',
                'pastoral' => 'Notes for pastoral note on record 1.'
            ]
        );
        \App\Models\HouseholdCard::query()->updateOrCreate(
            ['household' => 'Household 2'],
            [
                'household' => 'Household 2',
                'ministry' => 'Ministry 2',
                'joined_on' => '2026-12-03',
                'printable' => false,
                'adults' => 7,
                'status' => 'attender',
                'pastoral' => 'Notes for pastoral note on record 2.'
            ]
        );
        \App\Models\HouseholdCard::query()->updateOrCreate(
            ['household' => 'Household 3'],
            [
                'household' => 'Household 3',
                'ministry' => 'Ministry 3',
                'joined_on' => '2026-12-04',
                'printable' => true,
                'adults' => 11,
                'status' => 'homebound',
                'pastoral' => 'Notes for pastoral note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Flockbook Ministry',
                'reach' => 'desk1@church-directory.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'deacon',
                'place_name' => 'Flockbook Ministry',
                'reach' => 'desk2@church-directory.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'elder',
                'place_name' => 'Flockbook Ministry',
                'reach' => 'desk3@church-directory.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
    }
}
