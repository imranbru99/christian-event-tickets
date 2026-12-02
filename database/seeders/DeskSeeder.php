<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\EventTicket::query()->updateOrCreate(
            ['event_name' => 'Event 1'],
            [
                'event_name' => 'Event 1',
                'holder_name' => 'Holder 1',
                'event_on' => '2026-12-02',
                'price' => 18.50,
                'scanned' => true,
                'seat_code' => 'Seat 1',
                'door_note' => 'Notes for door note on record 1.'
            ]
        );
        \App\Models\EventTicket::query()->updateOrCreate(
            ['event_name' => 'Event 2'],
            [
                'event_name' => 'Event 2',
                'holder_name' => 'Holder 2',
                'event_on' => '2026-12-03',
                'price' => 36.50,
                'scanned' => false,
                'seat_code' => 'Seat 2',
                'door_note' => 'Notes for door note on record 2.'
            ]
        );
        \App\Models\EventTicket::query()->updateOrCreate(
            ['event_name' => 'Event 3'],
            [
                'event_name' => 'Event 3',
                'holder_name' => 'Holder 3',
                'event_on' => '2026-12-04',
                'price' => 54.50,
                'scanned' => true,
                'seat_code' => 'Seat 3',
                'door_note' => 'Notes for door note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Pewticket Ministry',
                'reach' => 'desk1@christian-event-tickets.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'deacon',
                'place_name' => 'Pewticket Ministry',
                'reach' => 'desk2@christian-event-tickets.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'elder',
                'place_name' => 'Pewticket Ministry',
                'reach' => 'desk3@christian-event-tickets.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
    }
}
