<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Auth;

class Group extends Model
{
    //
    protected $table = 'groups';
    protected $fillable = ['group_name', 'status', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Group::observe(new \App\Observers\UserActionsObserver);
    }

    public function groupUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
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
