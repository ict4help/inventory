<div id="site-logo" class="settings-panel">
    <div class="card">
        <div class="card-header">{{ __('general.Site_Logo') }} | {{ __('general.Setting') }}</div>
        <div class="card-body">
            <form method="POST" action="{{ route('setting.update', $setting->id) }}">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label" for="logoSite">{{ __('Logo') }}</label>
                    <textarea class="form-control" name="logoSite" row="2" disabled>{{ __('general.Site_Logo_Info') }}</textarea>
                </div>                            
            </form>
        </div>
    </div>
</div>