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
    public $timestamps = false;
    protected $fillable = [
        'm_menu_id',
        'm_role_id'
    ];

    public function role()
    {
        return $this->belongsToMany(MRoleTabs::class, 'm_role_id');
    }

    public function menu()
    {
        return $this->belongsToMany(MMenuTabs::class, 'm_menu_id');
    }
}
