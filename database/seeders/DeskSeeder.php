<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\AmalCheck::query()->updateOrCreate(
            ['amal_name' => 'Amal 1'],
            [
                'amal_name' => 'Amal 1',
                'checked_on' => '2026-12-02',
                'kept' => true,
                'streak' => 3,
                'broke' => true,
                'category' => 'salah',
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\AmalCheck::query()->updateOrCreate(
            ['amal_name' => 'Amal 2'],
            [
                'amal_name' => 'Amal 2',
                'checked_on' => '2026-12-03',
                'kept' => false,
                'streak' => 7,
                'broke' => false,
                'category' => 'quran',
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\AmalCheck::query()->updateOrCreate(
            ['amal_name' => 'Amal 3'],
            [
                'amal_name' => 'Amal 3',
                'checked_on' => '2026-12-04',
                'kept' => true,
                'streak' => 11,
                'broke' => true,
                'category' => 'dhikr',
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'household',
                'place_name' => 'Amalhabit Masjid',
                'reach' => 'desk1@islamic-habit-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'imam',
                'place_name' => 'Amalhabit Masjid',
                'reach' => 'desk2@islamic-habit-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'teacher',
                'place_name' => 'Amalhabit Masjid',
                'reach' => 'desk3@islamic-habit-tracker.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
    }
}
