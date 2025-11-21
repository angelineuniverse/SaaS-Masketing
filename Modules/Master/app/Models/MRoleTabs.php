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
    public $timestamps = true;
    protected $fillable = [
        't_company_tabs_id',
        'name',
        'owner'
    ];

    public function company()
    {
        return $this->belongsTo(TCompanyTabs::class, 't_company_tabs_id', 'id');
    }

    public function permission()
    {
        return $this->belongsToMany(MRolePermissionTabs::class, 'id', 'm_role_id');
    }
}
