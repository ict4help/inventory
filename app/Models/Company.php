<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Permission;
use Auth;

class Company extends Model
{
    //
    protected $table = 'companies';
    protected $fillable = ['name', 'vatnr', 'cuinr', 'cifnr', 'phonenumber', 'country', 'city', 'zip', 'email', 'county', 'address', 'bank_name', 'bank_account', 'website', 'status', 'default_currency', 'note', 'term', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Company::observe(new \App\Observers\UserActionsObserver);
    }

    public function countryName()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public function companyUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function companyUpdatedUserName()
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
