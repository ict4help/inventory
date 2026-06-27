@extends('layouts.app')

@section('content')

@section('title', __('general.Group'))

<?php use App\Models\Group;?>

@if(Group::isUser() OR Group::isAdmin())

<div class="shadow p-2 text-start px-4"> 

<div class="text-left fs-4"><b>{{ __('general.Group') }} | {{ __('general.Show') }}</b></div><hr>
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-6 mb-2">
                <label class="input-group mb-1" for="groupName">{{ __('general.Name') }}</label>
                <input type="text" name="group_name" value="{{ $groups->group_name }}" id="groupName" class="form-control" aria-label="groupName" disabled>
            </div>

            <div class="col-sm-6 mb-2">
                <label class="input-group mb-1" for="statusGroup">{{ __('general.Status') }}</label>
                <select class="form-select" name="status" id="statusGroup" aria-label="statusGroup" disabled>
                    @php
                        $status1 = ['Active', 'Inactive'];
                    @endphp
                    @foreach ($status1 as $status)
                        <option value="{{ $status }}" {{ $groups->status === $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach            
                </select>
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