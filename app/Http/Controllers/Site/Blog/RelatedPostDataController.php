<?php

namespace App\Http\Controllers\Site\Blog;

use App\Http\Controllers\Controller;
use App\Services\BlogService;
use Illuminate\Http\Request;

use Corcel\Model\Post;
use Corcel\Model\Taxonomy;

class RelatedPostDataController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request, $id)
    {
        if ($request->ajax()) {
            $post = Post::findOrFail($id);

            $categorySlug = $post->taxonomies()->first()->term->slug;

            $posts = Taxonomy::category()
                        ->slug($categorySlug)
                        ->with('posts')
                        ->first()
                        ->posts()
                        ->published()
                        ->where('post_type', 'post')
                        ->orderBy('post_date', 'desc')
                        ->limit(8)
                        ->get();

            return $posts->map(function($post) {
                $post = BlogService::transformPostsData($post, 'medium');
                return $post;
            });
        }

    }
}
