<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Auth;

class Setting extends Model
{
    protected $table = 'settings';
    protected $fillable = ['appname', 'license', 'imgheight', 'imgwidth', 'sitepath', 'cron_email', 'showdoc', 'showdescr', 'googleanalyticstatus', 'googleanalytic', 'menustylesheetshowstatus', 'menustylesheetshow', 'menustylesheetnotshow', 'showdonation', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Setting::observe(new \App\Observers\UserActionsObserver);
    }

    public function settingUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function settingUpdatedUserName()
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
