@extends('layouts.app')

@section('content')

<?php use App\Models\User;?>

@if(User::isUser() OR User::isAdmin())

<title>{{ __('general.User') }}</title>

<div class="shadow p-2 mt-4 text-start"> 

<div class="text-left fs-4"><b>{{ __('general.User') }} | {{ __('general.Show') }}</b></div><hr>
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-7 mb-4">
                <label class="input-group mb-1" for="nameUser">{{ __('general.Name') }}</label>
                <input type="text" name="name" value="{{ $users->name }}" id="nameUser" class="form-control" aria-label="nameUser" disabled>
            </div>

            <div class="col-sm-3 mb-4">
                <label class="input-group mb-1" for="userName">{{ __('general.Username') }} {{ __('general.Min_04') }} {{ __('general.Max_10') }}</label>
                <input type="text" name="username" value="{{ $users->username }}" id="userName" class="form-control" aria-label="userName" disabled>
            </div>

            <div class="col-sm-2 mb-4">
                <label class="input-group mb-1" for="roleId">{{ __('general.Role') }}</label>
                <select class="form-select" name="role_id" id="roleId" aria-label="roleId" disabled>
                    @if($users->role_id == '1')
                    <option value="{{ $users->role_id }}" selected>Admin</option>
                    @elseif($users->role_id == '2')
                    <option value="{{ $users->role_id }}" selected>User</option>
                    @endif
                    <option value="2">{{ __('User') }}</option>
                    <option value="1">{{ __('Admin') }}</option>                    
                </select>
            </div>

            <div class="col-sm-3 mb-4">
                <label class="input-group mb-1" for="emailUser">{{ __('general.Email') }}</label>
                <input type="text" name="email" value="{{ $users->email }}" id="emailUser" class="form-control" aria-label="emailUser" disabled>
            </div>

            <div class="col-sm-3 mb-4">
                <label class="input-group mb-1" for="passwordUser">{{ __('general.Password') }} {{ __('general.Min_04') }} {{ __('general.Min_08') }}</label>
                <input type="password" name="password" id="passwordUser" class="form-control" aria-label="passwordUser"disabled>
            </div>

            <div class="col-sm-2 mb-4">
                <label class="input-group mb-1" for="unitStatus">{{ __('general.Status') }}</label>
                <select class="form-select" name="status" id="unitStatus" aria-label="unitStatus" disabled>
                    <option value="{{ $users->status }}" selected>{{ $users->status }}</option>
                    <option value="Active">{{ __('Active') }}</option>
                    <option value="Inactive">{{ __('Inactive') }}</option>
                </select>
            </div>

        </div>
    </div>
            <a href="{{ route('user.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>

    </form>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('general.Forbiden_access') }}
    </div>
@endif
@stop