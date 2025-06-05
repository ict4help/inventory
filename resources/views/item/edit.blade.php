@extends('layouts.app')

@section('content')

<?php use App\Models\Item;?>

@if(Item::isUser() OR Item::isAdmin())

<title>{{ __('general.Item') }}</title>

<div class="shadow p-2 text-start px-4"> 

    <div class="text-left fs-4"><b>{{ __('general.Item') }} | {{ __('general.Edit') }}</b></div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('item.update', $item->id) }}">
    @csrf
    @method('PUT')
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-12 col-md-6 mb-4">
                <label class="input-group mb-1" for="itemName">{{ __('general.Name') }}</label>
                <input type="text" name="item_name" value="{{$item->item_name}}" id="itemName" class="form-control" aria-label="itemName" required>
            </div>

            <div class="col-sm-6 col-md-3 mb-4">
                <label class="input-group mb-1" for="itemCode">{{ __('general.Code') }}</label>
                <input type="text" name="item_code" value="{{$item->item_code}}" id="itemCode" class="form-control" aria-label="itemCode" required>
            </div>

            <div class="col-sm-6 col-md-3 mb-4">
                <label class="input-group mb-1" for="itemerial">{{ __('general.Serial') }}</label>
                <input type="text" name="item_serial" value="{{$item->item_serial}}" id="itemerial" class="form-control" aria-label="itemerial" required>
            </div>

            <div class="col-sm-12 mb-4">
                <label class="input-group mb-1" for="itemDescription">{{ __('general.Description') }} {{ __('general.255_char') }}</label>
                <textarea type="textarea" maxlength="255" name="item_description" id="itemDescription" class="form-control" aria-label="itemDescription" rows="5" required>{{$item->item_description}}</textarea>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <div class="mb-4 input-group">
                    <label class="input-group mb-1" for="itemProducer">{{ __('general.Producer') }}</label>
                    <select class="form-select" name="item_producer" id="itemProducer" aria-label="itemProducer" required>
                    <option value="" disabled {{ !$item->item_producer ? 'selected' : '' }}>{{ __('general.Select') }}</option>
                    @foreach($companies as $company) <option value="{{ $company->id }}" {{ $item->item_producer == $company->id ? 'selected' : '' }}>{{ $company->name }}</option>@endforeach
                </select>
                    <span class="input-group-text" id="basic-addon1"><a data-bs-toggle="modal" data-bs-target="#producerModal"><i class="bi bi-plus-lg"></i></a></span>
                </div>
            </div>

            <div class="col-sm-6 col-md-2 mb-4">
                <label class="input-group mb-1" for="priceItem">{{ __('general.Price') }}</label>
                <input type="number" step="any" min="0" name="price" value="{{$item->price}}" id="priceItem" class="form-control" aria-label="priceItem" required>
            </div>
            
            <div class="col-sm-6 col-md-3 mb-4">
                <div class="mb-4 input-group">
                    <label class="input-group mb-1" for="unitItem">{{ __('general.Unit') }}</label>
                    <select class="form-select" name="unit_id" id="unitMeasure" aria-label="unitMeasure" required>
                        <option value="" disabled {{ !$item->unit_id ? 'selected' : '' }}>{{ __('general.Select') }}</option>
                        @foreach($units as $unit) <option value="{{ $unit->id }}" {{ $item->unit_id == $unit->id ? 'selected' : '' }}>{{ $unit->unitname }}</option>@endforeach
                    </select>
                    <span class="input-group-text" id="basic-addon1"><a data-bs-toggle="modal" data-bs-target="#unitModal"><i class="bi bi-plus-lg"></i></a></span>
                </div>
            </div>

            <div class="col-sm-6 col-md-3 mb-4">
                <div class="mb-4 input-group">
                    <label class="input-group mb-1" for="unitMeasure">{{ __('general.UnitMeasure') }}</label>
                    <select class="form-select" name="unit_measure_id" id="unitMeasure" aria-label="unitMeasure" required>
                        <option value="" disabled {{ !$item->unit_measure_id ? 'selected' : '' }}>{{ __('general.Select') }}</option>
                        @foreach($unitmeasures as $unitmeasure) <option value="{{ $unitmeasure->id }}" {{ $item->unit_measure_id == $unitmeasure->id ? 'selected' : '' }}>{{ $unitmeasure->unitmeasurename }}</option>@endforeach
                    </select>
                    <span class="input-group-text" id="basic-addon1"><a data-bs-toggle="modal" data-bs-target="#unitMeasureModal"><i class="bi bi-plus-lg"></i></a></span>
                </div>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <div class="mb-4 input-group">
                    <label class="input-group mb-1" for="groupId">{{ __('general.Group') }}</label>
                    <select class="form-select" name="group_id" id="groupId" aria-label="groupId" required>
                        <option value="" disabled {{ !$item->group_id ? 'selected' : '' }}>{{ __('general.Select') }}</option>
                        @foreach($groups as $group) <option value="{{ $group->id }}" {{ $item->group_id == $group->id ? 'selected' : '' }}>{{ $group->group_name }}</option>@endforeach
                    </select>
                    <span class="input-group-text" id="basic-addon1"><a data-bs-toggle="modal" data-bs-target="#groupModal"><i class="bi bi-plus-lg"></i></a></span>
                </div>
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <div class="mb-4 input-group">
                    <label class="input-group mb-1" for="locationId">{{ __('general.Location') }}</label>
                    <select class="form-select" name="location_id" id="locationId" aria-label="locationId" required>
                        <option value="" disabled {{ !$item->location_id ? 'selected' : '' }}>{{ __('general.Select') }}</option>
                        @foreach($itemlocations as $itemlocation) <option value="{{ $itemlocation->id }}" {{ $item->location_id == $itemlocation->id ? 'selected' : '' }}>{{ $itemlocation->itemlocation_name }}</option>@endforeach
                    </select>
                    <span class="input-group-text" id="basic-addon1"><a data-bs-toggle="modal" data-bs-target="#locationModal"><i class="bi bi-plus-lg"></i></a></span>
                </div>
            </div>

            <div class="col-sm-6 col-md-1 mb-4">
                <label class="input-group mb-1" for="itemWarranty">{{ __('general.Warranty') }}</label>
                <input type="checkbox" name="warranty" id="itemWarranty" class="form-check-input" aria-label="itemWarranty" {{ $item->warranty ? 'checked' : '' }}>
            </div>

            <div class="col-sm-6 col-md-1 mb-4">
                <label class="input-group mb-1" for="itemWarrantyLifeTime">{{ __('general.Lifetime') }}</label>
                <input type="checkbox" name="warranty_lifetime" id="itemWarrantyLifeTime" class="form-check-input" aria-label="itemWarrantyLifeTime" {{ $item->warranty_lifetime ? 'checked' : '' }}>
            </div>

            <div class="col-sm-6 col-md-2 mb-4">
                <label class="input-group mb-1" for="itemWarrantyExpires">{{ __('general.Expires') }}</label>
                <input type="date" name="warranty_expires" value="{{$item->warranty_expires}}" id="itemWarrantyExpires" class="form-control" aria-label="itemWarrantyExpires">
            </div>

            <div class="col-sm-12 mb-4">
                <label class="input-group mb-1" for="warrantyDetails">{{ __('general.Warranty') }} {{ __('general.Details') }} {{ __('general.255_char') }}</label>
                <textarea type="textarea" maxlength="255" name="warranty_details" id="warrantyDetails" class="form-control" aria-label="warrantyDetails" rows="10">{{$item->warranty_details}}</textarea>
            </div>

            <div class="col-sm-6 col-md-6 mb-4">
                <label class="input-group mb-1" for="itemoldTo">{{ __('general.Item_Sold_To') }}</label>
                <select class="form-select" name="item_sold_to" id="itemoldTo" aria-label="itemoldTo">
                    <option value="{{$item->item_sold_to}}" selected>{!! $item->itemCompany['name'] ?? ''!!}</option>
                    @foreach($companies as $company) <option value="{{ $company->id }}">{{ $company->name }}</option>@endforeach
                </select>
            </div>

            <div class="col-sm-6 col-md-3 mb-4">
                <label class="input-group mb-1" for="itemoldDate">{{ __('general.Item_Sold_Date') }}</label>
                <input type="date" name="item_sold_date" value="{{$item->item_sold_date}}" id="itemoldDate" class="form-control" aria-label="itemoldDate">
            </div>

            <div class="col-sm-6 col-md-3 mb-4">
                <label class="input-group mb-1" for="itemoldPrice">{{ __('general.Item_Sold_Price') }}</label>
                <input type="number" step="any" min="0" name="item_sold_price" value="{{$item->item_sold_price}}" id="itemoldPrice" class="form-control" aria-label="itemoldPrice">
            </div>

            <div class="col-sm-6 col-md-2 mb-4">
                <label class="input-group mb-1" for="itemLenght">{{ __('general.Item_Lenght') }}</label>
                <input type="number" step="any" min="0" name="item_lenght" value="{{$item->item_lenght}}" id="itemLenght" class="form-control" aria-label="itemLenght">
            </div>

            <div class="col-sm-6 col-md-2 mb-4">
                <label class="input-group mb-1" for="itemHeight">{{ __('general.Item_Height') }}</label>
                <input type="number" step="any" min="0" name="item_height" value="{{$item->item_height}}" id="itemHeight" class="form-control" aria-label="itemHeight">
            </div>

            <div class="col-sm-6 col-md-2 mb-4">
                <label class="input-group mb-1" for="itemWidth">{{ __('general.Item_Width') }}</label>
                <input type="number" step="any" min="0" name="item_width" value="{{$item->item_width}}" id="itemWidth" class="form-control" aria-label="itemWidth">
            </div>

            <div class="col-sm-6 col-md-2 mb-4">
                <label class="input-group mb-1" for="itemWeight">{{ __('general.Item_Weight') }}</label>
                <input type="number" step="any" min="0" name="item_weight" value="{{$item->item_weight}}" id="itemWeight" class="form-control" aria-label="itemWeight">
            </div>

            <div class="col-sm-6 col-md-2 mb-4">
                <label class="input-group mb-1" for="itemPerUnit">{{ __('general.Item_Per_Unit') }}</label>
                <input type="number" step="any" min="0" name="item_per_unit" value="{{$item->item_per_unit}}" id="itemPerUnit" class="form-control" aria-label="itemPerUnit">
            </div>

            <div class="col-sm-6 col-md-2 mb-4">
                <label class="input-group mb-1" for="itemReservation">{{ __('general.Item_Reservation') }}</label>
                <input type="number" step="any" min="0" name="item_reservation" value="{{$item->item_reservation}}" id="itemReservation" class="form-control" aria-label="itemReservation">
            </div>

            <div class="col-sm-6 col-md-2 mb-4">
                <label class="input-group mb-1" for="itemRequirement">{{ __('general.Item_Requirement') }}</label>
                <input type="number" step="any" min="0" name="item_requirement" value="{{$item->item_requirement}}" id="itemRequirement" class="form-control" aria-label="itemRequirement">
            </div>

            <div class="col-sm-6 col-md-2 mb-4">
                <label class="input-group mb-1" for="stockAlert">{{ __('general.Stock_Alert') }}</label>
                <input type="number" step="any" min="0" name="stock_alert" value="{{$item->stock_alert}}" id="stockAlert" class="form-control" aria-label="stockAlert">
            </div>

            <div class="col-sm-6 col-md-2 mb-4">
                <label class="input-group mb-1" for="statusItem">{{ __('general.Status') }}</label>
                <select class="form-select" name="status" id="statusItem" aria-label="statusItem" required>
                    @php $status1 = ['Active', 'Inactive']; @endphp
                    @foreach ($status1 as $status)
                        <option value="{{ $status }}" {{ $item->status === $status ? 'selected' : '' }}>{{ __($status) }}</option>
                    @endforeach            
                </select>
            </div>

            <div class="col-sm-12 mb-4">
                <label class="input-group mb-1" for="itemNote">{{ __('general.Notes') }} {{ __('general.255_char') }}</label>
                <textarea type="textarea" maxlength="255" name="item_note" id="itemNote" class="form-control" aria-label="itemNote" rows="10">{{$item->item_note}}</textarea>
            </div>

        </div>
    </div><!-- <hr> -->

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">{{ __('general.Cancel') }}</a> -->
            <a href="{{ route('item.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>

    </form>

    @include('item.item_producer_modal')
    @include('item.item_unit_modal')
    @include('item.item_unitmeasure_modal')
    @include('item.item_group_modal')
    @include('item.item_location_modal')

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('general.Forbiden_access') }}
    </div>
@endif
@stop