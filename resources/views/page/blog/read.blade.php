@extends('common.main')
@section('content')
<div style="text-align: left;">
	<h1><strong>Read Blog</strong></h1>
</div>
<hr>
@if (session('success'))
    <div class="alert alert-success mx-3">
        {{ session('success') }}
    </div>
@elseif (session('failed'))
    <div class="alert alert-danger mx-3">
        {{ session('failed') }}
    </div>
@endif
<div class="row mx-3 g-3">
    <div class="box px-5 py-4">
        <h1>{{ $blog -> title }}</h1>
        <div style="display: flex; flex-wrap: wrap; align-items: center;">
            <h6><span class="me-2" style="color: darkgray;">{{ $blog -> users -> full_name ?? 'Deleted User' }}<i class="bi bi-dash-lg ms-2"></i></span></h6>
            <span class="badge rounded-pill mb-2 me-2" style="background-color: thistle; color: blueviolet;">{{ $blog -> categories -> display_name ?? 'Miscellaneous'}}</span>
            @foreach($blog -> tags as $tag)
                <span class="badge rounded-pill mb-2 me-2" style="background-color: #d4ebf2; color: steelblue;">{{ $tag -> display_name }}</span>
            @endforeach
            <h6><span style="color: darkgray;"><i class="bi bi-dash-lg me-2"></i>{{ $blog -> published_at -> format('M d, Y') }}</span></h6>
        </div>
        <div class="mt-3">
            {!! $blog -> content !!}
        </div>
    </div>
    <h3>Comments ({{ $blog -> comments_count }})</h3>
    @foreach ($comments as $comment)
        <div class="box px-5 py-4 mx-2">
            <div class="row">
                <div class="col-md-11">
                    <div style="display: flex; flex-wrap: wrap; align-items: center;">
                        <h5 class="me-3"><strong>{{ $comment -> users -> full_name }}</strong></h5>
                        <h6>{{ $comment -> posted_at -> diffForHumans() }}</h6>
                    </div>
                    {{ $comment -> comment }}
                </div>
                <div class="col-md-1">
                    <form action="{{ route('comment.delete', ['blog_id' => $comment -> blog_id, 'comment_id' => $comment -> id]) }}" method="POST" id="deleteComment_{{ $comment -> id }}">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn float-end" style="color: red;" data-bs-toggle="modal" data-bs-target="#delete-comment-{{ $comment -> id }}">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <!--
            variable=[VARIABLE] is for passing string.
            :variable=[VARIABLE] is for passing php variables.
        -->
        <x-delete_popup 
            formID="deleteComment_{{ $comment -> id }}" 
            buttonID="delete-comment-{{ $comment -> id }}" 
            subject="comment" 
            :isSpecificSubject=false 
        />
    @endforeach
    <form action="{{ route('comment.post', ['id' => $blog -> id]) }}" method="POST" class="needs-validation" autocomplete="off">
        @csrf
        <div class="box px-5 py-4">
            <div class="col-md-3">
                <label for="select-user-field" class="form-label">Comment as...</label>
                <select class="form-select" id="select-user-field" name="commenter" required>
                    <option value="" selected disabled>Select User...</option>
                    @foreach($users as $user)
                        <option value="{{ $user -> id }}">{{ $user -> full_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-12">
                <textarea class="form-control mt-2" style="resize: none;" id="comment-field" name="comment" placeholder="Share your thoughts" rows="5"></textarea>
            </div>
            <button type="submit" class="btn btn-primary col-md-1 mt-2" style="color: white">Post Comment</button>
        </div>
    </form>
</div>
@endsection