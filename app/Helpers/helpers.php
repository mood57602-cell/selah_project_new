<?php

if (! function_exists('rand_color')) {
    function rand_color()
    {
        $colors = [
            '#6366f1', '#8b5cf6', '#d946ef', '#ec4899',
            '#f43f5e', '#ef4444', '#f97316', '#f59e0b',
            '#10b981', '#14b8a6', '#06b6d4', '#0ea5e9',
            '#3b82f6', '#6366f1', '#8b5cf6', '#d946ef'
        ];
        return $colors[array_rand($colors)];
    }
}
