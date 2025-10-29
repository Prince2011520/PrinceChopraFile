<?php

use App\Models\Post;
use Illuminate\Support\Facades\Mail;

function postNotificationMail($post)
{

    if ($post) {

        $email = $post->author->email;
        $email_data = ['name' => $post->author->name, 'email' => $post->author->email , 'id' => $post->id] ;

        // dd($email_data);

        Mail::send('email.postEmail', $email_data, function ($msg) use ($email) {
            $msg->to($email)->subject("Your Post Has Been Successfully Created!");
        });
    }
}

function commentNotificationMail($comment){
    
    if ($comment) {

        $post_id = $comment->post_id;
        $postData = Post::find($post_id);

        $email = $postData->author->email; //email of person who create the post

        // name of the person who add the comment
        $name = $comment->author->name;
        // name of the person who create the post
        $postAuthorName = $postData->author->name;
        $comment = $comment->comment;

        $comment_data = ['name' =>$name ,'authorName' => $postAuthorName, 'id' => $post_id , 'comment' => $comment];        


        Mail::send('email.commentEmail' , $comment_data ,function ($msg) use ($email){
            $msg->to($email)->subject("Your Post Got A New Comment!");
        });
    }
}


function registerNotificationMail($user){
    
    if ($user) {
        $email = $user->email;
        $data = ['name' => $user->name, ];
        
        
        Mail::send('email.registerEmail' , $data ,function ($msg) use ($email){
            $msg->to($email)->subject("Thank You For Joining US!");
            
        });
    }
}
