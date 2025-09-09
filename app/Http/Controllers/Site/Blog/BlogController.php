<?php

namespace App\Http\Controllers\Site\Blog;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\BlogService;

use Corcel\Model\Post;
use Corcel\Model\Taxonomy;
use Corcel\Model\Meta\ThumbnailMeta;

class BlogController extends Controller
{
    public function index()
    {
        return redirect('https://blog.mirantte.com.br/');

        $categories = Taxonomy::category()->with('posts')->whereHas('posts')->get();

        $mostRecentPosts = Post::published()
                            ->where('post_type', 'post')
                            ->orderBy('post_date', 'desc')
                            ->limit(4)
                            ->get()
                            ->map(function($post) {
                                $post = BlogService::transformPostsData($post, 'full');
                                return $post;
                            });

        return view('site.blog.index', [
            'mostRecentPosts' => $mostRecentPosts,
            'categories' => $categories
        ]);
    }

    public function show($slug)
    {
        $post = Post::slug($slug)->firstOrFail();

        return view('site.blog.show', [
            'post' => BlogService::transformPostsData($post, 'full'),
        ]);
    }
}
