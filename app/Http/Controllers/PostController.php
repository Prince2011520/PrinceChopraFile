<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\Paginator;
use SebastianBergmann\Type\NullType;

class PostController extends Controller
{
    public function create(){
        return view('post.add');
    }

    public function add(Request $request){             
        
        $request->validate([
            'title' => 'required|string|min:4|max:20',
            'category' => 'required|string',
            'image' => 'required|file|mimes:jpg,jpeg,png',
            'video' => 'required|file|mimes:mp4,mov,ogg',
            'description' => 'required|string|min:4|max:2048',
            'tags.*' => 'required|string|distinct|min:2',
        ]);
        
        if($request->image){
            $file = $request->image;
            $extension  = $file->getClientOriginalExtension();
            $image = time().'.'.$extension;
            
            if(!$file->move('uploads/images',$image)){
                $image = null;
            }
        }
        
        if($request->video){
            $file = $request->video;
            $extension  = $file->getClientOriginalExtension();
            $video = time().'.'.$extension;
            
            if(!$file->move('uploads/images',$video)){
                $video = null;
            }
        }
        
        
        $author_id = Auth::id();

        $post = new Post();

        $post->author_id = $author_id;
        $post->title = $request->title;
        $post->category = $request->category;
        $post->image = $image;
        $post->video = $video;
        $post->description = $request->description;
        $post->tags = serialize($request->tags);
        if($post->save()){
            postNotificationMail($post);
            $request->session()->flash('success' , 'Post Created Successfully');
        }
        $request->session()->flash('error' , 'Post Failed..');

       return back();       

    }

    public function list(Request $request){
        
        $id = Auth::id();

        if ($request->category) {
            $user = Post::where('category', $request->category)->paginate(3);
        }
        elseif($request->keyword){
            $keyword = $request->keyword;
            $user = Post::where(function ($query) use ($keyword){
                $query->where('title','like','%'.$keyword.'%')
                    ->orWhere('description','like','%'.$keyword.'%');
            })->paginate(3);
        }else{
            $user = Post::paginate(3);
        }
        // $user = Post::where('author_id',$id)->paginate(3);
        return view('post.list' , ['user' => $user]);
    }

    public function info($id = null){

        $post = Post::with(['author','comments'])->find($id);
        // dd($post);

        $auth_id = Auth::id();
        if ($auth_id != $post->author->id) {

            if ($post->views == Null) {
                $post->views = 1;
            }
            else{
                $post->views = $post->views + 1;
            }       
            $post->save();
            
        }else{
            $post->isAuth = true; 
        }
        
        return view('post.info' , ['post' => $post]);
    }


}
