<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\HolyEvent::query()->updateOrCreate(
            ['event_name' => 'Event 1'],
            [
                'event_name' => 'Event 1',
                'tradition' => 'Host tradition 1',
                'meets_on' => '2026-12-02 07:30',
                'hall_name' => 'Hall 1',
                'guests_invited' => true,
                'expected' => 3,
                'plan' => 'Notes for plan on record 1.'
            ]
        );
        \App\Models\HolyEvent::query()->updateOrCreate(
            ['event_name' => 'Event 2'],
            [
                'event_name' => 'Event 2',
                'tradition' => 'Host tradition 2',
                'meets_on' => '2026-12-03 08:30',
                'hall_name' => 'Hall 2',
                'guests_invited' => false,
                'expected' => 7,
                'plan' => 'Notes for plan on record 2.'
            ]
        );
        \App\Models\HolyEvent::query()->updateOrCreate(
            ['event_name' => 'Event 3'],
            [
                'event_name' => 'Event 3',
                'tradition' => 'Host tradition 3',
                'meets_on' => '2026-12-04 09:30',
                'hall_name' => 'Hall 3',
                'guests_invited' => true,
                'expected' => 11,
                'plan' => 'Notes for plan on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Holydates Community',
                'reach' => 'desk1@religious-event-planner.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Multi-faith desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'guide',
                'place_name' => 'Holydates Community',
                'reach' => 'desk2@religious-event-planner.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Multi-faith desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'host',
                'place_name' => 'Holydates Community',
                'reach' => 'desk3@religious-event-planner.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Multi-faith desk.',
            ]
        );
    }
}
