@extends('layouts.post-layout')
@section('content')

    <?php
    $category = getCategoryList();
    
    ?>

    <div class="container my-3 ">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Post</a></li>
                <li class="breadcrumb-item active" aria-current="page">Add</li>
            </ol>
        </nav>

        @if (Session::has('success'))
            <div class="alert alert-success">
                {{ Session::get('success') }}
            </div>
        @endif




        <form action="{{ url('/post/add') }}" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <div class="form-row ">

                    <div class="form-group col-md-6">
                        <label for="title"> <strong>Title:</strong></label>
                        <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}"
                            placeholder="Enter Your Title">
                        @if ($errors->has('title'))
                            <div class="error alert-danger alert">{{ $errors->first('title') }}</div>
                        @endif

                    </div>
                    <div class="form-group col-md-6">
                        <label for="category"><strong>Category : </strong></label>
                        <select id="category" name="category" class=" form-control col-12 py-2">
                            @foreach ($category as $key => $value)
                                <option value="{{ $value->id }}">{{ $value->name }}</option>
                            @endforeach
                        </select>

                    </div>
                    <div class="form-group col-md-6">
                        <label for="image"><strong>Image :</strong></label>
                        <input type="file" class="form-control" id="image" placeholder="Insert Image" name="image">
                        @if ($errors->has('image'))
                            <div class="error alert-danger alert">{{ $errors->first('image') }}</div>
                        @endif

                    </div>
                    <div class="form-group col-md-6">
                        <label for="video"><strong>Video :</strong></label>
                        <input type="file" class="form-control" id="video" placeholder="Insert video" name="video">
                        @if ($errors->has('video'))
                            <div class="error alert-danger alert">{{ $errors->first('video') }}</div>
                        @endif

                    </div>
                    <div class="dynamic-field"></div>
                    <div class="tags-input form-group col-md-12">
                        <nr />
                        <label for="text"><strong>Enter Tags:</strong></label>
                        <ul id="tags"></ul>
                        <input type="text" class="form-control" id="input-tag" placeholder="Add a tag" />
                        @if ($errors->has('tags'))
                            <div class="error alert-danger alert">{{ $errors->first('tags') }}</div>
                        @endif

                    </div>

                    <div class="form-group col-md-12">
                        <label for="description"><strong>Description : </strong></label><br>
                        <textarea class="form-control" id="description" name="description" rows="4" cols="140"
                            value="{{ old('description') }}" placeholder="Enetr Description about your Post...."></textarea>
                        @if ($errors->has('description'))
                            <div class="error alert-danger alert">{{ $errors->first('description') }}</div>
                        @endif

                    </div>
                    <input type="hidden" name="author_id" value="{{ Session::get('id') }}">
                </div>
                @csrf
                <button type="submit" class="btn btn-primary">Post</button>
            </div>
        </form>
    </div>


@stop
