<nav class="navbar navbar-expand-md navbar-light sticky-top bg-white shadow">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">
            {{ config('app.name', 'Laravel') }}
        </a>
        @include('components.language-switch')
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <!-- Left Side Of Navbar -->
            <ul class="navbar-nav me-auto">
                
            </ul>

            <!-- Right Side Of Navbar -->
            <ul class="navbar-nav ms-auto">
                <!-- Authentication Links -->
                @guest
                    @if (Route::has('login'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">{{ __('general.Login') }}</a>
                        </li>
                    @endif

                    @if (Route::has('register'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">{{ __('general.Register') }}</a>
                        </li>
                    @endif
                @else
                    <li class="nav-item dropdown">
                        <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                            {{ __('general.Menu') }}
                        </a>

                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <ul class="lh-lg p-2">
                                <li class="text-center text-white bg-dark">{{ Auth::user()->username }}</li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <!-- Button trigger modal -->
                                    <button type="button" class="col-12 btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#profileModal">
                                      {{ __('general.Profile') }}
                                    </button>
                                </li>
                                <li>                                           
                                    <a class="col-12 btn btn-sm btn-outline-success" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('general.Logout') }}
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                    </form>
                                </li>                                        
                                <li><hr class="dropdown-divider"></li>
                                <hr style="height: 25px; background-color: black; border: none; color: black; opacity: 1;">
                            </ul>
                            <ul class="lh-lg p-2">
                                <li><i class="bi bi-cassette"></i><a href="{{route('item.index')}}" class="ms-2">{{ __('general.Items') }}</a></li>
                                <li><i class="bi bi-geo-alt"></i><a href="{{route('itemlocation.index')}}" class="ms-2">{{ __('general.Locations') }}</a></li>
                                <li><i class="bi bi-collection"></i><a href="{{route('group.index')}}" class="ms-2">{{ __('general.Groups') }}</a></li>
                                <li><i class="bi bi-aspect-ratio"></i><a href="{{route('unit.index')}}" class="ms-2">{{ __('general.Units') }}</a></li>
                                <li><i class="bi bi-aspect-ratio"></i><a href="{{route('unitmeasure.index')}}" class="ms-2">{{ __('general.UnitsMeasure') }}</a></li>
                                <li><i class="bi bi-building-check"></i><a href="{{route('company.index')}}" class="ms-2">{{ __('general.Companies') }}</a></li>
                                <li><i class="bi bi-tag"></i><a href="{{route('label.index')}}" class="ms-2">{{ __('general.Labels') }}</a></li>
                                <li><i class="bi bi-tag"></i><a href="{{route('printlabel.index')}}" class="ms-2">{{ __('general.PrintLabels') }}</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><i class="bi bi-gear"></i><a href="{{route('setting.index')}}" class="ms-2">{{ __('general.Settings') }}</a></li>
                                <li><i class="bi bi-person-bounding-box"></i><a href="{{route('useraction.index')}}" class="ms-2">{{ __('general.UserAction') }}</a></li>
                                <li><i class="bi bi-envelope"></i><a href="{{route('emaillog.index')}}" class="ms-2">{{ __('general.Email_Logs') }}</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><i class="bi bi-people"></i><a href="{{route('user.index')}}" class="ms-2">{{ __('general.Users') }}</a></li>
                                <li><hr class="dropdown-divider"></li>

                                @if(Schema::hasTable('settings') AND $showdocstatus == 'YES' AND $showdescrstatus == 'YES')
                                <a href="{{url('documentation')}}">{{ __('general.Documentation') }}</a>        
                                <p><a href="{{url('description')}}">{{ __('general.Description') }}</a></p>
                                <hr><div class="text-center"><a href="{{route('home')}}">Copyright &copy; {{ date('Y') }} <p>{{$appname}}</p></a></div>
                                @elseif(Schema::hasTable('settings') AND $showdocstatus == 'YES' AND $showdescrstatus == 'NO')
                                    <a href="{{url('documentation')}}">{{ __('general.Documentation') }}</a>
                                    <hr><div class="text-center"><a href="{{route('home')}}">Copyright &copy; {{ date('Y') }} <p>{{$appname}}</p></a></div>
                                @elseif(Schema::hasTable('settings') AND $showdocstatus == 'NO' AND $showdescrstatus == 'YES')
                                    <a href="{{url('description')}}">{{ __('general.Description') }}</a>
                                    <hr><div class="text-center"><a href="{{route('home')}}">Copyright &copy; {{ date('Y') }} <p>{{$appname}}</p></a></div>
                                @else 
                                    <hr><div class="text-center"><a href="{{route('home')}}">Copyright &copy; {{ date('Y') }} <p>{{$appname}}</p></a></div>
                                @endif
                                <hr><div class="text-center">{{date(NOW())}}</div>
                            </ul>
                        </div>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>