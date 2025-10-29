@extends('layouts.postInfo-layout')
@section('content')

    <?php
    $category = getCategoryList();
    $tags = unserialize($post->tags);
    
    ?>

    <!-- Page content-->
    <div class="container mt-5">
        <div class="row">
            <div class="col-lg-8">
                <!-- Post content-->
                <article>
                    <!-- Post header-->
                    <header class="mb-4">
                        <!-- Post title-->
                        <h1 class="fw-bolder mb-1">{{ $post->title }}</h1>
                        <!-- Post meta content-->
                        <div class="text-muted fst-italic mb-2">Posted on {{ dateFormat($post->created_at) }}</div>
                        <!-- Post categories-->
                        @foreach ($tags as $key => $value)
                        <a style = "color:white" class="badge bg-secondary text-decoration-none link-light" href="#!">{{$value}}</a>
                        @endforeach

                    </header>
                    <!-- Preview image figure-->
                    <figure class="mb-4"><img class="img-fluid rounded"
                            src="{{ url('/uploads/images/' . $post->image) }}" alt="..." /></figure>
                    <!-- Post content-->
                    <section class="mb-5">
                        <p class="fs-5 mb-4"> <i class="fa-regular fa-eye fa-lg" style="color:#ccc"></i>
                            <span style="margin-left:4px ; font-size:17px;">
                                {{ $post->views}}
                            </span>  : {{ $post->description }}</p>
                    </section>
                </article>
                <!-- Comments section-->
                <section class="mb-5">
                    <div class="card bg-light">
                        <div class="card-body">
                            <!-- Comment form-->
                            <form class="mb-4" action="{{url('/comment/save')}}" method="POST">
                                @csrf
                                <textarea class="form-control" rows="3" name="comment" placeholder="Join the discussion and leave a comment!"></textarea>
                                <input type="hidden" name="post_id" value={{$post->id}} >
                                <button type="submit" class="btn btn-outline-primary btn-sm my-2 ">Add Comment</button>
                            </form>
                            
                            <!-- Single comment-->
                            <hr/>
                            <div class="comment-list-container">
                            @foreach ($post->comments as $key => $value)
                                <div class="d-flex my-3">
                                    <div class="flex-shrink-0"><img class="rounded-circle" style="width: 50px; height: 50px;" src="{{url('uploads/images/' .$value->author->image)}}" alt="..." /></div>
                                        <div class="ms-3" style="max-width:660px">
                                            <div class="fw-bold mx-2"> {{$value->author->name??''}}</div>

                                            <div class="fw mx-2 my-1">  {{ $value->comment}}</div>
                                            {{-- <div class="fw mx-2 my-1"> {{ Str::substr($value->comment, 0 , 70 ) ."..." }}</div> --}}
                                        
                                        </div>
                                        <div class="ms-auto">
                                            @if ($post->isAuth)
                                            <a style="float:right " type="button" class="btn btn-outline-danger btn-sm " href="{{route('comment.delete', $value->id)}}">Delete</a>
                                            {{-- <a style="float:right " type="button" class="btn btn-outline-danger btn-sm " href="{{url('/comment/delete')}}/{{$value->id}}">Delete</a> --}}
                                            @endif
                                        </div>
                                </div><hr/>
                            @endforeach
                            </div>
                        </div>
                    </div>
                </section>
            </div>
            <!-- Side widgets-->
            <div class="col-lg-4">
                <!-- Search widget-->
                <form action="{{url('/post/')}}" method="GET">
                    <div class="card mb-4">
                        <div class="card-header">Search</div>
                        <div class="card-body">
                            <div class="input-group">
                                <input class="form-control" name = "keyword" type="text" placeholder="Enter search term..." aria-label="Enter search term..." aria-describedby="button-search" />
                                <button class="btn btn-primary" id="button-search" type="submit">Go!</button>
                            </div>
                        </div>
                    </div>
                </form>
                <!-- Categories widget-->

                <div class="card mb-4">
                    <div class="card-header">Categories</div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <ul class="list-unstyled mb-0">
                                    @foreach ($category as $key => $value)
                                        {{-- <li ><a href="#">{{ $value->name }}</a></li> --}}
                                        @if ($key % 2 == 0)
                                            @if ($value->id == $post->category)                                             
                                            <li ><a href="{{url('/post')}}?category={{$value->id}}" style="color: rgb(227, 67, 67);">{{ $value->name }}</a></li>
                                                @continue
                                            @endif
                                            <li><a href="{{url('/post')}}?category={{$value->id}}">{{ $value->name }}</a></li>
                                        @endif
                                    @endforeach
                                </ul>
                            </div>
                            <div class="col-sm-6">
                                <ul class="list-unstyled mb-0">
                                    @foreach ($category as $key => $value)
                                        @if ($key % 2 != 0)
                                            @if ($value->id == $post->category)  
                                                <li><a href="{{url('/post')}}?category={{$value->id}}" style="color: rgb(227, 67, 67);">{{ $value->name }}</a></li>
                                                @continue
                                            @endif
                                            <li><a href="{{url('/post')}}?category={{$value->id}}">{{ $value->name }}</a></li>
                                        @endif
                                    @endforeach

                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Side widget-->
                <div class="card mb-4">
                    <div class="card-header">Video</div>
                    <div class="card-body ">
                        <video width="310" height="200" controls muted>
                            <source src="{{ url('/uploads/images/' . $post['video']) }}" type="video/mp4">
                            {{-- <source src="movie.ogg" type="video/ogg"> --}}
                                Error Loading Image...
                        </video>
                    </div>
                </div>
            </div>
        </div>
    </div>

@stop
