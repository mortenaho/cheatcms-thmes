<?php

namespace App\Themes\nova\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Support\Facades\Log;

class PostController extends MController
{
    public function posts($locale = 'fa')
    {
        try {
            $title = 'نوشته‌ها';
            $posts = Post::with('post_meta')
                ->where('post_type', 'post')
                ->where('language', $this->lang)
                ->where('status', '1')
                ->orderByDesc('created_at')
                ->paginate(9);

            return view('home::post.index', compact('title', 'posts', 'locale'));
        } catch (\Exception $e) {
            Log::error($e->getMessage());

            return abort(404, Message404Search);
        }
    }

    public function post($locale, $id, $slug = null)
    {
        try {
            $post = Post::with('post_meta', 'category')
                ->where('id', $id)
                ->where('post_type', 'post')
                ->where('status', '1')
                ->firstOrFail();

            $title = $post->title;
            $recent = Post::where('post_type', 'post')
                ->where('language', $this->lang)
                ->where('status', '1')
                ->where('id', '!=', $id)
                ->orderByDesc('created_at')
                ->limit(5)
                ->get();

            return view('home::post.post', compact('title', 'post', 'recent', 'locale'));
        } catch (\Exception $e) {
            Log::error($e->getMessage());

            return abort(404, Message404Search);
        }
    }
}
