<?php

namespace App\Http\Controllers;

use App\Models\Post;

class BlogController extends Controller
{
    public function index()
    {
        $posts = Post::published()->latest()->paginate(9);
        $recentPosts = Post::published()->latest()->take(3)->get();
        return view('blog.index', [
            'title' => 'Blog — The Hanudharaa Market Insights',
            'description' => 'Latest market insights and expert articles about Dholera SIR real estate, investment opportunities, and The Hanudharaa township.',
            'ogTitle' => 'Blog — The Hanudharaa Market Insights',
            'ogDescription' => 'Read expert articles about Dholera SIR, Kotda real estate investment, and The Hanudharaa plotted township.',
            'posts' => $posts,
            'recentPosts' => $recentPosts,
        ]);
    }

    public function show(Post $post)
    {
        if (!$post->is_published) {
            abort(404);
        }
        $recentPosts = Post::published()->where('id', '!=', $post->id)->latest()->take(3)->get();
        return view('blog.show', [
            'title' => $post->title . ' — The Hanudharaa Blog',
            'description' => $post->excerpt,
            'ogTitle' => $post->title . ' — The Hanudharaa Blog',
            'ogDescription' => $post->excerpt,
            'ogImage' => asset($post->featured_image),
            'post' => $post,
            'recentPosts' => $recentPosts,
        ]);
    }
}
