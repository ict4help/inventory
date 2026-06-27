<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Item;
use App\Models\Label;
use Auth;

class PrintLabel extends Model
{
    //
    protected $table = 'print_labels';
    protected $fillable = ['item_id', 'label_id', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        PrintLabel::observe(new \App\Observers\UserActionsObserver);
    }

    public function printLabelUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function printLabelUpdatedUserName()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function printLabelItemName()
    {
        return $this->belongsTo(Item::class, 'item_id');
    }

    public function printLabelLabelName()
    {
        return $this->belongsTo(Label::class, 'label_id');
    }

    public static function isAdmin() {

        return Auth::check() && Auth::user()->role_id == 1;
    }

    public static function isUser() {

        return Auth::check() && Auth::user()->role_id == 2;
    }
}
