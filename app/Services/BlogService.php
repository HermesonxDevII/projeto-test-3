<?php

namespace App\Services;

use Illuminate\Http\Request;
use Corcel\Model\Post;
use Corcel\Model\Taxonomy;
use Corcel\Model\Meta\ThumbnailMeta;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class BlogService
{
    public static function getPostsPaginated(Request $request)
    {
      return Self::getPostsBaseQuery($request)
        ->paginate(8)
        ->through(function($post) {
          $post = Self::transformPostsData($post, 'medium');
          return $post;
        });
    }

    private static function getPostsBaseQuery(Request $request)
    {

        if( 
            $request->has('categoryPost') 
            && $request->categoryPost !== null 
            && $request->categoryPost !== 'all'
        ) {
            $posts = Taxonomy::category()
                        ->slug($request->categoryPost)
                        ->with('posts')
                        ->first()
                        ->posts()
                        ->published()
                        ->where('post_type', 'post')
                        ->orderBy('post_date', 'desc');
        } else {
            $posts = Post::published()
                ->where('post_type', 'post')
                ->orderBy('post_date', 'desc');
        }

        if($request->has('searchPost') && $request->searchPost !== null) {
          $postsSearchInput = $request->searchPost;

          $posts->where( function(Builder $query) use($postsSearchInput) {
              $query
                  ->where('post_title', 'like', "%$postsSearchInput%")
                  ->orWhere('post_content', 'like', "%$postsSearchInput%");
          }); 
        }

        return $posts;
    }

    public static function transformPostsData(Post $post, $thumbnail_size = 'thumbnail')
    {
        if (
            isset($post->thumbnail) 
            && $post->thumbnail !== null 
            && $post->thumbnail->attachment !== null
        ) {
            $imgSizes = [
            'thumbnail' => $post->thumbnail->size(ThumbnailMeta::SIZE_THUMBNAIL)['url'] ?? '',
            'medium' => $post->thumbnail->size(ThumbnailMeta::SIZE_MEDIUM)['url'] ?? '',
            'large' => $post->thumbnail->size(ThumbnailMeta::SIZE_LARGE)['url'] ?? '',
            'full' => $post->thumbnail->size(ThumbnailMeta::SIZE_FULL) ?? ''
            ];
        }

        $postFormatted = [];

        $postFormatted['id'] = $post->ID;
        $postFormatted['slug'] = $post->slug;
        $postFormatted['title'] = $post->title;
        $postFormatted['content'] = $post->content;
        $postFormatted['main_category'] = $post->main_category;
        $postFormatted['author_name'] = $post->author->display_name;
        $postFormatted['date'] = $post->post_date->locale('pt_BR')->isoFormat('DD MMM YYYY');
        $postFormatted['url'] = route('site.blog.show', $post->slug);
        $postFormatted['thumbnail'] = $imgSizes[$thumbnail_size] ?? '';

        return $postFormatted;
    }
}