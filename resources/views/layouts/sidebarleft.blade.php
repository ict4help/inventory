@php
    use App\Models\User;
@endphp

<div id="sidebar-nav" class="card text-dark sticky-top collapse bg-white rounded shadow">
    <div class="card-header navbar navbar-expand-md navbar-light">

        <!-- Left Side Of Navbar -->
        <div class="navbar-nav me-auto">
        </div>

        <!-- Right Side Of Navbar -->
        <div>
            @auth
            <div class="nav-item dropdown">
                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="color: #a8a7a7;">
                    {{ Auth::user()->name }}
                </a>

                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                    <button class="dropdown-item" data-bs-toggle="modal" data-bs-target="#profileModal">
                      {{ __('general.Profile') }}
                    </button>
                    
                    <a class="dropdown-item" href="{{ route('logout') }}"
                       onclick="event.preventDefault();
                                     document.getElementById('logout-form').submit();">
                        {{ __('general.Logout') }}
                    </a>
                </div>
            </div>
            @else
            @endauth
        </div>
    </div>

    <div class="card-body">
        @auth
            <x-application-logo/><br>
            <div class="dropdown">
            <button class="btn btn-sm btn-secondary rounded-start-pill dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="width: 100%">
            <i class="bi bi-plus-square"> {{ __('general.Create_New') }}</i>
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{route('item.create')}}">{{ __('general.Item') }}</a></li>
                <li><a class="dropdown-item" href="{{route('itemlocation.create')}}">{{ __('general.Location') }}</a></li>
                <li><a class="dropdown-item" href="{{route('group.create')}}">{{ __('general.Group') }}</a></li>
                <li><a class="dropdown-item" href="{{route('unit.create')}}">{{ __('general.Unit') }}</a></li>
                <li><a class="dropdown-item" href="{{route('unitmeasure.create')}}">{{ __('general.UnitMeasure') }}</a></li>
                <li><a class="dropdown-item" href="{{route('company.create')}}">{{ __('general.Company') }}</a></li>
                <li><a class="dropdown-item" href="{{route('label.create')}}">{{ __('general.Label') }}</a></li>
                <li><a class="dropdown-item" href="{{route('printlabel.create')}}">{{ __('general.PrintLabel') }}</a></li>
            </ul>
            </div><br>
            <ul class="lh-lg p-2">
                <li><i class="bi bi-cassette"></i><a href="{{route('item.index')}}" class="ms-2">{{ __('general.Items') }}</a></li>
                <li><i class="bi bi-geo-alt"></i><a href="{{route('itemlocation.index')}}" class="ms-2">{{ __('general.Locations') }}</a></li>
                <li><i class="bi bi-collection"></i><a href="{{route('group.index')}}" class="ms-2">{{ __('general.Groups') }}</a></li>
                <li><i class="bi bi-aspect-ratio"></i><a href="{{route('unit.index')}}" class="ms-2">{{ __('general.Units') }}</a></li>
                <li><i class="bi bi-aspect-ratio"></i><a href="{{route('unitmeasure.index')}}" class="ms-2">{{ __('general.UnitsMeasure') }}</a></li>
                <li><i class="bi bi-building-check"></i><a href="{{route('company.index')}}" class="ms-2">{{ __('general.Companies') }}</a></li>
                <li><i class="bi bi-tag"></i><a href="{{route('label.index')}}" class="ms-2">{{ __('general.Labels') }}</a></li>
                <li><i class="bi bi-tag"></i><a href="{{route('printlabel.index')}}" class="ms-2">{{ __('general.PrintLabels') }}</a></li>
                <li><hr></li>
                @if(User::isAdmin())
                <li><i class="bi bi-gear"></i><a href="{{route('setting.index')}}" class="ms-2">{{ __('general.Settings') }}</a></li>
                <li><i class="bi bi-person-bounding-box"></i><a href="{{route('useraction.index')}}" class="ms-2">{{ __('general.UserAction') }}</a></li>
                <li><i class="bi bi-envelope"></i><a href="{{route('emaillog.index')}}" class="ms-2">{{ __('general.Email_Logs') }}</a></li>
                <li></li>
                <li><i class="bi bi-people"></i><a href="{{route('user.index')}}" class="ms-2">{{ __('general.Users') }}</a></li>
                <hr>
                @else
                @endif                

                @if(Schema::hasTable('settings') AND $showdocstatus == 'YES' AND $showdescrstatus == 'YES')
                <a href="{{url('documentation')}}">{{ __('general.Documentation') }}</a>        
                <p><a href="{{url('description')}}">{{ __('general.Description') }}</a></p><hr>
                @elseif(Schema::hasTable('settings') AND $showdocstatus == 'YES' AND $showdescrstatus == 'NO')
                    <a href="{{url('documentation')}}">{{ __('general.Documentation') }}</a><hr>
                @elseif(Schema::hasTable('settings') AND $showdocstatus == 'NO' AND $showdescrstatus == 'YES')
                    <a href="{{url('description')}}">{{ __('general.Description') }}</a><hr>
                @else 
                @endif
                <div class="text-center text-secondary" id="weekday"></div>
                <div class="text-center text-secondary" id="live-clock"></div><hr>
                <!-- <div id="live-clock" class="text-center">{{ $now->format('Y-m-d H:i:s') }}</div> -->
                <div class="text-center"><a href="{{route('home')}}">Copyright &copy; {{ date('Y') }} <p>{{$appname}}</p></a></div><hr>
            </ul>
        @else
        @endauth
    </div>
</div>