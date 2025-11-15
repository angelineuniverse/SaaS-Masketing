<?php

namespace Modules\Master\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Master\Database\Factories\TCompanyTabsFactory;

class TCompanyTabs extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'code',
        'm_status_tabs_id',
        'name',
        'address',
        'email',
        'contact',
        'verify_date',
        'expired_date'
    ];

    // protected static function newFactory(): TCompanyTabsFactory
    // {
    //     // return TCompanyTabsFactory::new();
    // }
}
