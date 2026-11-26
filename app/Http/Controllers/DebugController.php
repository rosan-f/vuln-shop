<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DebugController extends Controller
{
    /**
     * .env leak - exposes all environment variables.
     */
    public function env()
    {
        $envContent = file_get_contents(base_path('.env'));
        return view('debug.env', compact('envContent'));
    }

    /**
     * phpinfo() - exposes full PHP configuration.
     */
    public function phpinfo()
    {
        phpinfo();
        exit;
    }

    /**
     * Application logs without authentication.
     */
    public function logs()
    {
        $logFile = storage_path('logs/laravel.log');
        $logContent = '';
        if (file_exists($logFile)) {
            $logContent = file_get_contents($logFile);
        } else {
            $logContent = 'No log file found.';
        }
        return view('debug.logs', compact('logContent'));
    }

    /**
     * Dependency versions - shows vulnerable component info.
     */
    public function about()
    {
        $dependencies = [
            ['name' => 'Laravel Framework', 'version' => '10.x', 'cve' => '-'],
            ['name' => 'PHP', 'version' => phpversion(), 'cve' => '-'],
            ['name' => 'guzzlehttp/guzzle', 'version' => '7.4.0', 'cve' => 'CVE-2022-29248, CVE-2022-31042, CVE-2022-31043'],
            ['name' => 'phpmailer/phpmailer', 'version' => '6.5.0', 'cve' => 'CVE-2021-3603'],
            ['name' => 'jQuery', 'version' => '1.12.4', 'cve' => 'CVE-2020-11022, CVE-2020-11023, CVE-2015-9251'],
            ['name' => 'Bootstrap', 'version' => '3.3.7 / 5.3.0', 'cve' => 'CVE-2019-8331, CVE-2018-14041'],
            ['name' => 'MySQL', 'version' => '8.0', 'cve' => '-'],
        ];

        return view('debug.about', compact('dependencies'));
    }
}
