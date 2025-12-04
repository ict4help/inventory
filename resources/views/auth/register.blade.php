@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4 col-lg-3">
            <div class="card shadow">
                <div class="card-header">{{ __('general.Register') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        <x-login-logo/><br>
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="name" class="form-label">{{ __('general.Name') }}</label>
                                <input type="text" minlength="4" maxlength="45" name="name" value="{{ old('name') }}" id="nameUser" class="form-control" aria-label="nameUser" pattern="^[a-zA-Z\s]+$" oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')" title="{{ __('general.Only_Letters') }}" placeholder="{{ __('general.Only_Letters') }}" required autocomplete="name" autofocus>

                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="username" class="form-label">{{ __('general.Username') }}</label>
                                <input type="text" minlength="4" maxlength="10" name="username" value="{{ old('username') }}" id="userName" class="form-control" aria-label="userName" pattern="^[a-z]+$" oninput="this.value = this.value.toLowerCase().replace(/[^a-z]/g, '')" title="{{ __('general.One_Word') }}" placeholder="{{ __('general.One_Word') }}" required autocomplete="username" autofocus>

                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="email" class="form-label">{{ __('general.Email_Address') }}</label>
                                <input type="text" minlength="6" maxlength="45" name="email" value="{{ old('email') }}" id="emailUser" class="form-control" aria-label="emailUser" oninput="this.value = this.value.toLowerCase().replace(/\s/g, '')" title="{{ __('general.One_Word') }}" placeholder="{{ __('general.One_Word') }}" required autocomplete="email">

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="password" class="form-label">{{ __('general.Password') }}</label>
                                <input type="password" minlength="6" maxlength="20" name="password" pattern="^\S+$" title="{{ __('general.One_Word') }}" id="userPassword" class="form-control" aria-label="userPassword" placeholder="{{ __('general.One_Word') }}" required autocomplete="new-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="password-confirm" class="form-label">{{ __('general.Confirm_Password') }}</label>
                                <input type="password" minlength="6" maxlength="20" name="password_confirmation" pattern="^\S+$" title="{{ __('general.One_Word') }}" id="confirmPassword" class="form-control" aria-label="confirmPassword" placeholder="{{ __('general.One_Word') }}" required autocomplete="new-password">
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-sm btn-success">
                                    {{ __('general.Register') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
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
    if (e.key === ' ' && ['userName', 'emailUser', 'userPassword', 'confirmPassword'].includes(e.target.id)) {
      e.preventDefault();
    }
  });
</script>
@endsection
