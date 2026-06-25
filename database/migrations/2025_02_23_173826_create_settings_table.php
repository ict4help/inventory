<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('appname', 50);
            $table->string('license', 100);
            $table->string('licenseserverpath', 100);
            $table->string('imgheight', 5);
            $table->string('imgwidth', 5);
            $table->string('sitepath', 100);
            $table->string('cron_email', 45);
            $table->string('showdoc', 3);
            $table->string('showdescr', 3);
            $table->string('timezone', 45);
            $table->string('cronjobartisancommand', 3);
            $table->string('appversion', 45);
            $table->string('menustylesheetshowstatus', 8);
            $table->unsignedInteger('created_by');
            $table->unsignedInteger('updated_by')->nullable();
            $table->timestamps();
        });

        // Insert some stuff
        DB::table('settings')->insert(
            array(
                'appname' => 'Inventory',
                'license' => '0',
                'licenseserverpath' => 'http://pms.allinsidemarket.eu',
                'imgheight' => '150',
                'imgwidth' => '150',
                'sitepath' => 'https://localhost.com',
                'cron_email' => 'inventory@localhost.com',
                'showdoc' => 'YES',
                'showdescr' => 'YES',
                'timezone' => 'UTC',
                'cronjobartisancommand' => 'NO',
                'appversion' => '2.1.0',
                'menustylesheetshowstatus' => 'Enabled',
                'created_by' => '1',
                'created_at' => Now()
            )
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Schema::dropIfExists('settings');
    }
};
