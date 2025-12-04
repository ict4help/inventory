<div id="site-cronjob" class="settings-panel">
    <div class="card">
        <div class="card-header">{{ __('general.CronJob') }} | {{ __('general.Setting') }}
            <form action="{{ route('update.cronjoball') }}" method="POST" style="display: inline;" class="no-change-detection" onsubmit="return confirm('Are you sure you want to run the CronJob?');">
                @csrf
                <button type="submit" class="btn btn-sm btn-danger float-end">
                    🧹 {{ __('general.Run_All_Cron_Jobs') }}
                </button>
            </form>
        </div>
        <div class="card-body">
            <form enctype="multipart/form-data" method="POST" action="{{ route('setting.update', $setting->id) }}">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-sm-12 mb-4">
                        <div class="bg-success p-2 text-dark bg-opacity-25 p-4">
                            <label class="form-label" for="runCronJobArtisanCommand">{{ __('general.Run_Cron_Job_Artisan_Command') }}</label><span><i class="btn bi bi-exclamation-circle" data-bs-toggle="popover" data-bs-placement="bottom" data-bs-content="{{ __('general.Run_Cron_Job_Artisan_Command_Info') }}"></i></span>
                            <div class="input-group mb-4">
                                <select class="form-select" name="cronjobartisancommand" id="runCronJobArtisanCommand" aria-label="runCronJobArtisanCommand" required>
                                    <option value="" selected>{{ __('general.Select') }}</option>
                                    @php
                                        $cronjobartisancommand2 = ['YES', 'NO'];
                                    @endphp
                                    @foreach ($cronjobartisancommand2 as $cronjobartisancommand1)
                                        <option value="{{ $cronjobartisancommand1 }}" {{ $setting->cronjobartisancommand === $cronjobartisancommand1 ? 'selected' : '' }}>
                                            {{ __('general.' .$cronjobartisancommand1) }}
                                        </option>
                                    @endforeach            
                                </select>
                                <button type="submit" class="btn btn-outline-success">{{ __('general.Save') }}</button>
                            </div>
                            <label class="form-label" for="runCronJobArtisanCommand">{{ __('Windows - Task Scheduler') }}</label><span><i class="btn bi bi-exclamation-circle" data-bs-toggle="popover" data-bs-placement="bottom" data-bs-content="{{ __('general.Run_Cron_Job_Artisan_Command_Windows_Info') }}"></i></span>
                            <!-- <input type="text" class="form-control mb-4" name="cronForLinux" value="{{ 'C:\wamp64\bin\php\your_php_version\php.exe C:\wamp64\www\inventory\artisan run:artisancommands >> C:\wamp64\www\inventory\storage\logs\cron.log 2>&1' }}" disabled> -->
                            <textarea class="form-control" name="cronForLinux" row="2" disabled>{{ 'C:\wamp64\bin\php\your_php_version\php.exe C:\wamp64\www\inventory\artisan run:artisancommands >> C:\wamp64\www\inventory\storage\logs\cron.log 2>&1' }}</textarea>
                            <label class="form-label" for="runCronJobArtisanCommand">{{ __('Linux - cPanel') }}</label>
                            <!-- <input type="text" class="form-control" name="cronForLinux" value="{{ 'cd /home2/yourdomain/yoursiteaddress && /usr/local/bin/ea-php82(or your_php_version) artisan run:artisancommands >> /tmp/cronArtisanCommands.log 2>&1' }}" disabled> -->
                            <textarea class="form-control" name="cronForLinux" row="2" disabled>{{ 'cd /home2/yourdomain/yoursiteaddress && /usr/local/bin/ea-php82(or your_php_version) artisan run:artisancommands >> /tmp/cronArtisanCommands.log 2>&1' }}</textarea>
                        </div>

                        <hr>

                        <div class="bg-success p-2 text-dark bg-opacity-25 p-4">
                            <label class="form-label" for="runCronJobUpdateClear">{{ __('general.Run_Cron_Job_Update_Clear') }}</label><br>
                            <label class="form-label" for="runCronJobArtisanCommand">{{ __('Windows - Task Scheduler') }}</label><span><i class="btn bi bi-exclamation-circle" data-bs-toggle="popover" data-bs-placement="bottom" data-bs-content="{{ __('general.Run_Cron_Job_Update_Clear_Windows_Info') }}"></i></span>
                            <!-- <input type="text" class="form-control mb-4" name="cronForLinux" value="{{ 'C:\wamp64\bin\php\your_php_version\php.exe C:\wamp64\www\inventory\artisan run:updatecleanup >> C:\wamp64\www\inventory\storage\logs\cron.log 2>&1' }}" disabled> -->
                            <textarea class="form-control" name="cronForLinux" row="2" disabled>{{ 'C:\wamp64\bin\php\your_php_version\php.exe C:\wamp64\www\inventory\artisan run:updatecleanup >> C:\wamp64\www\inventory\storage\logs\cron.log 2>&1' }}</textarea>
                            <label class="form-label" for="runCronJobArtisanCommand">{{ __('Linux - cPanel') }}</label>
                            <!-- <input type="text" class="form-control" name="cronForLinux" value="{{ 'cd /home2/yourdomain/yoursiteaddress && /usr/local/bin/ea-php82(or your_php_version) artisan run:updatecleanup >> /tmp/cronUpdateLogs.log 2>&1' }}" disabled> -->
                            <textarea class="form-control" name="cronForLinux" row="2" disabled>{{ 'cd /home2/yourdomain/yoursiteaddress && /usr/local/bin/ea-php82(or your_php_version) artisan run:updatecleanup >> /tmp/cronUpdateLogs.log 2>&1' }}</textarea>
                        </div>

                        <hr>

                        <div class="bg-success p-2 text-dark bg-opacity-25 p-4">
                            <label class="form-label" for="runCronJobEmailStockAlertCommand">{{ __('general.Run_Cron_Job_Email_Stock_Alert') }}</label><br>
                            <label class="form-label" for="runCronJobEmailStockAlertCommand">{{ __('Windows - Task Scheduler') }}</label><span><i class="btn bi bi-exclamation-circle" data-bs-toggle="popover" data-bs-placement="bottom" data-bs-content="{{ __('general.Run_Cron_Job_Email_Stock_Alert_Windows_Info') }}"></i></span>
                            <textarea class="form-control" name="cronForLinux" row="2" disabled>{{ 'C:\wamp64\bin\php\your_php_version\php.exe C:\wamp64\www\inventory\artisan check:stock-alerts >> C:\wamp64\www\inventory\storage\logs\cron.log 2>&1' }}</textarea>
                            <label class="form-label" for="runCronJobEmailStockAlertCommand">{{ __('Linux - cPanel') }}</label>
                            <textarea class="form-control" name="cronForLinux" row="2" disabled>{{ 'cd /home2/yourdomain/yoursiteaddress && /usr/local/bin/ea-php82(or your_php_version) artisan check:stock-alerts >> /tmp/cronEmailStockLogs.log 2>&1' }}</textarea>
                        </div>

                        <hr>

                        <div class="bg-warning p-2 text-dark bg-opacity-25 p-4">
                            <label class="form-label" for="runCronJobAll">{{ __('general.Run_All_Cron_Jobs') }}</label><br>
                            <label class="form-label" for="runCronJobAll">{{ __('Windows - Task Scheduler') }}</label><span><i class="btn bi bi-exclamation-circle" data-bs-toggle="popover" data-bs-placement="bottom" data-bs-content="{{ __('general.Run_Cron_Job_All_Windows_Info') }}"></i></span>
                            <textarea class="form-control" name="cronForLinux" row="2" disabled>{{ 'C:\wamp64\bin\php\your_php_version\php.exe C:\wamp64\www\inventory\artisan run:cron-job-all >> C:\wamp64\www\inventory\storage\logs\cron.log 2>&1' }}</textarea>
                            <label class="form-label" for="runCronJobAll">{{ __('Linux - cPanel') }}</label>
                            <textarea class="form-control" name="cronForLinux" row="2" disabled>{{ 'cd /home2/yourdomain/yoursiteaddress && /usr/local/bin/ea-php82(or your_php_version) artisan run:cron-job-all >> /tmp/cronJobsAllLogs.log 2>&1' }}</textarea>
                        </div>
                    </div>         
                </div>                
            </form>
        </div>
    </div>
</div>