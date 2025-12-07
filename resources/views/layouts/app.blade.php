<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- <title>{{ config('app.name', 'Laravel') }}</title> -->
    <title>@yield('title', config('app.name'))</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    @php
        use App\Models\Setting;
        use App\Models\User;
        use Carbon\Carbon;
    @endphp

    @php
        // Check if the app is installed before touching the DB
        if (file_exists(storage_path('installed.lock'))) {
            if(Schema::hasTable('settings')){
                $setting = Setting::orderBy('id', 'desc')->first();
                $appname = $setting->appname ?? null;
                $timezone = $setting->timezone ?? null;
                $locale = app()->getLocale(); 
                $now = Carbon::now($timezone);
                $showdocstatus = $setting->showdoc ?? null;
                $showdescrstatus = $setting->showdescr ?? null;
                $checkMenuStatus = $setting->menustylesheetshowstatus ?? null;
            }
        }else{
            $appname = null;
            $timezone = null;
            $locale = null;
            $now = null;
            $showdocstatus = null;
            $showdocstatus = null;
            $showdescrstatus = null;
            $checkMenuStatus = null;
        }
    @endphp

    <!-- Scripts -->
    @include('partials.stylesheets')

    @if($checkMenuStatus === 'Enabled')
        @include('partials.stylesheets_show')
    @else
        @include('partials.stylesheets_notshow')
    @endif


    @auth
        @php
        $users = User::findOrFail(Auth::user()->id);
        @endphp
        @include('user.profile_modal')
    @else
    @endauth
</head>
<body>
    <div id="app">
        @include('layouts.nav')

        <div class="container-fluid">
            <div class="row">
                @auth
                <div class="col-auto px-0 collapse collapse-horizontal show border-end shadow mt-2">
                    @include('layouts.sidebarleft')
                </div>
                @else
                @endauth
                <main class="col px-4 ps-md-4 ms-2 mt-2" id="content">
                    @include('partials.messagess')
                    @yield('content')
                </main>

            </div>
        </div>
    </div>
    @include('partials.javascripts')
</body>
</html>
