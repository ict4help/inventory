<?php 
    use App\Models\Setting as Setting;
?>
<?php    
    if(Schema::hasTable('settings')){
        $appname = Setting::orderBy('id', 'asc')->value('appname');
        $showdocstatus = Setting::orderBy('id', 'asc')->value('showdoc');
        $showdescrstatus = Setting::orderBy('id', 'asc')->value('showdescr');
        $showdonation = Setting::orderBy('id', 'asc')->value('showdonation');
    }
?>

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
                <li><i class="bi bi-gear"></i><a href="{{route('setting.index')}}" class="ms-2">{{ __('general.Settings') }}</a></li>
                <li><i class="bi bi-person-bounding-box"></i><a href="{{route('useraction.index')}}" class="ms-2">{{ __('general.UserAction') }}</a></li>
                <li><i class="bi bi-envelope"></i><a href="{{route('emaillog.index')}}" class="ms-2">{{ __('general.Email_Logs') }}</a></li>
                <li><hr></li>
                <li><i class="bi bi-people"></i><a href="{{route('user.index')}}" class="ms-2">{{ __('general.Users') }}</a></li>
                <hr>

                @if(Schema::hasTable('settings') AND $showdocstatus == 'YES' AND $showdescrstatus == 'YES')
                <a href="{{url('documentation')}}">{{ __('general.Documentation') }}</a>        
                <p><a href="{{url('description')}}">{{ __('general.Description') }}</a></p><hr>
                @elseif(Schema::hasTable('settings') AND $showdocstatus == 'YES' AND $showdescrstatus == 'NO')
                    <a href="{{url('documentation')}}">{{ __('general.Documentation') }}</a><hr>
                @elseif(Schema::hasTable('settings') AND $showdocstatus == 'NO' AND $showdescrstatus == 'YES')
                    <a href="{{url('description')}}">{{ __('general.Description') }}</a><hr>
                @else 
                    <hr><div class="text-center"><a href="{{route('home')}}">Copyright &copy; {{ date('Y') }} <p>{{$appname}}</p></a></div>
                @endif
                <div class="text-center"><a href="{{route('home')}}">Copyright &copy; {{ date('Y') }} <p>{{$appname}}</p></a></div><hr>
                <div class="text-center">{{date(NOW())}}</div>

                <!-- PayPal Donation Script -->
                @if(Schema::hasTable('settings') AND $showdonation == 'YES')
                <div id="donate-button-container">
                <div id="donate-button"></div>
                <script src="https://www.paypalobjects.com/donate/sdk/donate-sdk.js" charset="UTF-8"></script>
                <script>
                PayPal.Donation.Button({
                env:'production',
                hosted_button_id:'4X3XNV83VBNJJ',
                image: {
                src:'https://www.paypalobjects.com/en_US/i/btn/btn_donate_LG.gif',
                alt:'Donate with PayPal button',
                title:'PayPal - The safer, easier way to pay online!',
                }
                }).render('#donate-button');
                </script>
                </div>
                @else
                <hr>
                @endif
            </ul>
        @else
        @endauth
    </div>
</div>