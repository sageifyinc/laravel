<?php

namespace Database\Seeders;

use App\Models\MasterData;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $datas = [
            ['type' => 'category', 'key' => 'work',          'value' => 'Work'],
            ['type' => 'category', 'key' => 'personal',      'value' => 'Personal'],
            ['type' => 'category', 'key' => 'errands',       'value' => 'Errands'],
            ['type' => 'category', 'key' => 'health',        'value' => 'Health'],
            ['type' => 'category', 'key' => 'study',         'value' => 'Study'],
            ['type' => 'category', 'key' => 'admin/finance', 'value' => 'Admin/Finance'],
            ['type' => 'category', 'key' => 'kids',          'value' => 'Kids'],
        ];

        MasterData::upsert(
            $datas,
            ['type', 'key'],
            ['value']
        );
    }
}
