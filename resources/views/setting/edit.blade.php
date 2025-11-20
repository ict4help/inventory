@extends('layouts.app')

@section('content')

<?php use App\Models\Setting;?>

@if(Setting::isAdmin())

<title>{{ __('general.Setting') }}</title>

<div class="shadow p-2 text-start px-4"> 

    <div class="text-left fs-4"><b>{{ __('general.Setting') }} | {{ __('general.Edit') }}</b></div><hr>

    <div class="row text-center justify-content-center">
        <div class="col-12">
            <div class="card p-4 mb-4 border-left-success">
                <div class="h4 p-2 text-success text-center border-bottom border-danger">Artisan Commands</div>
                <div class="row">
                    <div class="col-sm-6 col-md-2 mb-2">
                        <form action="{{ route('cacheclear') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <label class="input-group mb-2" for="cacheClear">Cache & Lang Cache Clear:</label>
                            <button type="submit" class="btn btn-sm btn-success form-control">Action</button>
                        </form>
                    </div>
                    <div class="col-sm-6 col-md-2 mb-2">
                        <form action="{{ route('configclear') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <label class="input-group mb-2" for="configClear">Config Clear:</label>
                            <button type="submit" class="btn btn-sm btn-success form-control">Action</button>
                        </form>
                    </div>
                    <div class="col-sm-6 col-md-2 mb-2">
                        <form action="{{ route('viewclear') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <label class="input-group mb-2" for="configClear">Views Clear:</label>
                            <button type="submit" class="btn btn-sm btn-success form-control">Action</button>
                        </form>
                    </div>
                    <div class="col-sm-6 col-md-2 mb-2">
                        <form action="{{ route('composer-dump-autoload') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <label class="input-group mb-2" for="composerDumpAutoload">Dump-Autoload:</label>
                            <button type="submit" class="btn btn-sm btn-success form-control">Action</button>
                        </form>
                    </div>
                    <div class="col-sm-6 col-md-2 mb-2">
                        <form action="{{ route('routeclear') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <label class="input-group mb-2" for="routeClear">Route Clear:</label>
                            <button type="submit" class="btn btn-sm btn-success form-control">Action</button>
                        </form>
                    </div>
                    <div class="col-sm-6 col-md-2 mb-2">
                        <form action="{{ route('keygenerate') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="input-group">
                            <label class="input-group mb-2" for="keyGenerate">Key Generate:</label>
                            <button type="submit" class="btn btn-sm btn-success form-control rounded" style="height: 28px;">Action</button>
                            <span><i class="btn bi bi-exclamation-circle float-end" data-bs-toggle="popover" data-bs-placement="bottom" data-bs-content="{{ __('general.Keygenerate_Information') }}"></i></span>
                            </div>                              
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>    

    <div class="row text-center justify-content-center">
        <div class="col-sm-12 col-md-6 mb-4">
            <div class="card text-start p-2">
                <div class="row">
                    <div class="col-12 mb-4">
                        <label class="input-group mb-2" for="appName">{{ __('general.Application') }} - {{ __('general.Name') }}</label>
                        <input type="text" name="appname" value="{{ $setting->appname }}" id="appName" class="form-control" aria-label="appName">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-md-3 mb-4">
            <div class="card text-start p-2">
                <div class="row">
                    <div class="col-12 mb-4">
                        <label class="input-group mb-2" for="imgHeight">{{ __('general.Logo_Height_(px)') }}</label>
                        <input type="text" name="imgheight" value="{{ $setting->imgheight }}" id="imgHeight" class="form-control" aria-label="imgHeight">
                    </div>
                </div>
            </div>
        </div>        

        <div class="col-sm-6 col-md-3 mb-4">
            <div class="card text-start p-2">
                <div class="row">
                    <div class="col-12 mb-4">
                        <label class="input-group mb-2" for="imgWidth">{{ __('general.Logo_Width_(px)') }}</label>
                        <input type="text" name="imgwidth" value="{{ $setting->imgwidth }}" id="imgWidth" class="form-control" aria-label="imgWidth">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-md-3 mb-4">
            <div class="card text-start p-2">
                <div class="row">
                    <div class="col-12 mb-4">
                        <label class="input-group mb-2" for="showDoc">{{ __('general.Show_Documentation') }}</label>
                        <select class="form-select" name="showdoc" id="showDoc" aria-label="showDoc" required>
                            @php $showdoc1 = ['YES', 'NO']; @endphp
                            @foreach ($showdoc1 as $showdoc)
                                <option value="{{ $showdoc }}" {{ $setting->showdoc === $showdoc ? 'selected' : '' }}>{{ __($showdoc) }}</option>
                            @endforeach            
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-md-3 mb-4">
            <div class="card text-start p-2">
                <div class="row">
                    <div class="col-12 mb-4">
                        <label class="input-group mb-2" for="showDescr">{{ __('general.Show_Description') }}</label>
                        <select class="form-select" name="showdescr" id="showDescr" aria-label="showDescr" required>
                            @php $showdescr1 = ['YES', 'NO']; @endphp
                            @foreach ($showdescr1 as $showdescr)
                                <option value="{{ $showdescr }}" {{ $setting->showdescr === $showdescr ? 'selected' : '' }}>{{ __($showdescr) }}</option>
                            @endforeach            
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-md-3 mb-4">
            <div class="card text-start p-2">
                <div class="row">
                    <div class="col-12 mb-4">
                        <label class="input-group mb-2" for="sitePath">{{ __('general.Site_Path') }}</label>
                        <input type="text" name="sitepath" value="{{ $setting->sitepath }}" id="sitePath" class="form-control" aria-label="sitePath">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-md-3 mb-4">
            <div class="card text-start p-2">
                <div class="row">
                    <div class="col-12 mb-4">
                        <label class="input-group mb-1" for="cronEmail">{{ __('general.Cron_Email_Address') }}</label>
                        <input type="text" name="cron_email" value="{{ $setting->cron_email }}" minlength="4" maxlength="45" pattern="^\S+$" title="{{ __('general.One_Word') }}" id="cronEmail" class="form-control" aria-label="cronEmail" required>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row text-center justify-content-center">
        <div class="col-sm-6 col-md-6 mb-4">
            <!-- {{ __('general.Cron_Job') }} -->
            <div class="col-12 mb-4">
                <div class="card text-start p-2">
                    @include('setting.accordion')
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-md-6 mb-4">
            

            <!-- {{ __('general.Menu Show Stylesheet') }} -->
            <div class="col-12 mb-4">
                <form enctype="multipart/form-data" method="POST" action="{{ route('setting.update', $setting->id) }}">
                    @csrf
                    @method('PUT')
                    <div class="card text-start p-2" style="height: 470px;">
                    <div class="input-group">
                        <label class="input-group-text text-success" for="menuStylesheetShowStatus">{{ __('general.Menu_Show_Stylesheet_Status') }}</label>
                        <select class="form-select" name="menustylesheetshowstatus" id="menuStylesheetShowStatus" aria-label="statusItem" required>
                            @php $menustylesheetshowstatus1 = ['Enabled', 'Disabled']; @endphp
                            @foreach ($menustylesheetshowstatus1 as $menustylesheetshowstatus)
                                <option value="{{ $menustylesheetshowstatus }}" {{ $setting->menustylesheetshowstatus === $menustylesheetshowstatus ? 'selected' : '' }}>{{ __($menustylesheetshowstatus) }}</option>
                            @endforeach            
                        </select>
                        <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Update') }}">
                    </div>
                </form>
                <label class="input-group-text text-success" for="menuStylesheetShow">{{ __('general.Menu_Stylesheet_Code') }}</label>
                @if($setting->menustylesheetshowstatus == 'Enabled')
                <textarea type="textarea" name="menustylesheetshow" id="menuStylesheetShow" rows="17" class="form-control" aria-label="menuStylesheetShow" readonly>{{ $setting->menustylesheetshow }}</textarea>
                </div>
                @else
                <textarea type="textarea" name="menustylesheetshow" id="menuStylesheetShow" rows="17" class="form-control" aria-label="menuStylesheetShow">{{ $setting->menustylesheetshow }}</textarea>
                </div>
                @endif
            </div>
                            
        </div>
    </div>
    
</div>
@elseif(Setting::isUser())
    @include('setting.edit_for_user')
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