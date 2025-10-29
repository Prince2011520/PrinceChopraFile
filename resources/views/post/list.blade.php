@extends('layouts.post-layout')
@section('content')
    


<div class="container my-4 ">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Post</a></li>
            <li class="breadcrumb-item active" aria-current="page">list</li>
        </ol>
    </nav>

    <div class="row">
        @foreach ($user as $key => $value)
            
        <div class="col-md-4 my-2">
            <div class="card" style="width: 18rem;">
                <img src="{{ url('/uploads/images/'. $value['image']) }}"  class="card-img-top" alt="Error Loading Image" style="height: 250px;">
                <div class="card-body">
                    <h5 class="card-title">  {{substr($value['title'], 0, 20) . '...'}} 
                        <i class="fa-regular fa-eye fa-xs" style="color:#ccc"></i>
                        <span style="margin-left:4px ; font-size:19px;">
                            {{ $value->views}}
                        </span></h5>
                    <p class="card-text" style = "height: 50px" >{{ substr($value['description'], 0, 60) . '...'  }} </p><hr/>
                    <a href="{{url('post')}}/{{$value['id'] }}" class="btn btn-primary">View More</a>
                </div>
            </div>
        </div>
        @endforeach
        
    </div>

        @if ($user->hasPages())
                <div class="d-flex justify-content-center my-5">
                    <div class="pagination-wrapper">
                        {{ $user->links() }}
                    </div>
                </div>
        @endif
</div>



@stop