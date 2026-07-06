<?php

namespace App\Themes\archiland\Controllers;


use App\Http\Requests\HomeContactUsRequest;
use App\Models\Category;
use App\Models\ContactUs;
use App\Models\Post;
use App\Models\Slider;
use App\Repositories\ContactUsRepository;
use App\Repositories\UserRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Psr\SimpleCache\InvalidArgumentException;


/**
 * Created by PhpStorm.
 * User: mortenaho
 * Date: 6/28/2019
 * Time: 12:51 AM
 */
class HomeController extends Controller
{

    /**
     * @throws InvalidArgumentException
     */
    public function index($locale = "fa")
    {
        try {

            // App::setLocale($locale);

//        if (cache()->has("home_" . $locale)) {
//            $view = cache()->get("home_" . $locale);
//        } else {
            $sliders = Slider::where("status", "1")->where("language", "=", "$locale")->get();
            $messages = ContactUs::where("status", "1")->get();
            $about = DB::table("post")
                ->where("post_type", "=", "about_us")
                ->where("language", "=", "$locale")->first();

            $customer = DB::table("post")
                ->where("status", "=", 1)
                ->where("language", "=", "$locale")
                ->where("post_type", "=", "customer")
                ->orderBy("ordering", "asc")->get();

            $agencies = DB::table("post")
                ->where("status", "=", 1)
                ->where("language", "=", "$locale")
                ->where("post_type", "=", "agency")
                ->orderBy("ordering", "asc")->get();

            $last_post = DB::table("post")
                ->where("post_type", "=", "post")
                ->where("status", "=", 1)
                ->where("language", "=", "$locale")
                ->orderBy("created_at", "desc")->limit(3)->get();

            $customer_tel = DB::table("contact_us")
                ->where("language", "=", "$locale")
                ->where("is_show", "=", "1")
                ->orderBy("created_at", "desc")->limit(5)->get();

            $galleries = DB::table("post")
                ->where("post_type", "=", "gallery")
                ->where("language", "=", "$locale")
                ->where("status", "=", 1)
                ->where("parent", " = ", null)
                ->orderBy("created_at", "desc")->limit(5)->get();

            $portfolio = Category::with(["posts" => function ($query) {
                $query->where("featured", "1");
            }])
                ->where("type", "=", "portfolio")
                ->where("status", "=", "1")
                ->where("language", "=", "$locale")
                ->get();
            $view = view("home::index.index", compact('sliders', 'about', 'customer',
                'agencies', 'last_post', 'galleries', 'portfolio', 'customer_tel', 'messages', 'locale'))->render();
            cache()->put("home_" . $locale, $view);
//        }
            return $view;
        } catch (\Exception $exp) {
            dd($exp);
            Log::error($exp->getMessage(), ["code" => $exp->getCode(), "line" => $exp->getLine()]);
            return abort(404, Message404Search);
        }
    }

    public function about($locale)
    {
        try {
            App::setLocale($locale);
            $posts = null;
            return view(themeView('main.about'), compact('posts'));
        } catch (\Exception $exp) {
            Log::error($exp->getMessage(), ["code" => $exp->getCode(), "line" => $exp->getLine()]);
            return abort(404, Message404Search);
        }
    }

    public
    function setLocale($lang)
    {
        try {
            app()->setLocale("$lang");
            changeEnv(["APP_LOCALE" => "$lang"]);
            return redirect(url()->previous());
        } catch (\Exception $exp) {
            Log::error($exp->getMessage(), ["code" => $exp->getCode(), "line" => $exp->getLine()]);
            return abort(404, Message404Search);
        }
    }

    public
    function contactUs($locale)
    {
        try {
            App::setLocale($locale);
            $contact_info = Post::with("post_meta")
                ->where("post_type", "=", "contact_info")
                ->where("language", "=", $locale)
                ->first();
            return \view("home::contact_us.index", compact('contact_info'));
        } catch (\Exception $exp) {
            Log::error($exp->getMessage(), ["code" => $exp->getCode(), "line" => $exp->getLine()]);
            return abort(404, Message404Search);
        }
    }

    public
    function contactSendMessage(HomeContactUsRequest $request): JsonResponse
    {
        try {
            $request->request->add(["ip", $request->ip()]);
            $request->request->add(["is_show", 0]);
            $request->request->add(["status", 0]);
            $request->request->add(["language", Lang::getLocale()]);


            $contactURepo = new ContactUsRepository();
            $res = $contactURepo->insert($request->only($contactURepo->getFillable()));
            if ($res > 0) {
                return \response()->json(["status" => "true"], 200);
            } else {
                return \response()->json(["status" => "false"], 200);
            }
        } catch (\Exception $exp) {
            Log::error($exp->getMessage(), ["code" => $exp->getCode(), "line" => $exp->getLine()]);
            return \response()->json(["status" => "false"], 500);
        }
    }

    public
    function aboutUs($locale)
    {
        try {
            App::setLocale($locale);
            $about = Post::with("post_meta")->where("post_type", "about_us")
                ->where("language", "=", $locale)
                ->first();
            $services = Post::with("post_meta")
                ->where("post_type", "service")
                ->where("language", "=", $locale)
                ->get();
            return \view("home::about_us.index", compact('about', 'services'));
        } catch (\Exception $exp) {
            Log::error($exp->getMessage(), ["code" => $exp->getCode(), "line" => $exp->getLine()]);
            return abort(404, Message404Search);
        }
    }

    public
    function service($locale)
    {
        try {
            App::setLocale($locale);
            $services = Post::with("post_meta")->where("post_type", "service")
                ->where("language", Lang::getLocale())
                ->get();
            return \view("home::service.index", compact('services'));
        } catch (\Exception $exp) {
            Log::error($exp->getMessage(), ["code" => $exp->getCode(), "line" => $exp->getLine()]);
            return abort(404, Message404Search);
        }
    }

    public
    function agency($locale)
    {
        try {
            App::setLocale($locale);
            $agencies = Post::with("post_meta")->where("post_type", "agency")
                ->where("language", Lang::getLocale())
                ->get();
            return \view("home::agency.index", compact('agencies'));
        } catch (\Exception $exp) {
            Log::error($exp->getMessage(), ["code" => $exp->getCode(), "line" => $exp->getLine()]);
            return abort(404, Message404Search);
        }
    }

    public
    function training($locale)
    {
        try {
            App::setLocale($locale);
            $training = Post::with('category', "post_meta")->where("post_type", "training")
                ->where("language", Lang::getLocale())
                ->orderBy("created_at", "desc")
                ->paginate(8);
            $categories = Category::where("type", "training")->where("status", "1")->get();
            return \view("home::training.index", compact('training', 'categories'));
        } catch (\Exception $exp) {
            Log::error($exp->getMessage(), ["code" => $exp->getCode(), "line" => $exp->getLine()]);
            return abort(404, Message404Search);
        }
    }

//    public
//    function posts($locale)
//    {
//        try {
//            App::setLocale($locale);
//            $services = Post::with("post_meta")->where("post_type", "service")
//                ->where("language", "=",$locale)
//                ->get();
//            return \view("home::post.index", compact('services'));
//        } catch (\Exception $exp) {
//            Log::error($exp->getMessage(), ["code" => $exp->getCode(), "line" => $exp->getLine()]);
//            return abort(404, Message404Search);
//        }
//    }

    public function posts($locale)
    {
        try {
            App::setLocale($locale);
            $posts = Post::with("post_meta")
                ->where("post_type", "=", "post")
                ->where("language", "=", "$locale")
                ->orderBy("created_at", "desc")
                ->paginate(8);
            $title = trans()->get("home.posts");
            $include_page = "posts";
            $categories = Category::where("type", "post")
                ->where("language", "=", "$locale")
                ->where("status", "1")->get();
            return view("home::post.index", compact('title', 'include_page', 'posts', 'categories'));
        } catch (\Exception $exception) {
            Log::error($exception->getMessage(), ["code" => $exception->getCode(), "line" => $exception->getLine()]);
            return abort(404, Message404Search);
        }
    }

    public function certificate($locale)
    {
        $certificate = DB::table("post")
            ->where("post_type", "=", "certificate")
            ->where("language", "=", "$locale")
            ->where("status", "=", 1)
            ->orderBy("created_at", "desc")
            ->get();
        return view("home::certificate.index", compact("certificate"));
    }

    public
    function galleries($locale, $parent = 0)
    {
        try {
            App::setLocale($locale);
            $galleries = Post::with("post_meta")->where("post_type", "gallery")
                ->where("language", "=", $locale)
                ->where("parent", "=", $parent)
                ->get();

            return view("home::gallery.index", compact("galleries"));
        } catch (\Exception $exp) {
            Log::error($exp->getMessage(), ["code" => $exp->getCode(), "line" => $exp->getLine()]);
            return abort(404, Message404Search);
        }

    }

    public
    function login($locale)
    {
        try {
            if (Auth::check()) {
                return redirect("/");
            } else {
                App::setLocale($locale);
                $title = "ورود / ثبت نام";
                return view("home::login.index", compact('title'));
            }

        } catch (\Exception $exception) {
            Log::error($exception->getMessage(), ["code" => $exception->getCode(), "line" => $exception->getLine()]);
            return abort(404, Message404Search);
        }
    }

    public
    function shop($locale)
    {
        try {
            App::setLocale($locale);
            $posts = Post::with("post_meta")
                ->where("post_type", "=", "product")
                ->orderBy("created_at", "desc")
                ->paginate(20);
            $title = "فروشگاه";
            $include_page = "products";
            $categories = Category::where("type", "product")->where("status", "1")->get();
            return view("home::shop.index", compact('title', 'include_page', 'posts', 'categories'));
        } catch (\Exception $exception) {
            Log::error($exception->getMessage(), ["code" => $exception->getCode(), "line" => $exception->getLine()]);
            return abort(404, Message404Search);
        }
    }

    public
    function cart($locale)
    {
        try {
            App::setLocale($locale);
            $posts = Post::with("post_meta")
                ->where("post_type", "=", "product")
                ->orderBy("created_at", "desc")
                ->paginate(20);
            $cart = Session()->get('cart');
            $title = "فروشگاه";
            $include_page = "products";
            $categories = Category::where("type", "product")->where("status", "1")->get();
            return view("home::shop.cart", compact('title', 'include_page', 'posts', 'cart', 'categories'));
        } catch (\Exception $exception) {
            Log::error($exception->getMessage(), ["code" => $exception->getCode(), "line" => $exception->getLine()]);
            return abort(404, Message404Search);
        }
    }


    public
    function register($locale)
    {
        try {
            App::setLocale($locale);
            return \view("home::register.index");
        } catch (\Exception $exp) {
            Log::error($exp->getMessage(), ["code" => $exp->getCode(), "line" => $exp->getLine()]);
            return abort(404, Message404Search);
        }
    }


    public function registerSave(RegisterRequest $request)
    {
        try {
            $digits = 4;
            $code = rand(pow(10, $digits - 1), pow(10, $digits) - 1);

            $request->request->add(["ip", $request->ip()]);
            $request->request->add(["user_type", 0]);
            $request->request->add(["code", $code]);
            $request->request->add(["status", 1]);

            $userRepo = new UserRepository();
            $res = $userRepo->insert($request->only($userRepo->getFillable()));
            // dd($posts);
            if ($res > 0)
                return \response()->json(["status" => "true"], 200);
            else
                return \response()->json(["status" => "false"], 200);
        } catch (\Exception $exp) {
            Log::error($exp->getMessage(), ["code" => $exp->getCode(), "line" => $exp->getLine()]);
            return \response()->json(["status" => "false"], 500);
        }
    }

    public function change_lang($local)
    {
        App::setLocale($local);
        return redirect("/$local");
    }

}

