<?php

namespace App\Themes\nova\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Support\Facades\Log;

class CategoryController extends MController
{
    public function index($locale, $id, $slug = null)
    {
        try {
            $category = Category::where('id', $id)->where('status', '1')->firstOrFail();
            $title = $category->title;

            $posts = Post::with('post_meta')
                ->where('category_id', $id)
                ->where('language', $this->lang)
                ->where('status', '1')
                ->orderByDesc('created_at')
                ->paginate(9);

            return view('home::category.index', compact('title', 'category', 'posts', 'locale'));
        } catch (\Exception $e) {
            Log::error($e->getMessage());

            return abort(404, Message404Search);
        }
    }
}
