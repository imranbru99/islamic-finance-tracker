<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\HalalContract::query()->updateOrCreate(
            ['contract_name' => 'Contract 1'],
            [
                'contract_name' => 'Contract 1',
                'signed_on' => '2026-12-02',
                'profit' => 18.50,
                'riba_refused' => true,
                'contract_type' => 'murabaha',
                'scholar' => 'Scholar consulted 1',
                'terms' => 'Notes for terms on record 1.'
            ]
        );
        \App\Models\HalalContract::query()->updateOrCreate(
            ['contract_name' => 'Contract 2'],
            [
                'contract_name' => 'Contract 2',
                'signed_on' => '2026-12-03',
                'profit' => 36.50,
                'riba_refused' => false,
                'contract_type' => 'musharakah',
                'scholar' => 'Scholar consulted 2',
                'terms' => 'Notes for terms on record 2.'
            ]
        );
        \App\Models\HalalContract::query()->updateOrCreate(
            ['contract_name' => 'Contract 3'],
            [
                'contract_name' => 'Contract 3',
                'signed_on' => '2026-12-04',
                'profit' => 54.50,
                'riba_refused' => true,
                'contract_type' => 'mudarabah',
                'scholar' => 'Scholar consulted 3',
                'terms' => 'Notes for terms on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'household',
                'place_name' => 'Halaledger Masjid',
                'reach' => 'desk1@islamic-finance-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'imam',
                'place_name' => 'Halaledger Masjid',
                'reach' => 'desk2@islamic-finance-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'teacher',
                'place_name' => 'Halaledger Masjid',
                'reach' => 'desk3@islamic-finance-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
    }
}
