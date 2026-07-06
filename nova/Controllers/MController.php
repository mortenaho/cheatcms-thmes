<?php

namespace App\Themes\nova\Controllers;

use App\Models\Post;
use App\Repositories\SettingRepository;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class MController extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    protected string $lang;

    protected string $locale;

    protected string $dir;

    public function __construct()
    {
        $segments = explode('/', trim(request()->path(), '/'));
        $locale = $segments[0] ?? 'fa';

        if (! in_array($locale, ['fa', 'en', 'ar'], true)) {
            $locale = 'fa';
        }

        App::setLocale($locale);

        $this->lang = $locale;
        $this->locale = $locale;
        $this->dir = config("app.siteLang.{$locale}.dir") === 'rtl' ? 'rtl' : 'ltr';

        $menu = DB::table('menu')
            ->where('language', $this->lang)
            ->where('status', '1')
            ->orderBy('ordering', 'asc')
            ->get();

        $contact_info = Post::with('post_meta')
            ->where('post_type', 'contact_info')
            ->where('status', '1')
            ->where('language', $this->lang)
            ->first();

        $cacheKey = 'all_'.$this->lang;

        if (! cache()->has($cacheKey)) {
            $setting = new SettingRepository();
            siteSetting($cacheKey, $setting->getSetting($this->lang));
        }

        $site = (object) siteSetting($cacheKey);
        $plugin = Cache::get('site_plugin');

        view()->share(compact('menu', 'site', 'contact_info', 'plugin', 'locale'));
        view()->share('dir', $this->dir);
    }
}
