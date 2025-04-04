<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Permission;
use Auth;

class Unit extends Model
{
    //
    protected $table = 'units';
    protected $fillable = ['unitname', 'status', 'created_by', 'updated_by'];

    public function unitUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function unitUpdatedUserName()
    {
        return $this->belongsTo(User::class, 'updated_by');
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
