@extends('layouts.app')

@section('content')

@section('title', __('general.Unit'))

<?php use App\Models\Unit;?>

@if(Unit::isAdmin())

<div class="shadow p-2 text-start px-4">

    <div class="text-left fs-4"><b>{{ __('general.Unit') }} | {{ __('general.Edit') }}</b></div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('unit.update', $units->id) }}">
    @csrf
    @method('PUT')
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-1" for="unitName">{{ __('general.Name') }}</label>
                <input type="text" name="unitname" value="{{ $units->unitname }}" id="unitName" class="form-control" aria-label="unitName" placeholder="">
            </div>

            <div class="col-sm-6 mb-4">
                <label class="input-group mb-1" for="unitStatus">{{ __('general.Status') }}</label>
                <select class="form-select" name="status" id="unitStatus" aria-label="unitStatus" required>
                    @php
                        $status1 = ['Active', 'Inactive'];
                    @endphp
                    @foreach ($status1 as $status)
                        <option value="{{ $status }}" {{ $units->status === $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach            
                </select>
            </div>

        </div>
    </div><!-- <hr> -->

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">{{ __('general.Cancel') }}</a> -->
            <a href="{{ route('unit.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>

    </form>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('general.Forbiden_access') }}
    </div>
@endif
@stop