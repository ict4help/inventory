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

    <form enctype="multipart/form-data" method="POST" action="{{ route('setting.update', $settings->id) }}">
    @csrf
    @method('PUT')

    <div class="row p-3">
        <div class="col-sm-12 col-md-6 mb-4">
            <div class="card text-start p-2">
                <div class="row">
                    <div class="col-12 mb-4">
                        <label class="input-group mb-2" for="appName">{{ __('general.Application') }} - {{ __('general.Name') }}</label>
                        <input type="text" name="appname" value="{{ $settings->appname }}" id="appName" class="form-control" aria-label="appName">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-12 col-md-6 mb-4">
            <div class="card text-start p-2">
                <div class="row">
                    <div class="col-6 mb-4">
                        <label class="input-group mb-2" for="licenseCode">{{ __('general.License') }} - {{ __('general.Code') }}</label>
                        <input type="text" name="license" value="{{ $settings->license }}" id="licenseCode" class="form-control" aria-label="licenseCode">
                    </div>
                    <div class="col-6 mb-4">
                        <label class="input-group mb-2" for="licenSeserverPath">{{ __('general.Server') }} - {{ __('general.License') }}</label>
                        <input type="text" name="licenseserverpath" value="{{ $settings->licenseserverpath }}" id="licenSeserverPath" class="form-control" aria-label="licenSeserverPath">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-md-3 mb-4">
            <div class="card text-start p-2">
                <div class="row">
                    <div class="col-12 mb-4">
                        <label class="input-group mb-2" for="imgHeight">{{ __('general.Logo_Height_(px)') }}</label>
                        <input type="text" name="imgheight" value="{{ $settings->imgheight }}" id="imgHeight" class="form-control" aria-label="imgHeight">
                    </div>
                </div>
            </div>
        </div>        

        <div class="col-sm-6 col-md-3 mb-4">
            <div class="card text-start p-2">
                <div class="row">
                    <div class="col-12 mb-4">
                        <label class="input-group mb-2" for="imgWidth">{{ __('general.Logo_Width_(px)') }}</label>
                        <input type="text" name="imgwidth" value="{{ $settings->imgwidth }}" id="imgWidth" class="form-control" aria-label="imgWidth">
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
                                <option value="{{ $showdoc }}" {{ $settings->showdoc === $showdoc ? 'selected' : '' }}>{{ __($showdoc) }}</option>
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
                                <option value="{{ $showdescr }}" {{ $settings->showdescr === $showdescr ? 'selected' : '' }}>{{ __($showdescr) }}</option>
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
                        <input type="text" name="sitepath" value="{{ $settings->sitepath }}" id="sitePath" class="form-control" aria-label="sitePath">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-md-3 mb-4">
            <div class="card text-start p-2">
                <div class="row">
                    <div class="col-12 mb-4">
                        <label class="input-group mb-1" for="cronEmail">{{ __('general.Cron_Email_Address') }}</label>
                        <input type="text" name="cron_email" value="{{ $settings->cron_email }}" minlength="4" maxlength="45" pattern="^\S+$" title="{{ __('general.One_Word') }}" id="cronEmail" class="form-control" aria-label="cronEmail" required>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-md-6 mb-4">
            <div class="card text-start p-2">
                <div class="row">
                    <div class="col-12 mb-4">
                        <label class="input-group mb-2" for="showDonation">{{ __('general.Show_Donation') }}</label>
                        <select class="form-select" name="showdonation" id="showDonation" aria-label="showDonation" required>
                            @php $showdonation1 = ['YES', 'NO']; @endphp
                            @foreach ($showdonation1 as $showdonation)
                                <option value="{{ $showdonation }}" {{ $settings->showdonation === $showdonation ? 'selected' : '' }}>{{ __($showdonation) }}</option>
                            @endforeach            
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- {{ __('general.Google_Analytic') }} -->
        <div class="col-sm-12 col-md-6 mb-4">
            <div class="card text-start p-2">
            <div class="input-group">
            <label class="input-group-text text-success" for="googleAnalyticStatus">{{ __('general.Google_Analytic_Status') }}</label>
            <select class="form-select" name="googleanalyticstatus" id="googleAnalyticStatus" aria-label="googleAnalyticStatus" required>
                @php $googleanalyticstatus1 = ['Enabled', 'Disabled']; @endphp
                @foreach ($googleanalyticstatus1 as $googleanalyticstatus)
                    <option value="{{ $googleanalyticstatus }}" {{ $settings->googleanalyticstatus === $googleanalyticstatus ? 'selected' : '' }}>{{ __($googleanalyticstatus) }}</option>
                @endforeach            
            </select>
            </div>
            <label class="input-group-text text-success" for="googleAnalytic">{{ __('general.Google_Analytic_Code') }}</label>
            @if($settings->googleanalyticstatus == 'Enabled')
            <textarea type="textarea" name="googleanalytic" id="googleAnalytic" rows="10" class="form-control" placeholder="{{ __('<!-- Google tag (gtag.js) --><script async src=https://www.googletagmanager.com/gtag/js?id=your_ID_here></script>...') }}" aria-label="googleAnalytic">{{ $settings->googleanalytic }}</textarea>
            </div>
            @else
            <textarea type="textarea" name="googleanalytic" id="googleAnalytic" rows="10" class="form-control" placeholder="{{ __('<!-- Google tag (gtag.js) --><script async src=https://www.googletagmanager.com/gtag/js?id=your_ID_here></script>...') }}" aria-label="googleAnalytic">{{ $settings->googleanalytic }}</textarea>
            </div>
            @endif
        </div>

        <!-- {{ __('general.Menu Show Stylesheet') }} -->
        <div class="col-sm-12 col-md-6 mb-4">
            <div class="card text-start p-2">
            <div class="input-group">
            <label class="input-group-text text-success" for="menuStylesheetShowStatus">{{ __('general.Menu_Show_Stylesheet_Status') }}</label>
            <select class="form-select" name="menustylesheetshowstatus" id="menuStylesheetShowStatus" aria-label="statusItem" required>
                @php $menustylesheetshowstatus1 = ['Enabled', 'Disabled']; @endphp
                @foreach ($menustylesheetshowstatus1 as $menustylesheetshowstatus)
                    <option value="{{ $menustylesheetshowstatus }}" {{ $settings->menustylesheetshowstatus === $menustylesheetshowstatus ? 'selected' : '' }}>{{ __($menustylesheetshowstatus) }}</option>
                @endforeach            
            </select>
            </div>
            <label class="input-group-text text-success" for="menuStylesheetShow">{{ __('general.Menu_Stylesheet_Code') }}</label>
            @if($settings->menustylesheetshowstatus == 'Enabled')
            <textarea type="textarea" name="menustylesheetshow" id="menuStylesheetShow" rows="10" class="form-control" aria-label="menuStylesheetShow" readonly>{{ $settings->menustylesheetshow }}</textarea>
            </div>
            @else
            <textarea type="textarea" name="menustylesheetshow" id="menuStylesheetShow" rows="10" class="form-control" aria-label="menuStylesheetShow">{{ $settings->menustylesheetshow }}</textarea>
            </div>
            @endif
        </div>
    </div>

    <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Update') }}">
    <a href="{{ route('setting.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>
    </form>
    
</div>
@elseif(Setting::isUser())
    @include('setting.edit_for_user')
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('general.Forbiden_access') }}
    </div>
@endif
@stop