<?php
/**
 * Created by PhpStorm.
 * User: mortenaho
 * Date: 6/29/2019
 * Time: 3:34 PM
 */

namespace App\Themes\archiland\Controllers;


use App\Models\Category;
use App\Models\Post;
use App\Repositories\CommentRepository;
use App\Themes\archiland\repository\post_repository;
use App\Themes\archiland\Requests\CommentRequest;
use Illuminate\Support\Facades\App;
use function Composer\Autoload\includeFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class PostController extends Controller
{
    public function products($locale)
    {

        try {
            App::setLocale($locale);
            $title = trans()->get("home.products");
            $include_page = "products";
            $categories = Category::where("type", "product")
                ->where("status", "1")
                ->where("language", "$locale")
                ->paginate(100);
            return view("home::products.index", compact('title', 'include_page', 'categories'));
        } catch (\Exception $exception) {
            Log::error($exception->getMessage(), ["code" => $exception->getCode(), "line" => $exception->getLine()]);
            return abort(404, Message404Search);
        }
    }

    public function downloads($locale)
    {
        try {
            App::setLocale($locale);
            $posts = Post::with("post_meta")
                ->where("post_type", "=", "download")
                ->where("language", "=", "$locale")
                ->orderBy("created_at", "desc")
                ->paginate(10);
            $title = trans()->get("home.products");
            $include_page = "products";
            $categories = Category::where("type", "download")
                ->where("language", "=", "$locale")
                ->where("status", "1")->get();
            return view("home::downloads.index", compact('title', 'include_page', 'posts', 'categories'));
        } catch (\Exception $exception) {
            Log::error($exception->getMessage(), ["code" => $exception->getCode(), "line" => $exception->getLine()]);
            return abort(404, Message404Search);
        }
    }

    public function agencies($locale)
    {
        try {
            App::setLocale($locale);
            $posts = Post::with("post_meta")
                ->where("post_type", "=", "agency")
                ->where("language", "=", "$locale")
                ->orderBy("created_at", "desc")
                ->paginate(10);
            $title = trans()->get("home.products");
            $include_page = "agency";
            $categories = Category::where("type", "agency")
                ->where("language", "=", "$locale")
                ->where("status", "1")->get();
            return view("home::agency.index", compact('title', 'include_page', 'posts', 'categories'));
        } catch (\Exception $exception) {
            Log::error($exception->getMessage(), ["code" => $exception->getCode(), "line" => $exception->getLine()]);
            return abort(404, Message404Search);
        }
    }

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

    public function articles($locale)
    {
        try {
            App::setLocale($locale);
            $posts = Post::with("post_meta")
                ->where("post_type", "=", "articles")
                ->where("language", "=", "$locale")
                ->orderBy("created_at", "desc")
                ->paginate(8);
            $title = trans()->get("home.articles");
            $include_page = "articles";
            $categories = Category::where("type", "articles")
                ->where("language", "=", "$locale")
                ->where("status", "1")->get();
            return view("home::articles.index", compact('title', 'include_page', 'posts', 'categories'));
        } catch (\Exception $exception) {
            Log::error($exception->getMessage(), ["code" => $exception->getCode(), "line" => $exception->getLine()]);
            return abort(404, Message404Search);
        }
    }

    public function articlesDetails($locale, $id, $slug = null)
    {
        try {
            App::setLocale($locale);
            $postRep = new post_repository();
            $posts = $postRep->showNextPrev($id, "articles");
            $post = $posts["post"];
            $next = $posts["next"];
            $prev = $posts["previous"];
            $title = trans()->get("home.articles");
            $include_page = "articles";
            $categories = Category::where("type", "articles")
                ->where("language", "=", "$locale")
                ->where("status", "1")->get();

            if (session()->has("post_$id") === false) {
                $postRep->setVisited($id);
                session()->push("post_$id", "post_$id");
            }
            return view("home::post.articles", compact('title', 'include_page', 'post', 'next', 'prev', 'categories'));
        } catch (\Exception $exception) {
            Log::error($exception->getMessage(), ["code" => $exception->getCode(), "line" => $exception->getLine()]);
            return abort(404, Message404Search);
        }
    }

    public function news($locale)
    {
        try {
            App::setLocale($locale);
            $posts = Post::with("post_meta")
                ->where("post_type", "=", "news")
                ->where("language", "=", "$locale")
                ->orderBy("created_at", "desc")
                ->paginate(8);
            $title = trans()->get("home.news");
            $include_page = "news";
            $categories = Category::where("type", "news")
                ->where("language", "=", "$locale")
                ->where("status", "1")->get();
            return view("home::news.index", compact('title', 'include_page', 'posts', 'categories'));
        } catch (\Exception $exception) {
            Log::error($exception->getMessage(), ["code" => $exception->getCode(), "line" => $exception->getLine()]);
            return abort(404, Message404Search);
        }
    }

    public function newsDetails($locale, $id, $slug = null)
    {
        try {
            App::setLocale($locale);
            $postRep = new post_repository();
            $posts = $postRep->showNextPrev($id, "news");
            $post = $posts["post"];
            $next = $posts["next"];
            $prev = $posts["previous"];
            $title = trans()->get("home.news");
            $include_page = "news";
            $categories = Category::where("type", "news")
                ->where("language", "=", "$locale")
                ->where("status", "1")->get();

            if (session()->has("post_$id") === false) {
                $postRep->setVisited($id);
                session()->push("post_$id", "post_$id");
            }
            return view("home::post.news", compact('title', 'include_page', 'post', 'next', 'prev', 'categories'));
        } catch (\Exception $exception) {
            Log::error($exception->getMessage(), ["code" => $exception->getCode(), "line" => $exception->getLine()]);
            return abort(404, Message404Search);
        }
    }

    public function tags($tag)
    {
        try {
            $tag = removeUrlSlug($tag);
            $posts = Post::
            with("post_meta")
                ->select(["id", "title", "thumb", "link_address", "excerpt"])
                ->where("post_type", "=", "post")
                ->where("language", "=", $this->locale)
                ->where("keywords", "like", '%' . "$tag" . '%')
                ->orderBy("created_at", "desc")
                ->paginate(8);
            $title = trans()->get("home.news");
            $include_page = "posts";
            $categories = Category::where("type", "post")->where("status", "1")->get();
            return view("home::post.index", compact('title', 'include_page', 'posts', 'categories'));
        } catch (\Exception $exception) {
            Log::error($exception->getMessage(), ["code" => $exception->getCode(), "line" => $exception->getLine()]);
            return abort(404, Message404Search);
        }
    }

    public function post($locale, $id, $slug = null)
    {

        try {
            App::setLocale($locale);
            $postRep = new post_repository();
            $posts = $postRep->showNextPrev($id, "post");
            $post = $posts["post"];
            $next = $posts["next"];
            $prev = $posts["previous"];
            $title = trans()->get("home.post");
            $include_page = "post";
            $categories = Category::where("type", "post")
                ->where("language", "=", "$locale")
                ->where("status", "1")->get();

            if (session()->has("post_$id") === false) {
                $postRep->setVisited($id);
                session()->push("post_$id", "post_$id");
            }
            return view("home::post.post", compact('title', 'include_page', 'post', 'next', 'prev', 'categories'));
        } catch (\Exception $exception) {
            Log::error($exception->getMessage(), ["code" => $exception->getCode(), "line" => $exception->getLine()]);
            return abort(404, Message404Search);
        }
    }

    public function page($locale, $id, $slug = null)
    {
        try {
            App::setLocale($locale);
            $postRep = new post_repository();
            $posts = $postRep->getById($id);
            $post = $posts["post"];
            return view("home::page.default", compact('post'));
        } catch (\Exception $exception) {
            Log::error($exception->getMessage(), ["code" => $exception->getCode(),
                "line" => $exception->getLine()]);
            return abort(404, Message404Search);
        }
    }

    public function service($locale, $id, $slug = null)
    {
        try {
            App::setLocale($locale);
            $postRep = new post_repository();
            $posts = $postRep->showNextPrev($id, "service");
            $post = $posts["post"];
            $next = $posts["next"];
            $prev = $posts["previous"];


            $title = trans()->get("home.services");
            $include_page = "service";
            $categories = Category::where("type", "service")
                ->where("language", "=", "$locale")
                ->where("status", "1")->get();
            return view("home::post.service", compact('title', 'include_page', 'post', 'next', 'prev', 'categories'));
        } catch (\Exception $exception) {
            Log::error($exception->getMessage(), ["code" => $exception->getCode(), "line" => $exception->getLine()]);
            return abort(404, Message404Search);
        }
    }

    public function training($locale, $id, $slug = null)
    {
        try {
            App::setLocale($locale);
            $postRep = new post_repository();
            $posts = $postRep->showNextPrev($id, "training");
            $post = $posts["post"];
            $next = $posts["next"];
            $prev = $posts["previous"];


            $title = "آموزش";
            $include_page = "training";
            $categories = Category::where("type", "training")->where("status", "1")->get();
            return view("home::post.training", compact('title', 'include_page', 'post', 'next', 'prev', 'categories'));
        } catch (\Exception $exception) {
            Log::error($exception->getMessage(), ["code" => $exception->getCode(), "line" => $exception->getLine()]);
            return abort(404, Message404Search);
        }
    }

    public function portfolios($locale)
    {
        try {
            App::setLocale($locale);
            $portfolio = Category::with("posts")
                ->where("type", "=", "portfolio")
                ->where("language", "=", "$locale")
                ->where("status", "=", "1")->get();

            return view("home::portfolio.index", compact('portfolio'));
        } catch (\Exception $exception) {
            Log::error($exception->getMessage(), ["code" => $exception->getCode(), "line" => $exception->getLine()]);
            return abort(404, Message404Search);
        }
    }

    public function portfolio($locale, $id, $slug = null)
    {
        try {
            App::setLocale($locale);
            $postRep = new post_repository();
            $posts = $postRep->getById($id);
            $post = $posts["post"];
            return view("home::portfolio.details", compact('post'));
        } catch (\Exception $exception) {
            Log::error($exception->getMessage(), ["code" => $exception->getCode(), "line" => $exception->getLine()]);
            return abort(404, Message404Search);
        }
    }

    public function agency($locale, $id, $slug = null)
    {
        try {
            App::setLocale($locale);
            $postRep = new post_repository();
            $posts = $postRep->getById($id);
            $post = $posts["post"];

            $categories = Category::where("type", "agency")
                ->where("language", "=", "$locale")
                ->where("status", "1")->get();
            return view("home::post.agency", compact('post', 'categories'));
        } catch (\Exception $exception) {
            Log::error($exception->getMessage(), ["code" => $exception->getCode(), "line" => $exception->getLine()]);
            return abort(404, Message404Search);
        }
    }

    public function product($locale, $id, $slug = null)
    {
        try {
            App::setLocale($locale);
            $postRep = new post_repository();
            $posts = $postRep->getById($id);
            $post = $posts["post"];
            $similarProducts = Post::where("post_type", "product")
                ->where("language", "=", "$locale")
                ->where("category_id", $post)->get();
            $categories = Category::where("type", "product")
                ->where("language", "=", "$locale")
                ->where("status", "1")->get();
            return view("home::post.product", compact('post', 'categories', 'similarProducts'));
        } catch (\Exception $exception) {
            Log::error($exception->getMessage(), ["code" => $exception->getCode(), "line" => $exception->getLine()]);
            return abort(404, Message404Search);
        }
    }

    public function download($locale, $id, $slug = null)
    {
        try {
            App::setLocale($locale);
            $postRep = new post_repository();
            $posts = $postRep->getById($id);
            $post = $posts["post"];
            return view("home::post.download", compact('post'));
        } catch (\Exception $exception) {
            Log::error($exception->getMessage(), ["code" => $exception->getCode(), "line" => $exception->getLine()]);
            return abort(404, Message404Search);
        }
    }

    public function productDetailsAjax(Request $request)
    {
        try {
            $id = $request->product_id;
            $postRep = new post_repository();
            $posts = $postRep->getById($id);
            $product = $posts["post"];
            if (isset($product->id)) {
                $html = view()->make("home::post._product_modal", compact('product'))->render();
                return \response()->json(["status" => "true", "html" => $html], 200);
            } else {
                return \response()->json(["status" => "false"], 200);
            }
        } catch (\Exception $exception) {
            Log::error($exception->getMessage(), ["code" => $exception->getCode(), "line" => $exception->getLine()]);
            return \response()->json(["status" => "false"], 500);
        }
    }

    //get all hm_post and show .
    public function CommentMessage(CommentRequest $request)
    {
        try {

            $request->request->add(["author_ip" => request()->ip()]);
            $request->request->add(["status" => 0]);
            $comment = new CommentRepository();
            $res = $comment->insert($request->only($comment->getFillable()));
            if ($res > 0) {
                return \response()->json(["status" => "true"], 200);
            } else {
                return \response()->json(["status" => "false"], 200);
            }
        } catch (\Exception $exp) {
            Log::error($exp->getMessage(), ["code" => $exp->getCode(),
                "file" => $exp->getFile(), "line" => $exp->getLine()]);
            return \response()->json(["status" => "false"], 500);
        }
    }

}
