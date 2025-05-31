<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Auth;

class Item extends Model
{
    //
    protected $table = 'items';
    protected $fillable = ['item_name', 'item_code', 'item_serial', 'item_description', 'item_producer', 'price', 'unit_id', 'group_id', 'location_id', 'warranty', 'warranty_lifetime', 'warranty_expires', 'warranty_details', 'item_sold_to', 'item_sold_date', 'item_sold_price', 'unit_measure_id', 'item_lenght', 'item_height', 'item_width', 'item_weight', 'item_per_unit', 'item_reservation', 'item_requirement', 'stock_alert', 'item_note', 'status', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Item::observe(new \App\Observers\UserActionsObserver);
    }

    public function itemUserName()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function itemUpdatedUserName()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function itemCompany()
    {
        return $this->belongsTo(Company::class, 'item_producer');
    }

    public function itemUnit()
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }

    public function itemUnitMeasure()
    {
        return $this->belongsTo(UnitMeasure::class, 'unit_measure_id');
    }

    public function itemGroup()
    {
        return $this->belongsTo(Group::class, 'group_id');
    }

    public function itemLocation()
    {
        return $this->belongsTo(ItemLocation::class, 'location_id');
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
