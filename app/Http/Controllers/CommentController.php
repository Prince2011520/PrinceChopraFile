<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function add(Request $request){

        $request->validate([
            'comment' => "required|max:2048",
            'post_id' => "required"
        ]);

        $comment = new Comment();

        $author_id = Auth::id();
        $comment->author_id = $author_id;
        $comment->post_id = $request->post_id;
        $comment->comment = $request->comment;

        if ($comment->save()) {
            commentNotificationMail($comment);
            $request->session()->flash('success' , 'Comment Upload successful');
        }
        $request->session()->flash('error' , 'Comment Upload failed');

        return back();
        
    }

    public function delete($id = null){

        
        Comment::find($id)->delete();                
        return back();
    }

   
}
