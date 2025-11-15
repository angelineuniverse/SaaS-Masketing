<?php

namespace Modules\Master\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MasterStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('m_status_tabs')->insert(array(
            [ 'title' => 'DRAFT', 'color' => 'gray' ],
            [ 'title' => 'ACTIVE', 'color' => 'green' ],
            [ 'title' => 'NOT ACTIVE', 'color' => 'red' ],
            [ 'title' => 'SUCCESS', 'color' => 'green'],
            [ 'title' => 'FAILURE', 'color' => 'red'],
        ));
    }
}
