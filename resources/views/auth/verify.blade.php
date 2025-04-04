@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('general.Verify_Your_Email_Address') }}</div>

                <div class="card-body">
                    @if (session('resent'))
                        <div class="alert alert-success" role="alert">
                            {{ __('general.Verification_link_sent') }}
                        </div>
                    @endif

                    {{ __('general.Check_Verification_Link') }}
                    {{ __('general.Did_Not_Receive_Email') }},
                    <form class="d-inline" method="POST" action="{{ route('verification.resend') }}">
                        @csrf
                        <button type="submit" class="btn btn-link p-0 m-0 align-baseline">{{ __('general.Click_Here_To_Request_Another') }}</button>.
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
