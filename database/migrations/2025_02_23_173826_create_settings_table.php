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
            $table->longText('menustylesheetshow');
            $table->longText('menustylesheetnotshow');
            $table->string('created_by', 4);
            $table->string('updated_by', 4)->nullable();
            $table->timestamps();
        });

        // Insert some stuff
        DB::table('settings')->insert(
            array(
                'appname' => 'Project Management System',
                'license' => '0',
                'licenseserverpath' => 'http://pms.allinsidemarket.eu',
                'imgheight' => '40',
                'imgwidth' => '90',
                'sitepath' => 'https://localhost.com',
                'cron_email' => 'inventory@localhost.com',
                'showdoc' => 'YES',
                'showdescr' => 'YES',
                'timezone' => 'UTC',
                'cronjobartisancommand' => 'NO',
                'appversion' => '2.1.0',
                'menustylesheetshowstatus' => 'Enabled',
                'menustylesheetshow' => '<style type="text/css">
                @media (min-width: 768px) {
                #sidebar-nav {
                    width: 200px;
                    transition: width 0.5s cubic-bezier(0.25, 1, 0.5, 1), opacity 0.3s ease-in-out;
                    opacity: 1;
                    overflow: hidden;
                }

                /* Full width for larger screens */
                @media (min-width: 768px) {
                    #sidebar-nav {
                        width: 200px; /* Wide sidebar */
                        display: block !important; /* Always visible */
                        opacity: 1;
                    }

                    #sidebar-nav.collapse:not(.show) {
                        width: 200px; /* Prevent hiding on large screens */
                        overflow: visible;
                        opacity: 1;
                    }
                }</style>',
                'menustylesheetnotshow' => '<style type="text/css">\n
                #sidebar-nav {
                    width: 200px;
                    transition: width 0.5s cubic-bezier(0.25, 1, 0.5, 1), opacity 0.3s ease-in-out;
                    opacity: 1;
                    overflow: hidden;
                }

                /* Full width for larger screens */
                @media (min-width: 768px) {
                    #sidebar-nav {
                        width: 200px; /* Wide sidebar */
                        /*display: block !important;*/ /* Always visible */
                        opacity: 1;
                    }

                    #sidebar-nav.collapse:not(.show) {
                        width: 200px; /* Prevent hiding on large screens */
                        overflow: visible;
                        opacity: 1;
                    }
                }</style>',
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
