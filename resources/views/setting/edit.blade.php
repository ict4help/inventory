@extends('layouts.app')

@section('content')

<?php use App\Models\Setting;?>

@if(Setting::isAdmin())

<title>{{ __('general.Setting') }}</title>

<div class="shadow p-2 text-start px-4"> 

    <div class="text-left fs-4"><b>{{ __('general.Setting') }} | {{ __('general.Edit') }}</b></div><hr>

    <div class="row text-center justify-content-center">
        <div class="col-12">
            @include('setting.commands')            
        </div>
    </div>    

    <div class="row text-center justify-content-center">
        <div class="col-md-12">
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="row">                  
                        @include('setting.top')
                    </div>
                </div>

                <div class="col-md-6 mb-4">
                    @include('setting.accordion')
                </div>
            </div>
        </div>
    </div>
    
</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('general.Forbiden_access') }}
    </div>
@endif
@stop

@section('javascripts')
<!-- Check the License -->
    <script>
        const currentLocale = "{{ app()->getLocale() }}"; // Blade passes Laravel's current locale

        document.getElementById('check-license-btn').addEventListener('click', function () {
            fetch("{{ route('license.check') }}")
            // console.log(window.location.pathname)
                .then(res => res.json().then(data => ({ status: res.status, body: data })))
                .then(({ status, body }) => {
                    const el = document.getElementById('license-result');

                    // Format date if available
                    const formatDate = (dateStr) => {
                        try {
                            const date = new Date(dateStr);
                            return new Intl.DateTimeFormat(currentLocale, {
                                year: 'numeric',
                                month: 'long',
                                day: 'numeric'
                            }).format(date);
                        } catch (e) {
                            return dateStr;
                        }
                    };

                    if (status === 200 && body.status === 'Active') {
                        let message = `<span class="text-success">${body.message ?? '✅ {!! __('messages.license_active') !!}'}</span>`;

                        if (body.expired) {
                            message = `<span class="text-danger">{!! __('messages.license_expired') !!} ${formatDate(body.end_date)}</span>`;
                        } else if (body.expiring_soon) {
                            message += `<br><span class="text-warning">{!! __('messages.license_expire_soon') !!}: ${formatDate(body.end_date)}</span>`;
                        } else if (body.end_date) {
                            message += `<br>{!! __('messages.license_valid_until') !!}: ${formatDate(body.end_date)}`;
                        }

                        el.innerHTML = message;
                    } else if (status === 404 && body.status === 'Inactive') {
                        el.innerHTML = `<span class="text-danger">${body.message ?? '{!! __('messages.license_invalid') !!}'}</span>`;
                    } else {
                        el.innerHTML = `<span class="text-danger">${body.message ?? '{!! __('messages.license_server_error') !!}'}</span>`;
                    }
                })
                .catch(() => {
                    document.getElementById('license-result').innerHTML =
                        `<span class="text-danger">{!! __('messages.license_error') !!}</span>`;
                });
        });
    </script>
@endsection