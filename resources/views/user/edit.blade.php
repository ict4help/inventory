@extends('layouts.app')

@section('content')

<?php use App\Models\User;?>

@if(User::isAdmin())

<title>{{ __('general.User') }}</title>

<div class="shadow p-2 mt-4 text-start px-4"> 

    <div class="text-left fs-4"><b>{{ __('general.User') }} | {{ __('general.Edit') }}</b></div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('user.update', $users->id) }}">
    @csrf
    @method('PUT')
        
    <div class="text-start">
        <div class="row">
            <!-- <div class="mb-1 form-group"> -->

            <div class="col-sm-7 mb-4">
                <label class="input-group mb-1" for="nameUser">{{ __('general.Name') }}</label>
                <input type="text" minlength="4" maxlength="45" name="name" value="{{ $users->name }}" id="nameUser" class="form-control" aria-label="nameUser" pattern="^[a-zA-Z\s]+$" oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')" title="{{ __('general.Only_Letters') }}" placeholder="{{ __('general.Only_Letters') }}" required>
            </div>

            <div class="col-sm-3 mb-4">
                <label class="input-group mb-1" for="userName">{{ __('general.Username') }}</label>
                <input type="text" minlength="4" maxlength="10" name="username" value="{{ $users->username }}" id="userName" class="form-control" aria-label="userName" pattern="^[a-z]+$" oninput="this.value = this.value.toLowerCase().replace(/[^a-z]/g, '')" title="{{ __('general.One_Word') }}" placeholder="{{ __('general.One_Word') }}" required>
            </div>

            <div class="col-sm-2 mb-4">
                <label class="input-group mb-1" for="roleId">{{ __('general.Role') }}</label>
                <select class="form-select" name="role_id" id="roleId" aria-label="roleId" required>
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
                <input type="text" minlength="6" maxlength="45" name="email" value="{{ $users->email }}" id="emailUser" class="form-control" aria-label="emailUser" oninput="this.value = this.value.toLowerCase().replace(/\s/g, '')" title="{{ __('general.One_Word') }}" placeholder="{{ __('general.One_Word') }}" required>
            </div>

            <div class="col-sm-3 mb-4">
                <label class="input-group mb-1" for="userPassword">{{ __('general.Password') }}</label>
                <input type="password" minlength="6" maxlength="20" name="password" autocomplete="new-password" id="userPassword" class="form-control" aria-label="userPassword" pattern="^\S+$" title="{{ __('general.One_Word') }}" placeholder="{{ __('general.Leave_Blank') }}">
            </div>

            <div class="col-sm-2 mb-4">
                <label class="input-group mb-1" for="userStatus">{{ __('general.Status') }}</label>
                <select class="form-select" name="status" id="userStatus" aria-label="userStatus" required>
                    <option value="{{ $users->status }}" selected>{{ $users->status }}</option>
                    <option value="Active">{{ __('Active') }}</option>
                    <option value="Inactive">{{ __('Inactive') }}</option>
                </select>
            </div>

        </div>
    </div><!-- <hr> -->

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">{{ __('general.Cancel') }}</a> -->
            <a href="{{ route('user.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>

    </form>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('general.Forbiden_access') }}
    </div>
@endif
@endsection

@section('javascripts')
<!-- The pattern="^\S+$" will not stop the user from typing a space, but will block form submission if a space exists. Only JS (like your script) actively blocks typing space -->
<!-- Prevent typing space under input field -->
<!-- This is for one element -->
<!-- <script>
  document.getElementById('passwordUser').addEventListener('keypress', function (e) {
    if (e.key === ' ') {
      e.preventDefault();
    }
  });
</script> -->
<script>
  document.body.addEventListener('keydown', function(e) {
    if (e.key === ' ' && ['userName', 'emailUser', 'userPassword'].includes(e.target.id)) {
      e.preventDefault();
    }
  });
</script>
@endsection