@if (count($labels) > 0)
    @foreach ($labels as $label)

        <div class="card gap-4 ms-4 mt-4" style="width: 12rem;">                    
            <div class="card-header">
                <a href="{{ route('label.edit',[$label->id]) }}" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Edit')}}">{{$label->lname}}</a>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('label.destroy',[$label->id]) }}" style="display: inline;" onclick="return confirm('{{__('general.Delete_Confirm')}}');">
                @csrf
                @method ('DELETE')
                <button class="btn btn-sm btn-outline-danger float-start" type="submit" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Delete')}}"><i class="bi bi-trash"></i></button>
                </form>
                <button class="btn btn-sm btn-outline-warning float-end"><a href="{{ route('label.copy', $label->id) }}" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Copy')}}"><i class="bi bi-copy"></i></a></button>
            </div>
        </div>

    @endforeach
@else
@endif