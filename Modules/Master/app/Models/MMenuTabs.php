<?php

namespace Modules\Master\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Master\Database\Factories\MMenuTabsFactory;

class MMenuTabs extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'route',
        'icon',
        'parent_id',
        'order',
        'isactive'
    ];

    // protected static function newFactory(): MMenuTabsFactory
    // {
    //     // return MMenuTabsFactory::new();
    // }
}
