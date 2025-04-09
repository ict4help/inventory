@extends('layouts.app')

@section('content')

<?php use App\Models\Company;?>

@if(Company::isUser() OR Company::isAdmin())

<title>{{ __('general.Company') }} | {{ __('general.Create') }}</title>

<div class="shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="text-left fs-4"><b>{{ __('general.Company')}}</b>
        <i class="bi bi-arrow-right-circle"></i>
    <button class="btn btn-sm btn-dark text-white float-end"><a href="{{route('company.create')}}"><span class="badge"><i class="bi bi-arrow-right-square"></i></span><b>{{ __('general.Create') }} {{ __('general.Company') }}</b></a></button></div><hr>

    <div class="p-3">
        <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($companies) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr class="text-bg-secondary">
                    <th>{{ __('general.ID') }}</th>
                    <th>{{ __('general.Company') }}</th>
                    <th>{{ __('general.VAT_Number') }}</th>
                    <th>{{ __('general.CUI_Number') }}</th>
                    <th>{{ __('general.CIF_Number') }}</th>
                    <!-- <th>{{ __('general.Phone_Number') }}</th>
                    <th>{{ __('general.Country') }}</th>
                    <th>{{ __('general.City') }}</th>
                    <th>{{ __('general.ZIP') }}</th>
                    <th>{{ __('general.Email') }}</th>
                    <th>{{ __('general.County/Area') }}</th>
                    <th>{{ __('general.Address') }}</th>
                    <th>{{ __('general.Bank_Name') }}</th>
                    <th>{{ __('general.Bank_Account') }}</th>
                    <th>{{ __('general.Website') }}</th> -->
                    <th>{{ __('general.Curency') }}</th>
                    <th>{{ __('general.Status') }}</th>                    
                    <th>{{ __('general.Created_By') }}</th>
                    <th>{{ __('general.Updated_By') }}</th>
                    <th>{{__('general.Options') }}</th>
                </tr>
            </thead>
            
            <tbody>
                @if (count($companies) > 0)
                    @foreach ($companies as $company)
                    
                        <tr data-entry-id="{{ $company->id }}">
                            <td>{{ $company->id }}</td>
                            <td>{{ $company->name }}</td>
                            <td>{{ $company->vatnr }}</td>
                            <td>{{ $company->cuinr }}</td>
                            <td>{{ $company->cifnr }}</td>
                            <!-- <td>{{ $company->phonenumber }}</td>
                            <td>{{ $company->country_id }}</td>
                            <td>{{ $company->city }}</td>
                            <td>{{ $company->zip }}</td>
                            <td>{{ $company->email }}</td>
                            <td>{{ $company->county }}</td>
                            <td>{{ $company->address }}</td>
                            <td>{{ $company->bank_name }}</td>
                            <td>{{ $company->bank_account }}</td>
                            <td>{{ $company->website }}</td> -->
                            <td>{{ $company->default_currency }}</td>
                            <td>{{ $company->status }}</td>                            
                            <td>{!! $company->companyUserName['name'] ?? ''!!}</td>
                            <td>{!! $company->companyUpdatedUserName['name'] ?? ''!!}</td>
                            <td>
                                <div class="input-group">
                                    <a href="{{ route('company.show',[$company->id]) }}" class="btn btn-sm btn-outline-info"><div class="{{ $iconview }}"></div></img></a>
                                    <a href="{{ route('company.edit',[$company->id]) }}" class="btn btn-sm btn-outline-success"><div class="{{ $iconedit }}"></div></img></a>
                                    <form method="POST" action="{{ route('company.destroy',[$company->id]) }}" style="display: inline;" onclick="return confirm('{{__('Delete_Confirm')}}');">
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
</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('general.Forbiden_access') }}
    </div>
@endif
@stop