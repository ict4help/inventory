@extends('layouts.app')

@section('content')

@section('title', __('general.UnitMeasure'))

<?php use App\Models\UnitMeasure;?>

@if(UnitMeasure::isAdmin())

<div class="shadow p-2 text-start px-4">

    <div class="text-left fs-4"><b>{{ __('general.UnitMeasure') }} | {{ __('general.Edit') }}</b></div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('unitmeasure.update', $unitmeasures->id) }}">
    @csrf
    @method('PUT')
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-1" for="unitmeasureName">{{ __('general.Name') }}</label>
                <input type="text" name="unitmeasurename" value="{{ $unitmeasures->unitmeasurename }}" id="unitmeasureName" class="form-control" aria-label="unitmeasureName" placeholder="">
            </div>

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-1" for="unitmeasureStatus">{{ __('general.Status') }}</label>
                <select class="form-select" name="status" id="unitmeasureStatus" aria-label="unitmeasureStatus" required>
                    @php
                        $status1 = ['Active', 'Inactive'];
                    @endphp
                    @foreach ($status1 as $status)
                        <option value="{{ $status }}" {{ $unitmeasures->status === $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach            
                </select>
            </div>

        </div>
    </div><!-- <hr> -->

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">{{ __('general.Cancel') }}</a> -->
            <a href="{{ route('unitmeasure.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>

    </form>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('general.Forbiden_access') }}
    </div>
@endif
@stop