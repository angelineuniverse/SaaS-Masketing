<?php

namespace Modules\Master\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Master\Database\Factories\MMenuRoleTabsFactory;

class MMenuRoleTabs extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    public $fillable = [
        'm_menu_id',
        'm_role_id',
        'can_create',
        'can_read',
        'can_update',
        'can_delete'
    ];

    // protected static function newFactory(): MMenuRoleTabsFactory
    // {
    //     // return MMenuRoleTabsFactory::new();
    // }
}
