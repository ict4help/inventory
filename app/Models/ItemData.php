<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemData extends Model
{
    //
    protected $table = 'item_data';
    protected $fillable = ['pl_id', 'itemdata', 'left', 'top', 'width', 'height'];

    public static function boot()
    {
        parent::boot();

        ItemData::observe(new \App\Observers\UserActionsObserver);
    }

    public static function isAdmin() {

        return Auth::check() && Auth::user()->role_id == 1;
    }

    public static function isUser() {

        return Auth::check() && Auth::user()->role_id == 2;
    }
}
