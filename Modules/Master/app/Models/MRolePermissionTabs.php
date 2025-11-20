<?php

namespace Modules\Master\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Master\Database\Factories\MRolePermissionTabsFactory;

class MRolePermissionTabs extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'm_menu_id',
        'm_role_id'
    ];

    // protected static function newFactory(): MRolePermissionTabsFactory
    // {
    //     // return MRolePermissionTabsFactory::new();
    // }
}
