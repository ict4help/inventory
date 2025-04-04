@extends('layouts.app')

@section('content')

<?php use App\Models\Group;?>

@if(Group::isUser() OR Group::isAdmin())

<title>{{ __('general.Group') }}</title>

<div class="container shadow p-2 text-start"> 

<div class="text-left fs-4"><b>{{ __('general.Group') }} | {{ __('general.Show') }}</b></div><hr>
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-12 mb-2">
                <label class="input-group mb-1" for="groupName">{{ __('general.Name') }}</label>
                <input type="text" name="group_name" value="{{ $groups->group_name }}" id="groupName" class="form-control" aria-label="groupName" disabled>
            </div>

        </div>
    </div>
            <a href="{{ route('group.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('general.Forbiden_access') }}
    </div>
@endif
@stop