<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Auth;

class Label extends Model
{
    //
    protected $table = 'labels';
    protected $fillable = ['lname', 'lstart', 'lend', 'lmeasure', 'lheight', 'lwidth', 'lsbottom', 'lsleft', 'pheight', 'pwidth', 'padtop', 'padbottom', 'padleft', 'padright', 'status', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Label::observe(new \App\Observers\UserActionsObserver);
    }

    public function labelUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public static function isAdmin() {

        return Auth::check() && Auth::user()->role_id == 1;
    }

    public static function isUser() {

        return Auth::check() && Auth::user()->role_id == 2;
    }
}
