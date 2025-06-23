@extends('layouts.app')

@section('content')

<?php use App\Models\Label;?>

@if(Label::isUser() OR label::isAdmin())

<title>{{ __('general.Label | general.View') }}</title>

<div class="shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="text-left fs-4"><b>{{ __('general.Label')}}</b>
        <i class="bi bi-arrow-right-circle"></i>
        <button class="btn btn-sm btn-dark text-white float-end"><a href="{{route('label.create')}}"><span class="badge"><i class="bi bi-plus-lg"></i></span><b>{{ __('general.Create') }} {{ __('general.Label') }}</b></a></button>
    </div><hr>

    <div class="row p-4">
        @if (count($labels) > 0)
            @foreach ($labels as $label)
                <div class="col-sm-12 col-md-2">
                    <div class="card gap-4 ms-4 mt-4">                    
                        <div class="card-header text-center">
                            <a href="{{ route('label.edit',[$label->id]) }}" class="text-success" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Edit')}}">{{$label->lname}}</a>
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