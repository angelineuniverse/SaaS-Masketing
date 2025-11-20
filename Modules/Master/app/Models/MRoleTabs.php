<?php

namespace Modules\Master\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Master\Database\Factories\MRoleTabsFactory;

class MRoleTabs extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        't_company_tabs_id',
        'name',
    ];

    // protected static function newFactory(): MRoleTabsFactory
    // {
    //     // return MRoleTabsFactory::new();
    // }
}
