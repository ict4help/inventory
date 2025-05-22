@extends('layouts.app')

@section('content')

<?php use App\Models\EmailLog;?>

@if(EmailLog::isUser() OR EmailLog::isAdmin())

<title>{{ __('general.Location') }} | {{ __('general.View') }}</title>

<div class="shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="text-left fs-4"><b>🧭 {{ __('general.Email_Logs') }} | {{ __('general.Items') }} {{ __('general.Stock') }} {{ __('general.Alert') }}</b>
        <i class="bi bi-arrow-right-circle"></i>
        <a href="{{ route('emaillog.DeleteAll') }}" class="btn btn-sm btn-danger" onclick="return confirm('{{__('general.Delete_Confirm')}}');">{{__('general.Delete_All')}}</a>
        <div class="float-end">
            <i class="bi bi-exclamation-circle text-danger fs-4" data-bs-toggle="popover" data-bs-placement="bottom" data-bs-html="true" data-bs-title="{{ __('general.Important') }} - {{ __('general.Alert_QTY_Stock') }}" data-bs-content="{{ __('general.Email_Cron_Info') }}"></i>&nbsp;
            <button class="btn btn-sm btn-dark text-white"><a href="{{route('emailstockalert')}}"><span class="badge"><i class="bi bi-plus-lg"></i></span><b class="text-white">{{ __('general.Run_Manually') }}</b></a></button>
        </div>
        
        <!-- <h6>* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1</h6> -->
    </div><hr>

    <div class="p-3">
        <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($emaillogs) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr class="text-bg-secondary">
                    <th>{{ __('general.ID') }}</th>
                    <th>{{ __('general.Email_To') }}</th>
                    <th>{{ __('general.Subject') }}</th>
                    <th>{{ __('general.Status') }}</th>
                    <th>{{ __('general.Sent_At') }}</th>
                    <th>{{ __('general.Options') }}</th>
                </tr>
            </thead>
            
            <tbody>
                @if (count($emaillogs) > 0)
                    @foreach ($emaillogs as $emaillog)
                    
                        <tr data-entry-id="{{ $emaillog->id }}">
                            <td>{{ $emaillog->id }}</td>
                            <td>{{ $emaillog->to_email }}</td>
                            <td>{{ $emaillog->subject }}</td>
                            <td>{{ $emaillog->status }}</td>
                            <td>{{ $emaillog->sent_at }}</td>
                            <td>
                                <div class="input-group">
                                    <form method="POST" action="{{ route('emaillog.destroy',[$emaillog->id]) }}" style="display: inline;" onclick="return confirm('{{__('general.Delete_Confirm')}}');">
                                        @csrf
                                        @method ('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit"><div class="{{ $icondelete }}"></div></img></button>
                                    </form>
                                </td>
                            </div>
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