@extends('layouts.app')

@section('content')

<div class="container-fluid">
    <h2><i class="bi bi-calendar3"></i> Dashboard</h2><hr>
    <div class="row justify-content-center p-3">
        <div class="col-sm-6 col-md-2 mb-3">
            <div class="card border-success">
                <a href="{{route('item.indexFilterTop', 'All')}}" class="card-header bg-info text-dark">{{ __('general.All') }} - {{ __('general.Stock') }} <span class="float-end">{{ $items_All }}</span></a>
            </div>
        </div>

        <div class="col-sm-6 col-md-2 mb-3">
            <div class="card border-success">
                <a href="{{route('item.indexFilterTop', __('general.Active'))}}" class="card-header bg-success text-white">{{ __('general.Active') }} - {{ __('general.Stock') }} <span class="float-end">{{ $items_Active }}</span></a>
            </div>
        </div>

        <div class="col-sm-6 col-md-2 mb-3">
            <div class="card border-success">
                <a href="{{route('item.indexFilterTop', __('general.Inactive'))}}" class="card-header bg-secondary text-white">{{ __('general.Inactive') }} - {{ __('general.Stock') }} <span class="float-end">{{ $items_Inactive }}</span></a>
            </div>
        </div>

        <div class="col-sm-6 col-md-2 mb-3">
            <div class="card border-success">
                <a href="{{route('item.indexFilterTop', __('general.Warning'))}}" class="card-header bg-warning text-dark">{{ __('general.Warning') }} - {{ __('general.Stock') }} <span class="float-end">{{ $items_Warning }}</span></a>
            </div>
        </div>

        <div class="col-sm-6 col-md-2 mb-3">
            <div class="card border-success">
                <a href="{{route('item.indexFilterTop', __('general.Alert'))}}" class="card-header bg-danger text-white">{{ __('general.Alert') }} - {{ __('general.Stock') }} <span class="float-end">{{ $items_Alert }}</span></a>
            </div>
        </div>
    </div>

    <!-- <div class="row"> -->
        <div class="row justify-content-center p-3 gap-3">
            <div class="card shadow-lg col-sm-6 col-md-3 mb-3" style="height: 8rem;">
                <a href="{{route('item.index')}}" class="text-dark" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.View')}}">
                    <div class="fs-5 p-4">
                        <div class="float-start">{{ __('general.Items') }}</div><span><div class="float-end">{{$itemscount}}</div></span>
                    </div>
                </a><i class="bi bi-cassette text-center fs-1"></i>
            </div>

            <div class="card shadow-lg col-sm-6 col-md-3 mb-3" style="height: 8rem;">
                <a href="{{route('group.index')}}" class="text-dark" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.View')}}">
                    <div class="fs-5 p-4">
                        <div class="float-start">{{ __('general.Groups') }}</div><span><div class="float-end">{{$groupscount}}</div></span>
                    </div>
                </a><i class="bi bi-collection text-center fs-1"></i>
            </div>

            <div class="card shadow-lg col-sm-6 col-md-3 mb-3" style="height: 8rem;">
                <a href="{{route('itemlocation.index')}}" class="text-dark" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.View')}}">
                    <div class="fs-5 p-4">
                        <div class="float-start">{{ __('general.Locations') }}</div><span><div class="float-end">{{$itemlocationscount}}</div></span>
                    </div>
                </a><i class="bi bi-geo-alt text-center fs-1"></i>
            </div>

            <div class="card shadow-lg col-sm-6 col-md-3 mb-3" style="height: 8rem;">
                <a href="{{route('label.index')}}" class="text-dark" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.View')}}">
                    <div class="fs-5 p-4">
                        <div class="float-start">{{ __('general.Labels') }}</div><span><div class="float-end">{{$labelscount}}</div></span>
                    </div>
                </a><i class="bi bi-tag text-center fs-1"></i>
            </div>

            <div class="card shadow-lg col-sm-6 col-md-3 mb-3" style="height: 8rem;">
                <a href="{{route('company.index')}}" class="text-dark" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.View')}}">
                    <div class="fs-5 p-4">
                        <div class="float-start">{{ __('general.Companies') }}</div><span><div class="float-end">{{$companiescount}}</div></span>
                    </div>
                </a><i class="bi bi-building-check text-center fs-1"></i>
            </div>

            <div class="card shadow-lg col-sm-6 col-md-3 mb-3" style="height: 8rem;">
                <a href="{{route('user.index')}}" class="text-dark" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.View')}}">
                    <div class="fs-5 p-4">
                        <div class="float-start">{{ __('general.Users') }}</div><span><div class="float-end">{{$userscount}}</div></span>
                    </div>
                </a><i class="bi bi-people text-center fs-1"></i>
            </div>
        </div>

        <div class="row justify-content-center p-3">
            <div class="col-sm-12 col-md-6 mb-4">
                <!-- Section for Interactive Charts -->
                <!-- <div class="row justify-content-center mb-4"> -->
                    <!-- <div class="col-sm-12 col-md-6"> -->
                        <div class="card shadow-lg rounded-3">
                            <div class="card-header bg-dark text-white">
                                {{ __('general.Item_Count_by_Location') }}
                            </div>
                            <div class="card-body">
                                <canvas id="itemsChart" style="height: 400px;"></canvas>
                            </div>
                        </div>
                    <!-- </div> -->
                <!-- </div> -->
            </div>

            <div class="col-sm-12 col-md-6">
                <!-- Section for Interactive Charts -->
                <!-- <div class="row justify-content-center mb-4"> -->
                    <!-- <div class="col-sm-12 col-md-6"> -->
                        <div class="card shadow-lg rounded-3">
                            <div class="card-header bg-dark text-white">
                                {{ __('general.Item_Count_by_Group') }}
                            </div>
                            <div class="card-body">
                                <canvas id="groupsChart" style="height: 400px;"></canvas>
                            </div>
                        </div>
                    <!-- </div> -->
                <!-- </div> -->
            </div>
        </div>

        <div class="row justify-content-center p-3">
            <div class="col-sm-12 col-md-6 mb-4">
                <div class="card shadow-lg" style="height: 20rem;">
                    <div class="card-header bg-dark text-white">
                        {{ __('general.Labels') }} {{ __('general.Show_06') }}
                    </div>
                    <div class="row justify-content-center p-2">
                        @include('label.label_home_page')
                    </div>            
                </div>
            </div>

            <div class="col-sm-12 col-md-6">
                <div class="card shadow-lg" style="height: 20rem;">
                    <div class="card-header bg-dark text-white">
                        {{ __('general.Location') }} {{ __('general.Show_06') }}
                    </div>
                    <div class="row justify-content-center p-2"> 
                        @include('itemlocation.itemlocation_home_page')
                    </div>
                </div>
            </div>
        </div>

        <div class="row justify-content-center p-3">
            <div class="col">
                <div class="card shadow-lg p-4">
                    <div class="card-header bg-dark text-white">
                        {{ __('general.Items') }} {{ __('general.Show_20') }}
                    </div>
                    <div class="card-body">
                        @include('item.item_home_page')
                    </div>
                </div>
            </div>
        </div>
    <!-- </div> -->
</div>
@endsection

@section('javascripts')
<script type="text/javascript" >

    $('#exampleItem').DataTable({
    layout: {
        topStart: {
            buttons: ['copy', 'csv', 'excel', 'print', 'pageLength']
        }
    },
    pageLength: 20, // Set default number of records per page
    lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]], // Dropdown options
    scrollX: true,
    responsive: true,
    //columnDefs: [{ width: '20%', targets: 0 }] //the width of an column (e.g. 0 is first one)

});
</script>
@include('itemlocation.itemlocation_chart_home_page')
@include('group.group_chart_home_page')
@endsection

