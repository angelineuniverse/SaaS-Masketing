<?php

namespace Modules\Master\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Master\Database\Factories\TPermissionDetailTabsFactory;

class TPermissionDetailTabs extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    public $timestamps = false;
    protected $fillable = [
        'm_role_permission_tabs_id',
        'can_create',
        'can_read',
        'can_update',
        'can_delete'
    ];

    // protected static function newFactory(): TPermissionDetailTabsFactory
    // {
    //     // return TPermissionDetailTabsFactory::new();
    // }
}
