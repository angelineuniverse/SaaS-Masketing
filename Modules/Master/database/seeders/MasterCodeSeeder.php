<?php

namespace Modules\Master\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MasterCodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('m_code_tabs')->insert(array(
            [
                'preffix' => 'CMP',
                'start' => 1,
                'length' => 3,
                'year' => date('y'),
                'description' => 'Company Code',
            ],
        ));
    }
}
