<?php

use App\Models\Setting;
// class View
// {
//     protected $view;
//     protected $data;
//     protected $theme;

//     public function __construct($view, $data = [], $theme = null)
//     {
//         $this->view = $view;
//         $this->data = $data;
//         $this->theme = $theme ?: \Zems\Theme::get();
//     }

//     public function render()
//     {
//         extract($this->data);
//         $file = $this->resolveFile();
//         ob_start();
//         include $file;
//         return ob_get_clean();
//     }

//     protected function resolveFile()
//     {
//         $themeFile = \Zems\Theme::viewFile($this->view, $this->theme);
//         if (is_file($themeFile)) {
//             return $themeFile;
//         }

//         if (strpos($this->view, '/') === false) {
//             $appFile = "../App/Controllers/view/{$this->view}.php";
//             if (is_file($appFile)) {
//                 return $appFile;
//             }
//         }

//         $appView = str_replace('Controllers/view', 'Controllers/view', $this->view);
//         return "../App/{$appView}.php";
//     }

//     public function __toString()
//     {
//         return $this->render();
//     }
// }

function content($view, $data = [], $theme = null)
{
    $viewFile = new View($view, $data, $theme);
    $setting = Setting::select('setting_value')->where('setting_key','=','active_theme')->first();
    $theme = $setting['setting_value'];
    $content_file = dirname(__DIR__)."/themes/".$theme."/".$view.".php";
    // echo $content_file;
    if (!is_file($content_file)) {
        throw new RuntimeException("View file not found: " . $content_file);
    }
    require $content_file;
    // echo $viewFile;
}
function view($view, $data = [], $theme = null)
{
    // $viewFile = new View($view, $data, $theme);
    $setting = Setting::select('setting_value')->where('setting_key','=','active_theme')->first();
    $theme = $setting['setting_value'] ?? 'default';
    
    $theme_dir =  dirname(__DIR__)."/themes/";
    $layout = $theme_dir."layout.php";
    $current_theme = $theme_dir.$theme;
    if (!is_dir($current_theme)) {
        $current_theme = $theme_dir."default";
    }
    if(file_exists($current_theme."/layout.php")){
        $layout = $current_theme."/layout.php";
    } 
    // echo $view;
    $split_theme = explode("/",$view);
   
    if(count($split_theme) > 1 && file_exists($current_theme."/".$split_theme[0]."/layout.php")){
        $layout = $current_theme."/".$split_theme[0]."/layout.php";
    } 
    $viewFile = $current_theme."/".$view.".php"; 
    if (!is_file($viewFile)) {
        throw new RuntimeException("View file not found: " . $viewFile);
    }
    ob_start();
    try {
        require $viewFile;
        $content = ob_get_clean();
    } catch (Throwable $e) {
        ob_end_clean();
        throw $e;
    }
    require $layout;
}

function asset($view, $theme = null)
{
    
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