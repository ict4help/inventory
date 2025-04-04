@extends('layouts.app')

@section('content')

<?php use App\Models\Group;?>

@if(Group::isUser() OR Group::isAdmin())

<title>{{ __('general.Group') }}</title>

<div class="container shadow p-2 text-start"> 

<div class="text-left fs-4"><b>{{ __('general.Group') }} | {{ __('general.Edit') }}</b></div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('group.update', $groups->id) }}">
    @csrf
    @method('PUT')
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-6 mb-2">
                <label class="input-group mb-1" for="groupName">{{ __('general.Name') }}</label>
                <input type="text" name="group_name" value="{{ $groups->group_name }}" id="groupName" class="form-control" aria-label="groupName">
            </div>

            <div class="col-sm-6 mb-2">
                <label class="input-group mb-1" for="statusGroup">{{ __('general.Status') }}</label>
                <select class="form-select" name="status" id="statusGroup" aria-label="statusGroup" required="true">
                    <option value="{{ $groups->status }}" selected>{{ $groups->status }}</option>
                    <option value="Active">{{ __('Active') }}</option>
                    <option value="Inactive">{{ __('Inactive') }}</option>
                </select>
            </div>

        </div>
    </div>

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">{{ __('general.Cancel') }}</a> -->
            <a href="{{ route('group.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>

    </form>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('general.Forbiden_access') }}
    </div>
@endif
@stop