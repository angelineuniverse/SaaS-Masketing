<?php

namespace Modules\Master\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Master\Database\Factories\MCodeTabsFactory;

class MCodeTabs extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    public $timestamps = false;
    public $fillable = [
        'preffix',
        'start',
        'length',
        'year',
        'description'
    ];

    public static function generateCode($prefix)
    {
        $serial = self::where('preffix', $prefix)->first();
        if ($serial->year != date("y")) {
            $serial->update([
                'year' => date("y"),
                'start' => 1
            ]);
        }
        $next_value = $serial->start;
        $serial->increment('start', 1);
        return $serial->preffix . $serial->year . str_pad($next_value, $serial->length, '0', STR_PAD_LEFT);
    }
}
