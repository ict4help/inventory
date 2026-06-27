@extends('layouts.app')

@section('content')

@section('title', __('general.Company'))

<?php use App\Models\Company;?>

@if(Company::isAdmin())

<div class="shadow p-2 text-start px-4"> 

<div class="text-left fs-4"><b>{{ __('general.Company') }} | {{ __('general.Edit') }}</b></div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('company.update', $companies->id) }}">
    @csrf
    @method('PUT')
        
    <div class="row">
        <div class="col-sm-12 col-md-12 col-lg-6 col-xlg-6 text-center mb-2">{{ __('general.Company') }} {{ __('general.Details') }}<hr>
            <div class="border p-2 align-items-start">
                <div class="row">
                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="companyName">{{ __('general.Name') }}</label>
                        <input type="text" name="name" value="{{$companies->name}}" id="companyName" class="form-control" aria-label="companyName" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="vatNr">{{ __('general.VAT_Number') }}</label>
                        <input type="text" name="vatnr" value="{{$companies->vatnr}}" id="vatNr" class="form-control" aria-label="vatNr" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="cuiNr">{{ __('general.CUI_Number') }}</label>
                        <input type="text" name="cuinr" value="{{$companies->cuinr}}" id="cuiNr" class="form-control" aria-label="cuiNr" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="cifNr">{{ __('general.CIF_Number') }}</label>
                        <input type="text" name="cifnr" value="{{$companies->cifnr}}" id="cifNr" class="form-control" aria-label="cifNr" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="phoneNumber">{{ __('general.Phone_Number') }}</label>
                        <input type="text" name="phonenumber" value="{{$companies->phonenumber}}" id="phoneNumber" class="form-control" aria-label="phoneNumber" required>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="companyCountry">{{ __('general.Country') }}</label>
                        <input type="text" name="country" value="{{$companies->country}}" id="companyCountry" class="form-control" aria-label="companyCountry" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="countyName">{{ __('general.County/Area') }}</label>
                        <input type="text" name="county" value="{{$companies->county}}" id="countyName" class="form-control" aria-label="countyName" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="cityName">{{ __('general.City') }}</label>
                        <input type="text" name="city" value="{{$companies->name}}" id="cityName" class="form-control" aria-label="cityName" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="zipNumber">{{ __('general.ZIP') }}</label>
                        <input type="text" name="zip" value="{{$companies->zip}}" id="zipNumber" class="form-control" aria-label="zipNumber" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="emailCompany">{{ __('general.Email') }}</label>
                        <input type="text" name="email" value="{{$companies->email}}" id="emailCompany" class="form-control" aria-label="emailCompany" required>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="addressName">{{ __('general.Address') }}</label>
                        <input type="text" name="address" value="{{$companies->name}}" id="addressName" class="form-control" aria-label="addressName" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="bankName">{{ __('general.Bank_Name') }}</label>
                        <input type="text" name="bank_name" value="{{$companies->bank_name}}" id="bankName" class="form-control" aria-label="bankName" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="bankAccount">{{ __('general.Bank_Account') }}</label>
                        <input type="text" name="bank_account" value="{{$companies->bank_account}}" id="bankAccount" class="form-control" aria-label="bankAccount" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="webSite">{{ __('general.Website') }}</label>
                        <input type="text" name="website" value="{{$companies->website}}" id="webSite" class="form-control" aria-label="webSite" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="defaultCurrency">{{ __('general.Curency') }}</label>
                        <input type="text" name="default_currency" value="{{$companies->default_currency}}" id="defaultCurrency" class="form-control" aria-label="defaultCurrency" required>
                    </div>

                    <div class="col-sm-6 col-md-6 mb-4">
                        <label class="input-group mb-1" for="statuscompany">{{ __('general.Status') }}</label>
                        <select class="form-select" name="status" id="statuscompany" aria-label="statuscompany" required>
                            @php
                                $status1 = ['Active', 'Inactive'];
                            @endphp
                            @foreach ($status1 as $status)
                                <option value="{{ $status }}" {{ $companies->status === $status ? 'selected' : '' }}>
                                    {{ $status }}
                                </option>
                            @endforeach            
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-12 col-md-12 col-lg-6 col-xlg-6 text-center">{{ __('general.Company') }} {{ __('general.Notes') }}<hr>
            <div class="border p-2 align-items-start mb-2">
                <div class="row">
                    <div class="col-sm-12 mb-2">
                        <label class="input-group mb-1" for="companyNote">{{ __('general.Notes') }}</label>
                        <textarea type="textarea" name="company_note" id="companyNote" class="form-control" aria-label="companyNote" required rows="7"> {{$companies->company_note}}</textarea>
                    </div>

                    <div class="col-sm-12 mb-2">
                        <label class="input-group mb-1" for="companyTerm">{{ __('general.Terms') }}</label>
                        <textarea type="textarea" name="company_term" id="companyTerm" class="form-control" aria-label="companyTerm" required rows="7"> {{$companies->company_term}}</textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>

        <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
        <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">{{ __('general.Cancel') }}</a> -->
        <a href="{{ route('company.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>

    </form>

</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('general.Forbiden_access') }}
    </div>
@endif
@stop