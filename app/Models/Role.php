<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Auth;

class Role extends Model
{
    //
    protected $table = 'roles';
    protected $fillable = ['rolename', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Role::observe(new \App\Observers\UserActionsObserver);
    }
}
