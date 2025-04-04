<div class="p-3">
    <table id="exampleGroup" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($groups) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
        <thead>
            <tr class="text-bg-secondary">
                <th>{{ __('general.Name') }}</th>
                <th>{{ __('general.Status') }}</th>
                <th>{{ __('general.Created_By') }}</th>
                <th>{{ __('general.Updated_By') }}</th>
                <th>{{__('general.Options') }}</th>
            </tr>
        </thead>
        
        <tbody>
            @if (count($groups) > 0)
                @foreach ($groups as $group)
                
                    <tr data-entry-id="{{ $group->id }}">
                        <td>{{ $group->group_name }}</td>
                        <td>{{ $group->status }}</td>
                        <td>{!! $group->groupUserName['name'] ?? ''!!}</td>
                        <td>{!! $group->groupUserName['name'] ?? ''!!}</td>
                        <td>
                            <div class="input-group">
                                <a href="{{ route('group.show',[$group->id]) }}" class="btn btn-sm btn-outline-info"><div class="{{ $iconview }}"></div></img></a>
                                <a href="{{ route('group.edit',[$group->id]) }}" class="btn btn-sm btn-outline-success"><div class="{{ $iconedit }}"></div></img></a>
                                <form method="POST" action="{{ route('group.destroy',[$group->id]) }}" style="display: inline;" onclick="return confirm('{{__('general.Delete_Confirm')}}');">
                                @csrf
                                @method ('DELETE')
                                <button class="btn btn-sm btn-outline-danger" type="submit"><div class="{{ $icondelete }}"></div></img></button>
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