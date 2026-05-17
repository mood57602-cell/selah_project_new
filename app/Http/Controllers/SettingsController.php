<?php

namespace App\Http\Controllers;

/**
 * Bridge controller to maintain backward-compatible class name
 * Some parts of the app reference `SettingsController` (plural),
 * while the actual controller file is `SettingController` (singular).
 */
class SettingsController extends SettingController
{
    // Intentionally empty — inherits all behavior from SettingController
}
