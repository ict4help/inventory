<form enctype="multipart/form-data" method="POST" action="{{ route('setting.update', $setting->id) }}">
    @csrf
    @method('PUT')
<div class="card shadow p-4 mb-4">
    <div class="row">
    <div class="col-sm-6 col-md-6 mb-4">
        <div class="card text-start p-2">
            <div class="row">
                <div class="col-12 mb-4">
                    <label class="input-group mb-2" for="appName">{{ __('general.Application') }} - {{ __('general.Name') }}</label>
                    <input type="text" name="appname" value="{{ $setting->appname }}" id="appName" class="form-control" aria-label="appName">
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-md-6 mb-4">
        <div class="card text-start p-2">
            <div class="row">
                <div class="col-12 mb-4">
                    <label class="input-group mb-2" for="menustylesheetshowStatus">{{ __('general.Menu_Stylesheet_Code') }}</label>
                    <select class="form-select" name="menustylesheetshowstatus" id="menustylesheetshowStatus" aria-label="menustylesheetshowStatus" required>
                        @php $menustylesheetshowstatus1 = ['Enabled', 'Disabled']; @endphp
                        @foreach ($menustylesheetshowstatus1 as $menustylesheetshowstatus)
                            <option value="{{ $menustylesheetshowstatus }}" {{ $setting->menustylesheetshowstatus === $menustylesheetshowstatus ? 'selected' : '' }}>{{ __($menustylesheetshowstatus) }}</option>
                        @endforeach            
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-md-6 mb-4">
        <div class="card text-start p-2">
            <div class="row">
                <div class="col-12 mb-4">
                    <label class="input-group mb-2" for="imgHeight">{{ __('general.Logo_Height_(px)') }}</label>
                    <input type="text" name="imgheight" value="{{ $setting->imgheight }}" id="imgHeight" class="form-control" aria-label="imgHeight">
                </div>
            </div>
        </div>
    </div>        

    <div class="col-sm-6 col-md-6 mb-4">
        <div class="card text-start p-2">
            <div class="row">
                <div class="col-12 mb-4">
                    <label class="input-group mb-2" for="imgWidth">{{ __('general.Logo_Width_(px)') }}</label>
                    <input type="text" name="imgwidth" value="{{ $setting->imgwidth }}" id="imgWidth" class="form-control" aria-label="imgWidth">
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-md-6 mb-4">
        <div class="card text-start p-2">
            <div class="row">
                <div class="col-12 mb-4">
                    <label class="input-group mb-2" for="showDoc">{{ __('general.Show_Documentation') }}</label>
                    <select class="form-select" name="showdoc" id="showDoc" aria-label="showDoc" required>
                        @php $showdoc1 = ['YES', 'NO']; @endphp
                        @foreach ($showdoc1 as $showdoc)
                            <option value="{{ $showdoc }}" {{ $setting->showdoc === $showdoc ? 'selected' : '' }}>{{ __($showdoc) }}</option>
                        @endforeach            
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-md-6 mb-4">
        <div class="card text-start p-2">
            <div class="row">
                <div class="col-12 mb-4">
                    <label class="input-group mb-2" for="showDescr">{{ __('general.Show_Description') }}</label>
                    <select class="form-select" name="showdescr" id="showDescr" aria-label="showDescr" required>
                        @php $showdescr1 = ['YES', 'NO']; @endphp
                        @foreach ($showdescr1 as $showdescr)
                            <option value="{{ $showdescr }}" {{ $setting->showdescr === $showdescr ? 'selected' : '' }}>{{ __($showdescr) }}</option>
                        @endforeach            
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-md-6 mb-4">
        <div class="card text-start p-2">
            <div class="row">
                <div class="col-12 mb-4">
                    <label class="input-group mb-2" for="sitePath">{{ __('general.Site_Path') }}</label>
                    <input type="text" name="sitepath" value="{{ $setting->sitepath }}" id="sitePath" class="form-control" aria-label="sitePath">
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-md-6 mb-4">
        <div class="card text-start p-2">
            <div class="row">
                <div class="col-12 mb-4">
                    <label class="input-group mb-1" for="cronEmail">{{ __('general.Cron_Email_Address') }}</label>
                    <input type="text" name="cron_email" value="{{ $setting->cron_email }}" minlength="4" maxlength="45" pattern="^\S+$" title="{{ __('general.One_Word') }}" id="cronEmail" class="form-control" aria-label="cronEmail" required>
                </div>
            </div>
        </div>
    </div>
    <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Update') }}">
</div>
</div>
</form>