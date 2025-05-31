<?php
use App\Models\Item;
?>
@if (count($itemlocations) > 0)
    @foreach ($itemlocations as $itemlocation)
        @php
            $countitems = Item::where('location_id', $itemlocation->id)->count();
        @endphp
        <div class="col-4">      
            <div class="card  mb-4">
                <div class="card-header bg-danger">
                </div>
                <div class="card-body text-center">
                    <i class="bi bi-geo-alt float-start fs-2 text-primary"></i>
                    <a href="{{ route('itemlocation.edit',[$itemlocation->id]) }}" class="text-dark fs-4" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Edit')}}">{{$itemlocation->itemlocation_name}}</a>
                    <div class="float-end fs-4 text-success">{{$countitems}}</div>
                </div>
            </div>
        </div>
    @endforeach
@else
@endif