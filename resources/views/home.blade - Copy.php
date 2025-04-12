@extends('layouts.app')

@section('content')
<?php
use App\Models\Item;
?>
<div class="container-fluid">
    <div class="row justify-content-center p-2 mt-4">
        <div class="card col-sm-4 col-md-2 bg-dark text-white p-2 ms-2 mb-2" style="height: 4rem;">
            <a href="{{route('item.index')}}" class="text-white" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Edit')}}">
                <div class="card-header">
                    <div class="float-start">{{ __('general.Items') }}</div><span><div class="float-end">{{$itemscount}}</div></span>
                </div>
            </a>
        </div>

        <div class="card col-sm-4 col-md-2 bg-dark text-white p-2 ms-2 mb-2" style="height: 4rem;">
            <a href="{{route('group.index')}}" class="text-white" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Edit')}}">
                <div class="card-header">
                    <div class="float-start">{{ __('general.Groups') }}</div><span><div class="float-end">{{$groupscount}}</div></span>
                </div>
            </a>
        </div>

        <div class="card col-sm-4 col-md-2 bg-dark text-white p-2 ms-2 mb-2" style="height: 4rem;">
            <a href="{{route('itemlocation.index')}}" class="text-white" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Edit')}}">
                <div class="card-header">
                    <div class="float-start">{{ __('general.Locations') }}</div><span><div class="float-end">{{$itemlocationscount}}</div></span>
                </div>
            </a>
        </div>

        <div class="card col-sm-4 col-md-2 bg-dark text-white p-2 ms-2 mb-2" style="height: 4rem;">
            <a href="{{route('label.index')}}" class="text-white" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Edit')}}">
                <div class="card-header">
                    <div class="float-start">{{ __('general.Labels') }}</div><span><div class="float-end">{{$labelscount}}</div></span>
                </div>
            </a>
        </div>
    </div>

    <div class="row justify-content-center p-2">
        <div class="card">
            <div class="card-header">
                {{ __('general.Labels') }} {{ __('general.Show_06') }}
            </div>
            <div class="row justify-content-center p-2 mb-4">
                @include('label.label_home_page')
            </div>            
        </div>
    </div>

    <div class="row justify-content-center p-2">
    @if (count($itemlocations) > 0)
        @foreach ($itemlocations as $itemlocation)
            @php                
                $countitems = Item::where('location_id', $itemlocation->id)->count();
            @endphp            
            <div class="card shadow ms-3 mb-3" style="width: 25rem; height: 5rem;">
                <div class="card-header bg-dark">
                </div>
                <div class="card-body text-center">
                    <i class="bi bi-geo-alt float-start fs-2"></i>
                    <a href="{{ route('itemlocation.edit',[$itemlocation->id]) }}" class="text-dark fs-4" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Edit')}}">{{$itemlocation->itemlocation_name}}</a>
                    <div class="float-end fs-4 text-success">{{$countitems}}</div>
                </div>
            </div>
        @endforeach
    @else
    @endif
    </div>

    <div class="row justify-content-center p-2">
        <div class="card p-4">
            <div class="card-header">
                {{ __('general.Items') }} {{ __('general.Show_20') }}
            </div>
                @include('item.item_home_page')
        </div>
    </div>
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
@endsection