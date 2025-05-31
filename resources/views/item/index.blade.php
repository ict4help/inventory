@extends('layouts.app')

@section('content')

<?php use App\Models\Item;?>

@if(Item::isUser() OR Item::isAdmin())

<title>{{ __('general.Item | general.View') }}</title>

<div class="shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="text-left fs-4"><b>📦 {{ __('general.Item')}}</b>
        <i class="bi bi-arrow-right-circle"></i>
        <form action="{{ route('items.import') }}" method="POST" enctype="multipart/form-data" class="d-inline">
            @csrf
            <input type="file" name="file" class="btn btn-sm btn-secondary" required>
            <button type="submit" class="btn btn-sm btn-outline-success">{{ __('general.Upload_Items') }}</button>
            <i class="btn bi bi-exclamation-circle" data-bs-toggle="popover" data-bs-placement="bottom" data-bs-content="{{ __('general.Upload_Template_Information') }}"></i>
        </form>
        <form action="{{ route('items.template') }}" method="GET" class="d-inline">
            <button type="submit" class="btn btn-sm btn-outline-success">{{ __('general.Download_Excel_Template') }}</button>
        </form>
        <button class="btn btn-sm btn-dark text-white float-end"><a href="{{route('item.create')}}"><span class="badge"><i class="bi bi-plus-lg"></i></span><b>{{ __('general.Create') }} {{ __('general.Item') }}</b></a></button>
    </div><hr>
    @include('item.index_top')

    <div class="p-3">
        <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($items) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr class="text-bg-secondary">
                    <th>{{ __('general.ID') }}</th>
                    <th>{{ __('general.Name') }}</th>
                    <th>{{ __('general.Code') }}</th>
                    <th>{{ __('general.Serial') }}</th>
                    <th>{{ __('general.Price') }}</th>
                    <th>{{ __('general.Unit') }}</th>
                    <th>{{ __('general.UnitMeasure') }}</th>
                    <th>{{ __('general.Group') }}</th>
                    <th>{{ __('general.Reserved') }}</th>
                    <th>{{ __('general.Require') }}</th>
                    <th>{{ __('general.Stock') }}</th>
                    <th>{{ __('general.Stock_Alert') }}</th>
                    <th>{{ __('general.Stock_Status') }}</th>
                    <th>{{ __('general.Status') }}</th>
                    <th>{{ __('general.Description') }}</th>
                    <th>{{ __('general.Created_By') }}</th>
                    <th>{{ __('general.Options') }}</th>
                </tr>
            </thead>
            
            <tbody>
                @if (count($items) > 0)
                    @foreach ($items as $item)
                        <tr data-entry-id="{{ $item->id }}">
                            <td>{{ $item->id }}</td>
                            <!-- <td>{{ $item->item_name }}</td> -->
                            <td>{!! Str::limit($item->item_name, 25) !!}</td>
                            <td>{{ $item->item_code }}</td>
                            <td>{{ $item->item_serial }}</td>
                            <td>{{ $item->price }}</td>
                            <td>{!! $item->itemUnit['unitname'] ?? ''!!}</td>
                            <td>{!! $item->itemUnitMeasure['unitmeasurename'] ?? ''!!}</td>
                            <td>{!! $item->itemGroup['group_name'] ?? ''!!}</td>
                            <td>{{ $item->item_reservation }}</td>
                            <td>{{ $item->item_requirement }}</td>
                            <td>{{ $item->item_per_unit }}</td>
                            <td>{{ $item->stock_alert }}</td>
                            @if ($item->item_per_unit < $item->stock_alert)
                            <td class="bg-danger text-white">{{ __('general.Alert') }}</td>
                            @elseif ($item->item_per_unit - $item->stock_alert == 0 OR $item->item_per_unit - $item->stock_alert == 1)
                            <td class="bg-warning text-black">{{ __('general.Warning') }}</td>
                            @else
                            <td>{{ __('general.OK') }}</td>
                            @endif
                            <td>{{ $item->status }}</td>
                            <td>{!! Str::limit($item->item_description, 25) !!}</td>
                            <td>{!! $item->itemUserName['name'] ?? ''!!}</td>
                            <td>
                                <div class="input-group">
                                    <a href="{{ route('item.show',[$item->id]) }}" class="btn btn-sm btn-outline-info" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.View')}}"><div class="{{ $iconview }}"></div></a>
                                    <a href="{{ route('item.edit',[$item->id]) }}" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Edit')}}"><div class="{{ $iconedit }}"></div></a>
                                    <a href="{{ route('item.copy', $item->id) }}" class="btn btn-sm btn-success" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Copy')}}"><i class="bi bi-copy" onclick="return confirm('{{__('general.Copy_Confirm')}}');"></i></a>
                                    <form method="POST" action="{{ route('item.destroy',[$item->id]) }}" style="display: inline;" onclick="return confirm('{{__('general.Delete_Confirm')}}');">
                                    @csrf
                                    @method ('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Delete')}}"><div class="{{ $icondelete }}"></div></button>
                                    </form>
                                </div>
                            </td>
                        </tr>                                            
                    @endforeach
                @else
                @endif
            </tbody>
        </table>
    </div>
</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('general.Forbiden_access') }}
    </div>
@endif
@stop

@section('javascript')

<script type="text/javascript" >

    $('#itemTable').DataTable({
    layout: {
      topStart: {
          buttons: ['copy', 'csv', 'excel', 'print']
      }
    },
    scrollX: true,
    responsive: true,
    columnDefs: [{ width: '4%', targets: 3 }] //the width of an column (e.g. 0 is first one)

});
</script>

@stop