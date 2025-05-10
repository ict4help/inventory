@extends('layouts.app')

@section('content')

<?php use App\Models\PrintLabel;?>

@if(PrintLabel::isUser() OR PrintLabel::isAdmin())

<title>{{ __('general.PrintLabel') }} {{ __('general.View') }}</title>

<div class="container-fluid shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="text-left fs-4"><b>{{ __('general.PrintLabel')}}</b>
        <i class="bi bi-arrow-right-circle"></i>
        <button class="btn btn-sm btn-dark text-white float-end"><a href="{{route('printlabel.create')}}"><span class="badge"><i class="bi bi-plus-lg"></i></span><b>{{ __('general.Create') }} {{ __('general.PrintLabel') }}</b></a></button>
    </div><hr>

    <div class="row p-4">
        @if (count($printlabels) > 0)
            @foreach ($printlabels as $printlabel)

                <div class="card gap-4 ms-4 mt-4" style="width: 12rem;">                    
                    <div class="card-header">
                        <a href="{{ route('printlabel.edit',[$printlabel->id]) }}" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Edit')}}">{!! $printlabel->printLabelLabelName['lname'] ?? ''!!}</a>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('printlabel.destroy',[$printlabel->id]) }}" style="display: inline;" onclick="return confirm('{{__('general.Delete_Confirm')}}');">
                        @csrf
                        @method ('DELETE')
                        <button class="btn btn-sm btn-outline-danger float-start" type="submit" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Delete')}}"><i class="bi bi-trash"></i></button>
                        </form>
                        <button class="btn btn-sm btn-outline-warning float-end"><a href="{{ route('printlabel.export', $printlabel->id) }}" target="_blank" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Export')}}" id="exportButton"><i class="bi bi-filetype-pdf"></i></a></button>
                    </div>
                </div>

            @endforeach
        @else
        @endif
    </div>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('general.Forbiden_access') }}
    </div>
@endif
@stop

@section('javascripts')
<script>
document.getElementById('exportButton').addEventListener('click', function() {
    this.disabled = true; // Disable button to prevent multiple clicks
    setTimeout(() => this.disabled = false, 3000); // Enable after 3 seconds
});
</script>
@endsection