@extends('layouts.app')

@section('content')

@section('title', __('general.ItemLocation'))

<?php use App\Models\ItemLocation;?>

@if(ItemLocation::isAdmin())

<div class="shadow p-2 text-start px-4"> 

    <div class="text-left fs-4"><b>{{ __('general.Location') }} | {{ __('general.Edit') }}</b></div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('itemlocation.update', $itemlocation->id) }}">
    @csrf
    @method('PUT')
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-itemlocation"> -->

            <div class="col-sm-6 mb-4">
                <label class="input-itemlocation mb-1" for="itemLocationName">{{ __('general.Name') }}</label>
                <input type="text" name="itemlocation_name" value="{{ $itemlocation->itemlocation_name }}" id="itemLocationName" class="form-control" aria-label="itemLocationName">
            </div>

            <div class="col-sm-6 mb-4">
                <label class="input-itemlocation mb-1" for="statusItemLocation">{{ __('general.Status') }}</label>
                <select class="form-select" name="status" id="statusItemLocation" aria-label="statusItemLocation" required>
                    @php
                        $status1 = ['Active', 'Inactive'];
                    @endphp
                    @foreach ($status1 as $status)
                        <option value="{{ $status }}" {{ $itemlocation->status === $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach            
                </select>
            </div>

        </div>
    </div>

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">{{ __('general.Cancel') }}</a> -->
            <a href="{{ route('itemlocation.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>

    </form>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('general.Forbiden_access') }}
    </div>
@endif
@stop