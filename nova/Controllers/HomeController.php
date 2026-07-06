<?php

namespace App\Themes\nova\Controllers;

use App\Http\Requests\HomeContactUsRequest;
use App\Models\Post;
use App\Models\Slider;
use App\Repositories\ContactUsRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Log;

class HomeController extends MController
{
    public function index($locale = 'fa')
    {
        $title = 'صفحه اصلی';

        $sliders = Slider::where('status', '1')
            ->where('language', $this->lang)
            ->get();

        $about = DB::table('post')
            ->where('post_type', 'about_us')
            ->where('language', $this->lang)
            ->where('status', '1')
            ->first();

        $lastPosts = DB::table('post')
            ->where('post_type', 'post')
            ->where('language', $this->lang)
            ->where('status', '1')
            ->orderByDesc('created_at')
            ->limit(6)
            ->get();

        $services = DB::table('post')
            ->where('post_type', 'service')
            ->where('language', $this->lang)
            ->where('status', '1')
            ->orderBy('ordering', 'asc')
            ->limit(6)
            ->get();

        return view('home::index.index', compact('title', 'sliders', 'about', 'lastPosts', 'services', 'locale'));
    }

    public function contactUs($locale = 'fa')
    {
        $title = 'تماس با ما';
        $contact = Post::with('post_meta')
            ->where('post_type', 'contact_info')
            ->where('language', $this->lang)
            ->first();

        return view('home::contact_us.index', compact('title', 'contact', 'locale'));
    }

    public function aboutUs($locale = 'fa')
    {
        $title = 'درباره ما';
        $about = Post::with('post_meta')
            ->where('post_type', 'about_us')
            ->where('language', $this->lang)
            ->first();

        return view('home::about_us.index', compact('title', 'about', 'locale'));
    }

    public function contactSendMessage(HomeContactUsRequest $request)
    {
        try {
            $request->merge([
                'ip' => $request->ip(),
                'is_show' => 0,
                'status' => 0,
                'language' => Lang::getLocale(),
            ]);

            $repo = new ContactUsRepository();
            $res = $repo->insert($request->only($repo->getFillable()));

            return response()->json(['status' => $res > 0 ? 'true' : 'false'], 200);
        } catch (\Exception $exp) {
            Log::error($exp->getMessage(), ['line' => $exp->getLine()]);

            return response()->json(['status' => 'false'], 500);
        }
    }
}
