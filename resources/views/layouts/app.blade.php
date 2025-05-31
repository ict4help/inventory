<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Google Analytic Scripts -->
    <?php
        use App\Models\Setting;
        use App\Models\User;
    ?>

    <?php    
        if(Schema::hasTable('settings')){
            $appname = Setting::orderBy('id', 'asc')->value('appname');
            $showdocstatus = Setting::orderBy('id', 'asc')->value('showdoc');
            $showdescrstatus = Setting::orderBy('id', 'asc')->value('showdescr');
        }
    ?>
    
    <?php
        if(Schema::hasTable('settings')){                    
            $checkGoogleStatus = Setting::orderBy('id', 'desc')->value('googleanalyticstatus');
            $googleAnalytic = Setting::orderBy('id', 'desc')->value('googleanalytic');

            if ($checkGoogleStatus == 'Enabled') {
                echo($googleAnalytic);
            }else{}
        }else{}
    ?>

    <!-- Scripts -->
    @include('partials.stylesheets')

    <?php
        if(Schema::hasTable('settings')){                    
            $checkMenuStatus = Setting::orderBy('id', 'desc')->value('menustylesheetshowstatus');
            $menuStylesheetShow = Setting::orderBy('id', 'desc')->value('menustylesheetshow');
            $menuStylesheetNotShow = Setting::orderBy('id', 'desc')->value('menustylesheetnotshow');
            //dd($menuStylesheetShow);

            if ($checkMenuStatus == 'Enabled') {
                echo($menuStylesheetShow);
            }else{
                echo($menuStylesheetNotShow);
            }
        }else{}
    ?>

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
                <div class="col-auto px-0 mt-2 p-3">
                    @include('layouts.sidebarleft')
                </div>
                @else
                @endauth
                <main class="content col px-0 mt-2 ps-md-4 pt-2 p-2 shadow-sm">
                    @include('partials.messagess')
                    @yield('content')
                </main>

            </div>
        </div>
    </div>
    @include('partials.javascripts')
</body>
</html>
