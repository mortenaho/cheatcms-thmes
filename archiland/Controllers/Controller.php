<?php

namespace App\Themes\archiland\Controllers;

use App\Models\Post;
use App\Repositories\SettingRepository;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    protected $lang;
    protected $locale;

    public function __construct()
    {

        $locale=explode('/',\request()->url());

        if(count($locale)>=4) {
            $locale= $locale[3];
            App::setLocale($locale);
        }
        else{
            $locale="fa";
            App::setLocale($locale);
        }

        $this->lang = $locale;
        $menu = DB::table("menu")
            ->where("language", "=", "$this->lang")
            ->where("status", "=", "1")
            ->orderBy("ordering", "asc")->get();

        $contact_infos = Post::with("post_meta")
            ->where("post_type", "=", "contact_info")
            ->where("status", "=", "1")
            ->where("language", "$this->lang")
            ->orderBy("ordering", "asc")->get();

        $contact_info = $contact_infos->first();

        $lang = app()->getLocale();
        if (!cache()->has("all_" . $lang)) {
            $setting = new SettingRepository();
            $model = $setting->getSetting($this->lang);
            siteSetting("all_" . $lang, $model);
        }

        $site = (object)siteSetting("all_" . $lang);
        $plugin = Cache::get("site_plugin");
        $cart = Session()->get('cart');

        $dir = config("app.siteLang.{$lang}.dir") == "rtl" ? "rtl" : "ltr";
        view()->share(compact('menu', 'site', 'contact_info', 'contact_infos', 'plugin', 'locale', 'cart', 'dir'));
    }

}
