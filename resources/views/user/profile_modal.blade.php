<!-- Modal -->
<div class="modal fade" id="profileModal" tabindex="-1" aria-labelledby="profileModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="profileModalLabel">{{ __('general.Profile') }}</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form enctype="multipart/form-data" method="POST" action="{{ route('updateUserProfile') }}">
        @csrf
        @method('POST')
      <div class="row modal-body">
        <div class="col-sm-12 mb-4">
            <label class="input-group mb-1" for="nameUser">{{ __('general.Name') }}</label>
            <input type="text" name="name" value="{{ $users->name }}" id="nameUser" class="form-control" aria-label="nameUser" required>
        </div>

        <div class="col-sm-12 mb-4">
            <label class="input-group mb-1" for="userName">{{ __('general.Username') }} {{ __('general.Min_04') }} {{ __('general.Max_10') }}</label>
            <input type="text" name="username" value="{{ $users->username }}" id="userName" class="form-control" aria-label="userName" required>
        </div>

        <div class="col-sm-12 mb-4">
            <label class="input-group mb-1" for="emailUser">{{ __('general.Email') }}</label>
            <input type="text" name="email" value="{{ $users->email }}" id="emailUser" class="form-control" aria-label="emailUser" required>
        </div>

        <div class="col-sm-12 mb-4">
            <label class="input-group mb-1" for="passwordUser">{{ __('general.Password') }} {{ __('general.Min_04') }}</label>
            <input type="password" name="password" autocomplete="new-password" id="passwordUser" class="form-control" aria-label="passwordUser" placeholder="{{ __('general.Leave_Blank') }}">
        </div>

        <div class="col-sm-6 mb-4">
            <label class="input-group mb-1" for="roleId">{{ __('general.Role') }}</label>
            <input type="text" name="role_id" @if($users->role_id === '1') value="Admin" @else value="User" @endif id="roleId" class="form-control" aria-label="roleId" readonly>
        </div>

        <div class="col-sm-6 mb-4">
            <label class="input-group mb-1" for="userStatus">{{ __('general.Status') }}</label>
            <input type="text" name="status" value="{{ $users->status }}" id="userStatus" class="form-control" aria-label="userStatus" readonly>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-sm btn-success">{{ __('general.Save') }}</button>
        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">{{ __('general.Cancel') }}</button>
      </div>
      </form>
    </div>
  </div>
</div>
