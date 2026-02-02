<?php

if (!function_exists('setting')) {
    /**
     * Helper function untuk mengakses setting
     *
     * @param string|null $key
     * @param mixed $default
     * @return mixed
     */
    function setting($key = null, $default = null)
    {
        if (is_null($key)) {
            return app('settings');
        }

        return app('settings')->get($key, $default);
    }
}
