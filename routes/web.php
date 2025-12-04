<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LanguagesController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\CompaniesController;
use App\Http\Controllers\GroupsController;
use App\Http\Controllers\ItemsController;
use App\Http\Controllers\ItemLocationsController;
use App\Http\Controllers\LabelsController;
use App\Http\Controllers\PrintLabelsController;
use App\Http\Controllers\UnitsController;
use App\Http\Controllers\UnitMeasuresController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\UserActionsController;
use App\Http\Controllers\EmailLogsController;
use App\Http\Controllers\InstallationsController;

/*Route::get('/', function () {
    return view('home');
});*/

// Route::post('/locale', LanguagesController::class)->name('language.switch');
Route::post('/language-switch', [LanguagesController::class, 'languageSwitch'])->name('language.switch');
Route::get('/applogo/{file}', 'App\Http\Controllers\FilesController@getLogo')->name('appLogo');

//Installation
/*Route::get('/install/already', [InstallationsController::class, 'alreadyInstalled'])->name('install.already');
Route::get('/install', [InstallationsController::class, 'welcome']);
Route::get('/install/step', [InstallationsController::class, 'step']);
Route::get('/install/step1', [InstallationsController::class, 'step1']);
Route::post('/install/step1', [InstallationsController::class, 'saveStep1']);
Route::get('/install/step2', [InstallationsController::class, 'step2']);
Route::post('/install/step3', [InstallationsController::class, 'runMigration']);*/

Route::prefix('install')->group(function() {
    Route::get('/', [InstallationsController::class, 'welcome'])->name('install.welcome');
    Route::get('/step', [InstallationsController::class, 'step'])->name('install.step');
    Route::get('/step1', [InstallationsController::class, 'step1'])->name('install.step1');
    Route::post('/saveStep1', [InstallationsController::class, 'saveStep1'])->name('install.saveStep1');
    Route::get('/step2', [InstallationsController::class, 'step2'])->name('install.step2');
    Route::post('/runMigration', [InstallationsController::class, 'runMigration'])->name('install.runMigration');
    Route::get('/done', [InstallationsController::class, 'step3'])->name('install.step3');
});

Auth::routes();

Route::middleware('auth')->group(function () {
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    //Route::post('/language-switch', [LanguagesController::class, 'languageSwitch'])->name('language.switch');

    Route::get('/documentation', function () { return view('documentation');});
    Route::get('/description', function () { return view('description');});

    //Home
    Route::post('updateuserprofile', [HomeController::class, 'updateUserProfile'])->name('updateUserProfile');

    //Users
    Route::resource('user', 'App\Http\Controllers\UsersController');
    Route::post('user_mass_destroy', [UsersController::class, 'massDestroy'])->name('user.mass_destroy');

    //Settings
    Route::resource('setting', 'App\Http\Controllers\SettingsController');
    Route::get('/license-check', [App\Http\Controllers\SettingsController::class, 'licenseCheck'])->name('license.check'); // For some reason license/check is not working
    Route::post('/update/import', [App\Http\Controllers\SettingsController::class, 'importUpdate'])->name('update.import');
    Route::get('/update/logs', [App\Http\Controllers\SettingsController::class, 'showUpdateLogs'])->name('update.logs');
    Route::post('/run-cronjob-all', [\App\Http\Controllers\SettingsController::class, 'runCronJobsAll'])->name('update.cronjoball');
    Route::get('/update/download', [\App\Http\Controllers\SettingsController::class, 'downloadZip'])->name('update.download');

    //Company
    Route::resource('company', 'App\Http\Controllers\CompaniesController');

    //Item
    Route::resource('item', 'App\Http\Controllers\ItemsController');
    //Route::get('/getItemDetails/{id}', 'App\Http\Controllers\ItemsController@getItemDetails');
    Route::get('/getitemdetails/{id}', [ItemsController::class, 'getItemDetails']);
    Route::post('newproducer', [ItemsController::class, 'itemProducerStore'])->name('itemProducer.store');
    Route::post('newlocation', [ItemsController::class, 'itemLocationStore'])->name('itemLocation.store');
    Route::post('newgroup', [ItemsController::class, 'itemGroupStore'])->name('itemGroup.store');
    Route::post('newunit', [ItemsController::class, 'itemUnitStore'])->name('itemUnit.store');
    Route::post('newunitmeasure', [ItemsController::class, 'itemUnitMeasureStore'])->name('itemUnitMeasure.store');
    Route::get('/item/{id}/copy', [ItemsController::class, 'copyItem'])->name('item.copy');
    Route::post('/items/import', [ItemsController::class, 'importItems'])->name('items.import');
    Route::get('/items/template', [ItemsController::class, 'downloadTemplate'])->name('items.template');
    Route::get('/itemSelection', [ItemsController::class, 'indexSelection'])->name('item.indexSelection');
    Route::get('/itemFilterTop/{filterTop}', [ItemsController::class, 'indexFilterTop'])->name('item.indexFilterTop');

    //ItemLocation
    Route::resource('itemlocation', 'App\Http\Controllers\ItemLocationsController');
    Route::get('/itemlocation/{id}/copy', [ItemLocationsController::class, 'copyLocation'])->name('itemlocation.copy');

    //Group
    Route::resource('group', 'App\Http\Controllers\GroupsController');
    Route::get('/group/{id}/copy', [GroupsController::class, 'copyGroup'])->name('group.copy');

    //Unit
    Route::resource('unit', 'App\Http\Controllers\UnitsController');
    Route::get('/unit/{id}/copy', [UnitsController::class, 'copyUnit'])->name('unit.copy');

    //UnitMeasure
    Route::resource('unitmeasure', 'App\Http\Controllers\UnitMeasuresController');
    Route::get('/unitmeasure/{id}/copy', [UnitMeasuresController::class, 'copyUnitMeasure'])->name('unitmeasure.copy');

    //Label
    Route::resource('label', 'App\Http\Controllers\LabelsController');
    Route::get('/label/{id}/copy', [LabelsController::class, 'copyLabel'])->name('label.copy');

    //PrintLabel
    Route::resource('printlabel', 'App\Http\Controllers\PrintLabelsController');
    Route::get('/printlabel/{id}/copy', [PrintLabelsController::class, 'copyPrintLabel'])->name('printlabel.copy');
    Route::get('/items', [PrintLabelsController::class, 'getItems']);
    Route::get('/labels', [PrintLabelsController::class, 'getLabels']);
    Route::post('/saveLabelConfig', [PrintLabelsController::class, 'saveLabelConfig'])->name('saveLabelConfig');
    Route::get('/printlabel/{id}/export', [PrintLabelsController::class, 'exportToPDF'])->name('printlabel.export');

    //UserAction
    Route::resource('useraction', 'App\Http\Controllers\UserActionsController');
    Route::post('useraction_mass_destroy', ['uses' => 'App\Http\Controllers\UserActionsController@massDestroy', 'as' => 'useraction.mass_destroy']);
    Route::get('useraction_deleteall', [UserActionsController::class, 'DeleteAll'])->name('useraction.DeleteAll');

    //Email Log
    Route::resource('emaillog', 'App\Http\Controllers\EmailLogsController');
    Route::get('emaillog_deleteall', [EmailLogsController::class, 'DeleteAll'])->name('emaillog.DeleteAll');
    Route::get('cronjoball', function () {
        if (Auth::user()->role_id == 1) {
            Artisan::call('run:updatecleanup');
            Artisan::call('run:artisancommands');
            Artisan::call('check:stock-alerts');
            return redirect()->back()->with('success', __('general.Completed_With_Success'));
        }else{
            return redirect()->back()->with('error', __('general.This_ommand_Is_Prohibited'));
        }
    })->middleware(['auth', 'verified'])->name('cronjoball');
    Route::get('emailstockalert', function () {
        if (Auth::user()->role_id == 1) {
            Artisan::call('check:stock-alerts'); // Run the command
            // Auth::guard('web')->logout(); // Uncomment this if you want the user to log out after running the command manually
            return redirect()->back()->with('success', __('general.Completed_With_Success'));
        }else{
            return redirect()->back()->with('error', __('general.This_ommand_Is_Prohibited'));
        }
    })->middleware(['auth', 'verified'])->name('emailstockalert');

    //Setting-Commands
    Route::post('cacheclear', function () {
        if (Auth::user()->role_id == 1) {
            Artisan::call('cache:clear');
            Artisan::call('cache:forget available_locales');
            return redirect()->back()->with('success', __('general.Completed_With_Success'));
        }else{
            return redirect()->back()->with('error', __('general.This_ommand_Is_Prohibited'));
        }
    })->name('cacheclear');
    Route::post('configclear', function () {
        if (Auth::user()->role_id == 1) {
            Artisan::call('config:clear');
            return redirect()->back()->with('success', __('general.Completed_With_Success'));
        }else{
            return redirect()->back()->with('error', __('general.This_ommand_Is_Prohibited'));
        }
    })->middleware(['auth', 'verified'])->name('configclear');
    Route::post('viewclear', function () {
        if (Auth::user()->role_id == 1) {
            Artisan::call('view:clear');
            return redirect()->back()->with('success', __('general.Completed_With_Success'));
        }else{
            return redirect()->back()->with('error', __('general.This_ommand_Is_Prohibited'));
        }
    })->middleware(['auth', 'verified'])->name('viewclear');
    Route::post('composer-dump-autoload', function () {
        if (Auth::user()->role_id == 1) {
            shell_exec('composer dump-autoload');
            return redirect()->back()->with('success', __('general.Completed_With_Success'));
        }else{
            return redirect()->back()->with('error', __('general.This_ommand_Is_Prohibited'));
        }
    })->middleware(['auth', 'verified'])->name('composer-dump-autoload');
    Route::post('routeclear', function () {
        if (Auth::user()->role_id == 1) {
            Artisan::call('route:clear');
            return redirect()->back()->with('success', __('general.Completed_With_Success'));
        }else{
            return redirect()->back()->with('error', __('general.This_ommand_Is_Prohibited'));
        }
    })->middleware(['auth', 'verified'])->name('routeclear');
    Route::post('keygenerate', function () {
        if (Auth::user()->role_id == 1) {
            Artisan::call('key:generate');
            Auth::guard('web')->logout();
            return redirect('/');
        }else{
            return redirect()->back()->with('error', __('general.This_ommand_Is_Prohibited'));
        }
    })->middleware(['auth', 'verified'])->name('keygenerate');

});