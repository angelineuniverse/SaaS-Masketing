<?php

namespace Modules\Users\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class UserTabs extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        't_company_tabs_id',
        'email',
        'name',
        'password',
        'isactive',
        'verify',
        'verify_date',
        'm_role_tabs_id',
    ];

    // protected static function newFactory(): UserTabsFactory
    // {
    //     // return UserTabsFactory::new();
    // }
}
