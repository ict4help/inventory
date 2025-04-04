@extends('layouts.app')

@section('content')

<?php use App\Models\ItemLocation;?>

@if(ItemLocation::isUser() OR ItemLocation::isAdmin())

<title>{{ __('general.Location') }}</title>

<div class="container shadow p-2 text-start"> 

<div class="text-left fs-4"><b>{{ __('general.Location') }} | {{ __('general.Create') }}</b></div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('itemlocation.store') }}">
        @csrf
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-itemlocation"> -->

            <div class="col-sm-6 mb-2">
                <label class="input-itemlocation mb-1" for="itemLocationName">{{ __('general.Name') }}</label>
                <input type="text" name="itemlocation_name" id="itemLocationName" class="form-control" aria-label="itemLocationName">
            </div>

            <div class="col-sm-6 mb-2">
                <label class="input-itemlocation mb-1" for="statusItemLocation">{{ __('general.Status') }}</label>
                <select class="form-select" name="status" id="statusItemLocation" aria-label="statusItemLocation" required="true">
                    <option value="Active">{{ __('general.Active') }}</option>
                    <option value="Inactive">{{ __('general.Inactive') }}</option>
                </select>
            </div>

        </div>
    </div>

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">{{ __('general.Cancel') }}</a> -->
            <a href="{{ route('itemlocation.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>


</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('general.Forbiden_access') }}
    </div>
@endif
@stop