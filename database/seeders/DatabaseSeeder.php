<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $seats = [];

        foreach ([1, 2] as $zone) {
            foreach (range('A', 'M') as $row) {
                foreach (range(1, 6) as $number) {
                    $seats[] = [
                        'name' => $row . (($zone - 1) * 6 + $number),
                        'type' => $row <= 'G' ? 'VIP' : 'Standard',
                        'zone' => (string) $zone,
                        'is_active' => (ord($row) + $number + $zone) % 4 !== 0,
                    ];
                }
            }
        }

        DB::table('zones')->upsert($seats, ['name'], ['type', 'zone', 'is_active']);
    }
}
