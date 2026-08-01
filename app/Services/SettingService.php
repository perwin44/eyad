<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class SettingService {
    public function getSettings()
    {
        return Cache::remember('settings', 3600, function () {
            return Setting::query()->first();
        });
    }

    // public function setSettings(): void
    // {
    //     config()->set('settings', $this->getSettings());
    // }

    public function clearCachedSettings(): void
    {
        Cache::forget('settings');
    }


}