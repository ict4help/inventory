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

        $userperm = User::where('id', Auth::user()->id)->where('role_id', 1)->value('id');

        return $userperm == Auth::user()->id;
    }

    public static function isUser() {

        $userperm = User::where('id', Auth::user()->id)->where('role_id', 2)->value('id');

        return $userperm == Auth::user()->id;
    }
}
