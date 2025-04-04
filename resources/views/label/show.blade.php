@extends('layouts.app')

@section('content')

<?php use App\Models\Label;?>

@if(Label::isUser() OR Label::isAdmin())

<title>{{ __('general.Label') }}</title>

<style>
    .label {
        border: 1px solid black;
        display: inline-block;
        padding: 10px;
    }
    .page {
        width: 100%;
        height: 100%;
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-start;
        align-items: flex-start;
    }
</style>

<div class="container-fluid shadow p-2 text-start"> 

<div class="text-left fs-4"><b>{{ __('general.Ilabels') }} | {{ __('general.View') }}</b></div><hr>
	<div class="page">

	        <div class="label" style="
	            width: {{ $labels->lwidth }}px;
	            height: {{ $labels->lheight }}px;
	            margin-top: {{ $labels->padtop }}px;
	            margin-bottom: {{ $labels->padbottom }}px;
	            margin-left: {{ $labels->padleft }}px;
	            margin-right: {{ $labels->padright }}px;">
	            <p>labels Name: {{ $labels->lname }}</p>
	            <p>Start: {{ $labels->lstart }}</p>
	            <p>End: {{ $labels->lend }}</p>
	            <p>Measure: {{ $labels->lmeasure }}</p>
	            <p>Status: {{ $labels->status }}</p>
	        </div>

	</div>
</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('general.Forbiden_access') }}
    </div>
@endif
@stop