<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class SettingController extends Controller
{
    public function index()
    {
        $settings = [
            'system_name'   => 'Security Hub',
            'version'       => '1.0.0',
            'contact_email' => 'admin@securityhub.com',
            'timezone'      => 'Asia/Manila',
            'environment'   => config('app.env'),
            'php_version'   => PHP_VERSION,
            'laravel_version' => app()->version(),
        ];

        return view('admin.settings.index', compact('settings'));
    }
}