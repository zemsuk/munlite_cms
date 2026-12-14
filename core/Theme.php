<?php
// namespace Zems;

use App\Models\Setting;

// class Theme
// {
//     protected static $active = 'default';
//     protected static $base = null;

//     public static function init()
//     {
//         if (self::$base === null) {
//             self::$base = dirname(__DIR__) . '/themes';
//             if (defined('APP_THEME') && APP_THEME !== '') {
//                 self::$active = APP_THEME;
//             }
//             $setting = Setting::select('setting_value')->where('setting_key','=','active_theme')->first();
//             $theme = $setting['setting_value'];
//             // $viewFile = dirname(__DIR__)."/themes/".$theme."/".$view.".php";
//             $theme_dir =  dirname(__DIR__)."/themes/";
//             // $layout = $theme_dir."layout.php";
//             $current_theme = $theme_dir.$theme;
//             echo $current_theme."<br>";
//             self::$active = $theme;
//             var_dump(self::$active);
//         }
//     }

//     public static function set($name)
//     {
//         self::$active = $name;
//     }

//     public static function get()
//     {
//         return self::$active;
//     }

//     public static function path($name = null)
//     {
//         self::init();
//         return self::$base . '/' . ($name ?: self::$active);
//     }

//     public static function viewFile($view, $theme = null)
//     {
//         return self::path($theme) . '/views/' . $view . '.php';
//     }

//     public static function exists($view, $theme = null)
//     {
//         return is_file(self::viewFile($view, $theme));
//     }
//    
// }

function asset($view, $theme = null)
{
    // Determine active theme dynamically from settings, fallback to 'default'
    if ($theme === null) {
        try {
            $setting = Setting::select('setting_value')->where('setting_key', '=', 'active_theme')->first();
            $theme = $setting['setting_value'] ?? 'default';
        } catch (\Throwable $e) {
            $theme = 'default';
        }
        if (empty($theme)) {
            $theme = 'default';
        }
    }

    $theme_dir = dirname(__DIR__) . "/themes/";
    if (!is_dir($theme_dir . $theme)) {
        $theme = 'default';
    }

    return "/assets?theme=" . urlencode($theme) . "&file=" . urlencode($view);
}
