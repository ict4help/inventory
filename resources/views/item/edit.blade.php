@extends('layouts.app')

@section('content')

<?php use App\Models\Item;?>

@if(Item::isUser() OR Item::isAdmin())

<title>{{ __('general.Item') }}</title>

<div class="shadow p-2 text-start px-4"> 

    <div class="text-left fs-4"><b>{{ __('general.Item') }} | {{ __('general.Edit') }}</b></div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('item.update', $items->id) }}">
    @csrf
    @method('PUT')
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-12 col-md-6 mb-4">
                <label class="input-group mb-1" for="itemName">{{ __('general.Name') }}</label>
                <input type="text" name="item_name" value="{{$items->item_name}}" id="itemName" class="form-control" aria-label="itemName" required>
            </div>

            <div class="col-sm-6 col-md-3 mb-4">
                <label class="input-group mb-1" for="itemCode">{{ __('general.Code') }}</label>
                <input type="text" name="item_code" value="{{$items->item_code}}" id="itemCode" class="form-control" aria-label="itemCode" required>
            </div>

            <div class="col-sm-6 col-md-3 mb-4">
                <label class="input-group mb-1" for="itemSerial">{{ __('general.Serial') }}</label>
                <input type="text" name="item_serial" value="{{$items->item_serial}}" id="itemSerial" class="form-control" aria-label="itemSerial" required>
            </div>

            <div class="col-sm-12 mb-4">
                <label class="input-group mb-1" for="itemDescription">{{ __('general.Description') }} {{ __('general.255_char') }}</label>
                <textarea type="textarea" maxlength="255" name="item_description" id="itemDescription" class="form-control" aria-label="itemDescription" rows="5" required>{{$items->item_description}}</textarea>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="itemProducer">{{ __('general.Producer') }}</label>
                <select class="form-select" name="item_producer" id="itemProducer" aria-label="itemProducer" required>
                    <option value="{{ $items->item_producer }}" selected>{!! $items->itemCompany['name'] ?? ''!!}</option>
                    @foreach($companies as $company) <option value="{{ $company->id }}">{{ $company->name }}</option>@endforeach
                </select>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="priceItem">{{ __('general.Price') }}</label>
                <input type="number" step="any" min="0" name="price" value="{{$items->price}}" id="priceItem" class="form-control" aria-label="priceItem" required>
            </div>
            
            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="unitItem">{{ __('general.Unit') }}</label>
                <select class="form-select" name="unit_id" id="unitItem" aria-label="unitItem" required>
                    <option value="{{ $items->unit_id }}" selected>{!! $items->itemUnit['unitname'] ?? ''!!}</option>
                    @foreach($units as $unit) <option value="{{ $unit->id }}">{{ $unit->unitname }}</option>@endforeach
                </select>
            </div>

            <div class="col-sm-6 col-md-4">
                <div class="mb-4 input-group">
                    <label class="input-group mb-1" for="groupId">{{ __('general.Group') }}</label>
                    <select class="form-select" name="group_id" id="groupId" aria-label="groupId" required>
                        <option value="{{ $items->group_id }}" selected>{!! $items->itemGroup['group_name'] ?? ''!!}</option>
                        @foreach($groups as $group) <option value="{{ $group->id }}">{{ $group->group_name }}</option>@endforeach
                    </select>
                    <span class="input-group-text" id="basic-addon1"><a data-bs-toggle="modal" data-bs-target="#groupModal"><i class="bi bi-plus-lg"></i></a></span>
                </div>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="locationId">{{ __('general.Location') }}</label>
                <select class="form-select" name="location_id" id="locationId" aria-label="locationId" required>
                    <option value="{{ $items->location_id }}" selected>{!! $items->itemLocation['itemlocation_name'] ?? ''!!}</option>
                    @foreach($itemlocations as $itemlocation) <option value="{{ $itemlocation->id }}">{{ $itemlocation->itemlocation_name }}</option>@endforeach
                </select>
            </div>

            <div class="col-sm-6 col-md-1 mb-4">
                <label class="input-group mb-1" for="itemWarranty">{{ __('general.Warranty') }}</label>
                <input type="checkbox" name="warranty" id="itemWarranty" class="form-check-input" aria-label="itemWarranty" {{ $items->warranty ? 'checked' : '' }}>
            </div>

            <div class="col-sm-6 col-md-1 mb-4">
                <label class="input-group mb-1" for="itemWarrantyLifeTime">{{ __('general.Lifetime') }}</label>
                <input type="checkbox" name="warranty_lifetime" id="itemWarrantyLifeTime" class="form-check-input" aria-label="itemWarrantyLifeTime" {{ $items->warranty_lifetime ? 'checked' : '' }}>
            </div>

            <div class="col-sm-6 col-md-2 mb-4">
                <label class="input-group mb-1" for="itemWarrantyExpires">{{ __('general.Expires') }}</label>
                <input type="date" name="warranty_expires" value="{{$items->warranty_expires}}" id="itemWarrantyExpires" class="form-control" aria-label="itemWarrantyExpires">
            </div>

            <div class="col-sm-12 mb-4">
                <label class="input-group mb-1" for="warrantyDetails">{{ __('general.Warranty') }} {{ __('general.Details') }} {{ __('general.255 char') }}</label>
                <textarea type="textarea" maxlength="255" name="warranty_details" id="warrantyDetails" class="form-control" aria-label="warrantyDetails" rows="10">{{$items->warranty_details}}</textarea>
            </div>

            <div class="col-sm-6 col-md-6 mb-4">
                <label class="input-group mb-1" for="itemSoldTo">{{ __('general.Item_Sold_To') }}</label>
                <select class="form-select" name="item_sold_to" id="itemSoldTo" aria-label="itemSoldTo">
                    <option value="{{$items->item_sold_to}}" selected>{!! $items->itemCompany['name'] ?? ''!!}</option>
                    @foreach($companies as $company) <option value="{{ $company->id }}">{{ $company->name }}</option>@endforeach
                </select>
            </div>

            <div class="col-sm-6 col-md-3 mb-4">
                <label class="input-group mb-1" for="itemSoldDate">{{ __('general.Item_Sold_Date') }}</label>
                <input type="date" name="item_sold_date" value="{{$items->item_sold_date}}" id="itemSoldDate" class="form-control" aria-label="itemSoldDate">
            </div>

            <div class="col-sm-6 col-md-3 mb-4">
                <label class="input-group mb-1" for="itemSoldPrice">{{ __('general.Item_Sold_Price') }}</label>
                <input type="number" step="any" min="0" name="item_sold_price" value="{{$items->item_sold_price}}" id="itemSoldPrice" class="form-control" aria-label="itemSoldPrice">
            </div>

            <div class="col-sm-6 col-md-2 mb-4">
                <label class="input-group mb-1" for="unitMeasurement">{{ __('general.Unit_Of_Measurement') }}</label>
                <select class="form-select" name="unit_measurement" id="unitMeasurement" aria-label="unitMeasurement" required>
                    <option value="{{ $items->unit_measurement }}" selected>{!! $items->itemUnitMeasurement['unitname'] ?? ''!!}</option>
                    @foreach($units as $unit) <option value="{{ $unit->id }}">{{ $unit->unitname }}</option>@endforeach
                </select>
            </div>

            <div class="col-sm-6 col-md-2 mb-4">
                <label class="input-group mb-1" for="itemLenght">{{ __('general.Item_Lenght') }}</label>
                <input type="number" step="any" min="0" name="item_lenght" value="{{$items->item_lenght}}" id="itemLenght" class="form-control" aria-label="itemLenght">
            </div>

            <div class="col-sm-6 col-md-2 mb-4">
                <label class="input-group mb-1" for="itemHeight">{{ __('general.Item_Height') }}</label>
                <input type="number" step="any" min="0" name="item_height" value="{{$items->item_height}}" id="itemHeight" class="form-control" aria-label="itemHeight">
            </div>

            <div class="col-sm-6 col-md-2 mb-4">
                <label class="input-group mb-1" for="itemWidth">{{ __('general.Item_Width') }}</label>
                <input type="number" step="any" min="0" name="item_width" value="{{$items->item_width}}" id="itemWidth" class="form-control" aria-label="itemWidth">
            </div>

            <div class="col-sm-6 col-md-2 mb-4">
                <label class="input-group mb-1" for="itemWeight">{{ __('general.Item_Weight') }}</label>
                <input type="number" step="any" min="0" name="item_weight" value="{{$items->item_weight}}" id="itemWeight" class="form-control" aria-label="itemWeight">
            </div>

            <div class="col-sm-6 col-md-2 mb-4">
                <label class="input-group mb-1" for="itemPerUnit">{{ __('general.Item_Per_Unit') }}</label>
                <input type="number" step="any" min="0" name="item_per_unit" value="{{$items->item_per_unit}}" id="itemPerUnit" class="form-control" aria-label="itemPerUnit">
            </div>

            <div class="col-sm-6 col-md-2 mb-4">
                <label class="input-group mb-1" for="itemReservation">{{ __('general.Item_Reservation') }}</label>
                <input type="number" step="any" min="0" name="item_reservation" value="{{$items->item_reservation}}" id="itemReservation" class="form-control" aria-label="itemReservation">
            </div>

            <div class="col-sm-6 col-md-2 mb-4">
                <label class="input-group mb-1" for="itemRequirement">{{ __('general.Item_Requirement') }}</label>
                <input type="number" step="any" min="0" name="item_requirement" value="{{$items->item_requirement}}" id="itemRequirement" class="form-control" aria-label="itemRequirement">
            </div>

            <div class="col-sm-6 col-md-2 mb-4">
                <label class="input-group mb-1" for="stockAlert">{{ __('general.Stock_Alert') }}</label>
                <input type="number" step="any" min="0" name="stock_alert" value="{{$items->stock_alert}}" id="stockAlert" class="form-control" aria-label="stockAlert">
            </div>

            <div class="col-sm-6 col-md-2 mb-4">
                <label class="input-group mb-1" for="statusItem">{{ __('general.Status') }}</label>
                <select class="form-select" name="status" id="statusItem" aria-label="statusItem" required>
                    <option value="{{ $items->status }}" selected>{{ $items->status }}</option>
                    <option value="Active">{{ __('general.Active') }}</option>
                    <option value="Inactive">{{ __('general.Inactive') }}</option>
                </select>
            </div>

            <div class="col-sm-12 mb-4">
                <label class="input-group mb-1" for="itemNote">{{ __('general.Notes') }} {{ __('general.255_char') }}</label>
                <textarea type="textarea" name="item_note" id="itemNote" class="form-control" aria-label="itemNote" rows="10">{{$items->item_note}}</textarea>
            </div>

        </div>
    </div><!-- <hr> -->

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">{{ __('general.Cancel') }}</a> -->
            <a href="{{ route('item.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>

    </form>

    @include('item.item_group_modal')

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('general.Forbiden_access') }}
    </div>
@endif
@stop