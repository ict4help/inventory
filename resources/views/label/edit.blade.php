@extends('layouts.app')

@section('content')

@section('title', __('general.Label'))

<?php use App\Models\Label;?>

@if(Label::isUser() OR Label::isAdmin())

<div class="shadow p-4 text-start px-4"> 

    <div class="row">
        <div class="col-md-6">
            <div class="text-left fs-4"><b>
                {{ __('general.Label') }} | {{ __('general.Edit') }}</b>
            </div><hr>

            <form enctype="multipart/form-data" method="POST" action="{{ route('label.update', $labels->id) }}">
            @csrf
            @method('PUT')

            <div class="col-sm-12 col-md-12 mb-4">
                <label class="input-group mb-2" for="labelName">{{ __('general.Name') }}</label>
                <input type="text" name="lname" value="{{$labels->lname}}" id="labelName" class="form-control" aria-label="labelName" placeholder="" required>
            </div>

            <div class="col-sm-6 col-md-6 mb-4">
                <label class="input-group mb-2" for="labelStart">{{ __('general.Label_Start') }}</label>
                <input type="number" step="1" min="0" max="9999" name="lstart" value="{{$labels->lstart}}" id="labelStart" class="form-control" aria-label="labelStart" required>
            </div>

            <div class="col-sm-6 col-md-6 mb-4">
                <label class="input-group mb-2" for="labelEnd">{{ __('general.Label_End') }}</label>
                <input type="number" step="1" min="0" max="9999" name="lend" value="{{$labels->lend}}" id="labelEnd" class="form-control" aria-label="labelEnd" required>
            </div>

            <div class="col-sm-12 col-md-12 mb-4">
                <label class="input-group mb-2" for="labelMeasure">{{ __('general.Measure') }}</label>
                <select class="form-select" name="lmeasure" id="labelMeasure" aria-label="labelMeasure" required>
                    <option value="{{ $labels->lmeasure }}" selected>{{ $labels->lmeasure }}</option>
                    <option value="in">{{ __('general.In') }}</option>
                    <option value="cm">{{ __('general.Cm') }}</option>
                </select>
            </div>

            <div class="col-sm-6 col-md-6 mb-4">
                <label class="input-group mb-2" for="labelHeight">{{ __('general.Label_Height') }}</label>
                <input type="number" step="0.01" min="0" max="9999" name="lheight" value="{{ $labels->lheight }}" id="labelHeight" class="form-control" aria-label="labelHeight" required>
            </div>

            <div class="col-sm-6 col-md-6 mb-4">
                <label class="input-group mb-2" for="labelWidth">{{ __('general.Label_Width') }}</label>
                <input type="number" step="0.01" min="0" max="9999" name="lwidth" value="{{ $labels->lwidth }}" id="labelWidth" class="form-control" aria-label="labelWidth" required>
            </div>

            <div class="col-sm-6 col-md-6 mb-4">
                <label class="input-group mb-2" for="labelSpaceBottom">{{ __('general.Label_Space_Bottom') }}</label>
                <input type="number" step="0.01" min="0" max="9999" name="lsbottom" value="{{ $labels->lsbottom }}" id="labelSpaceBottom" class="form-control" aria-label="labelSpaceBottom" required>
            </div>

            <div class="col-sm-6 col-md-6 mb-4">
                <label class="input-group mb-2" for="labelSpaceLeft">{{ __('general.Label_Space_Left') }}</label>
                <input type="number" step="0.01" min="0" max="9999" name="lsleft" value="{{ $labels->lsleft }}" id="labelSpaceLeft" class="form-control" aria-label="labelSpaceLeft" required>
            </div>

            <div class="col-sm-6 col-md-6 mb-4">
                <label class="input-group mb-2" for="pageHeight">{{ __('general.Page_Height') }}</label>
                <input type="number" step="0.01" min="0" max="9999" name="pheight" value="{{ $labels->pheight }}" id="pageHeight" class="form-control" aria-label="pageHeight" required>
            </div>

            <div class="col-sm-6 col-md-6 mb-4">
                <label class="input-group mb-2" for="pageWidth">{{ __('general.Page_Width') }}</label>
                <input type="number" step="0.01" min="0" max="9999" name="pwidth" value="{{ $labels->pwidth }}" id="pageWidth" class="form-control" aria-label="pageWidth" required>
            </div>

            <div class="col-sm-6 col-md-6 mb-4">
                <label class="input-group mb-2" for="paddingTop">{{ __('general.Padding_Top') }}</label>
                <input type="number" step="0.01" min="0" max="9999" name="padtop" value="{{ $labels->padtop }}" id="paddingTop" class="form-control" aria-label="paddingTop" required>
            </div>

            <div class="col-sm-6 col-md-6 mb-4">
                <label class="input-group mb-2" for="paddingBottom">{{ __('general.Padding_Bottom') }}</label>
                <input type="number" step="0.01" min="0" max="9999" name="padbottom" value="{{ $labels->padbottom }}" id="paddingBottom" class="form-control" aria-label="paddingBottom" required>
            </div>

            <div class="col-sm-6 col-md-6 mb-4">
                <label class="input-group mb-2" for="paddingLeft">{{ __('general.Padding_Left') }}</label>
                <input type="number" step="0.01" min="0" max="9999" name="padleft" value="{{ $labels->padleft }}" value="{{ $labels->lmeasure }}" id="paddingLeft" class="form-control" aria-label="paddingLeft" required>
            </div>

            <div class="col-sm-6 col-md-6 mb-4">
                <label class="input-group mb-2" for="paddingRight">{{ __('general.Padding_Right') }}</label>
                <input type="number" step="0.01" min="0" max="9999" name="padright" value="{{ $labels->padright }}" id="paddingRight" class="form-control" aria-label="paddingRight" required>
            </div>

            <div class="col-sm-12 col-md-12 mb-4">
                <label class="input-group mb-2" for="labelStatus">{{ __('general.Status') }}</label>
                <select class="form-select" name="status" id="labelStatus" aria-label="labelStatus" required>
                    @php
                        $status1 = ['Active', 'Inactive'];
                    @endphp
                    @foreach ($status1 as $status)
                        <option value="{{ $status }}" {{ $labels->status === $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach            
                </select>
            </div>

            <div class="col-sm-6 col-md-6 mb-4">
                <label class="input-group mb-2" for="updatedBy">{{ __('general.Created_By') }}</label>
                <input type="text" hidden name="updated_by" value="{{$updatedBy}}" id="updatedBy" class="form-control" aria-label="updatedBy">
            </div>

                <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
                <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">{{ __('general.Cancel') }}</a> -->
                <a href="{{ route('label.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>
            </form>
        </div>

        <div class="col-md-6">
            <div class="text-left fs-4"><b>
                {{ __('general.Label') }} | {{ __('general.View') }}</b>
            </div><hr>
            <div class="text-start mt-4">
                <div class="row">
                    <div class="col-md-12">
                        @include('label.label_view')
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('general.Forbiden_access') }}
    </div>
@endif
@stop