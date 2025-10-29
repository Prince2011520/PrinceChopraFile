<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Post;
class PostList extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'post:list 
                            {AuthorId? : Get posts as per AuthorId }
                            {--count : Use this option to get count of posts}
                        ';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Get all the posts in this platform ';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $count = $this->options()['count'];
        
        $id = $this->arguments()['AuthorId'] ?? false;
        
        if($id){

            $posts = Post::where(['author_id' => $id])->get();
            $post_count = $posts->count();
        } else {
            $posts = Post::all();
            $post_count = $posts->count();
        }

        if($count){
            echo $post_count;
        } else{
            dump($posts).'\n';
        }
    }
}
