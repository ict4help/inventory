@extends('layouts.app')

@section('content')

<?php use App\Models\User;?>

@if(User::isAdmin())

<title>{{ __('general.User') }}  {{ __('general.View') }}</title>

<div class="shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="text-left fs-4"><b>{{ __('general.User')}}</b>
        <i class="bi bi-arrow-right-circle"></i>
    <button class="btn btn-sm btn-dark text-white float-end"><a href="{{route('user.create')}}"><span class="badge"><i class="bi bi-plus-lg"></i></span><b>{{ __('general.Create') }} {{ __('general.User') }}</b></a></button></div><hr>

    <div class="p-3">
        <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($users) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr class="text-bg-secondary">
                    <th>{{ __('general.ID') }}</th>
                    <th>{{ __('general.Name') }}</th>
                    <th>{{ __('general.Username') }}</th>
                    <th>{{ __('general.Email') }}</th>
                    <th>{{ __('general.Role') }}</th>
                    <th>{{ __('general.Status') }}</th>
                    <th>{{ __('general.Created_By') }}</th>
                    <th>{{ __('general.Updated_By') }}</th>
                    <th>{{__('general.Options') }}</th>
                </tr>
            </thead>
            
            <tbody>
                @if (count($users) > 0)
                    @foreach ($users as $user)
                    
                        <tr data-entry-id="{{ $user->id }}">
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->username }}</td>
                            <td>{{ $user->email }}</td>
                            @if($user->role_id === '1')
                            <td>Admin</td>
                            @else
                            <td>User</td>
                            @endif
                            <td>{{ $user->status }}</td>
                            <td>{!! $user->createdUserName['name'] ?? ''!!}</td>
                            <td>{!! $user->updatedUserName['name'] ?? ''!!}</td>
                            <td>
                                <div class="input-group">
                                    <a href="{{ route('user.show',[$user->id]) }}" class="btn btn-sm btn-outline-info"><div class="{{ $iconview }}"></div></img></a>
                                    <a href="{{ route('user.edit',[$user->id]) }}" class="btn btn-sm btn-outline-success"><div class="{{ $iconedit }}"></div></img></a>
                                    <form method="POST" action="{{ route('user.destroy',[$user->id]) }}" style="display: inline;" onclick="return confirm('{{__('general.Delete_Confirm')}}');">
                                    @csrf
                                    @method ('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit"><div class="{{ $icondelete }}"></div></img></button>
                                    </form>
                                </div>
                            </td>
                        </tr>                                            
                    @endforeach
                @else
                @endif
            </tbody>
        </table>
    </div>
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