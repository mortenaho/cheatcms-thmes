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
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class CategoryController extends Controller
{
    public function index($locale,$id, $slug = null)
    {
        try {
            App::setLocale($locale);
            $category = Category::find($id);
            if ($category != null) {
                $plugin = Cache::get("site_plugin");
                $posts=Post::with("post_meta")
                    ->where("category_id","=","$id")
                    ->where("language","=","$locale")
                    ->orderBy("created_at","desc")
                    ->paginate(8);

                if ($category->type === "post") {
                    $title = trans("home.posts_group");
                    $include_page="posts";
                    $categories=Category::where("type","post")->where("language","=","$locale")
                        ->where("status","1")->get();
                }
                if ($category->type === "training") {
                    $title = trans("home.training");
                    $include_page="training";
                    $categories=Category::where("type","training")
                        ->where("language","=","$locale")
                        ->where("status","1")->get();
                }
                if ($category->type === "articles") {
                    $title = trans("home.articles");
                    $include_page="articles";
                    $categories=Category::where("type","articles")
                        ->where("language","=","$locale")
                        ->where("status","1")->get();
                }
                if ($category->type === "download") {
                    $title = trans("home.downloads");
                    $include_page="download";
                    $categories=Category::where("type","download")
                        ->where("language","=","$locale")
                        ->where("status","1")->get();
                }
                if ($category->type === "product") {
                    $title = trans("home.product_group");
                    $include_page="products";
                    $categories=Category::where("type","product")
                        ->where("language","=","$locale")
                        ->where("status","1")->get();
                }
                if ($category->type === "portfolio") {
                    $title = trans("home.portfolio");
                    $include_page="portfolios";
                    $categories=Category::where("type","portfolio")
                        ->where("language","=","$locale")
                        ->where("status","1")->get();
                }
                if ($category->type === "news") {
                    $title = trans("home.news");
                    $include_page="news";
                    $categories=Category::where("type","news")
                        ->where("language","=","$locale")
                        ->where("status","1")->get();
                }
            }
            return view("home::category.index", compact('title','include_page','posts','categories'));
        } catch (\Exception $exception) {
            Log::error($exception->getMessage(), ["code" => $exception->getCode(), "line" => $exception->getLine()]);
            return abort(404, Message404Search);
        }
    }


}
