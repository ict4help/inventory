<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Auth;

class UserAction extends Model
{
    //
    protected $table = 'user_actions';
    protected $fillable = ['action', 'app_table', 'model_id', 'ip', 'user_id', 'user_name'];

    public function useractionUserName()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public static function isAdmin() {

        return Auth::check() && Auth::user()->role_id == 1;
    }

    public static function isUser() {

        return Auth::check() && Auth::user()->role_id == 2;
    }
}
