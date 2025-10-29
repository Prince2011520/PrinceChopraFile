<?php

namespace App\Http\Middleware;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class isAuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $id = Auth::id() ?? null;

        if($id){
            $comment_id = $request->route()->parameter('id');
            $comment = Comment::find($comment_id);
            $post = Post::find($comment->post_id);
            $user = User::find($post->author_id);
    
            if ($id == $user->id) {
                return $next($request);            
            }

        }
        
        return back();
        
        
    }
}
