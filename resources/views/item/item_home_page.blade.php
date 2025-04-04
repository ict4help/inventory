<div class="row p-3">
    <table id="exampleItem" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($items) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
        <thead>
            <tr class="text-bg-secondary">
                <th>{{ __('general.Name') }}</th>
                <th>{{ __('general.Code') }}</th>
                <th>{{ __('general.Serial') }}</th>
                <th>{{ __('general.Price') }}</th>
                <th>{{ __('general.Unit') }}</th>
                <th>{{ __('general.Group') }}</th>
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
                        <td>{{ $item->item_name }}</td>
                        <td>{{ $item->item_code }}</td>
                        <td>{{ $item->item_serial }}</td>
                        <td>{{ $item->price }}</td>
                        <td>{!! $item->itemUnit['unitname'] ?? ''!!}</td>
                        <td>{!! $item->itemGroup['group_name'] ?? ''!!}</td>
                        <td>{{ $item->status }}</td>
                        <td>{!! Str::limit($item->item_description, 25) !!}</td>
                        <td>{!! $item->itemUserName['name'] ?? ''!!}</td>
                        <td>
                            <div class="input-group">
                                <a href="{{ route('item.show',[$item->id]) }}" class="btn btn-sm btn-outline-info" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.View')}}"><div class="{{ $iconview }}"></div></a>
                                <a href="{{ route('item.edit',[$item->id]) }}" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Edit')}}"><div class="{{ $iconedit }}"></div></a>
                                <a href="{{ route('item.copy', $item->id) }}" class="btn btn-sm btn-success" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Copy')}}"><i class="bi bi-copy"></i></a>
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