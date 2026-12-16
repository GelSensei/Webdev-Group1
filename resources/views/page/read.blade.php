@extends('common.main')
@section('content')
<div style="text-align: left;">
	<h1><strong>Read Blog</strong></h1>
</div>
<hr>
@if (session('comment_posted'))
    <div class="alert alert-success mx-3">
        {{ session('comment_posted') }}
    </div>
@elseif (session('comment_deleted'))
    <div class="alert alert-success mx-3">
        {{ session('comment_deleted') }}
    </div>
@elseif (session('no_blogs'))
    <div class="alert alert-danger mx-3">
        {{ session('no_blogs') }}
    </div>
@elseif (session('no_comments'))
    <div class="alert alert-danger mx-3">
        {{ session('no_comments') }}
    </div>
@endif
<div class="row mx-3 g-3">
    <div class="box px-5 py-4">
        <h1>{{ $blog -> title }}</h1>
        <div style="display: flex; flex-wrap: wrap; align-items: center;">
            <h6><span class="me-2" style="color: darkgray;">{{ $blog -> users -> fullname }}<i class="bi bi-dash-lg ms-2"></i></span></h6>
            <span class="badge rounded-pill mb-2 me-2" style="background-color: thistle; color: blueviolet;">{{ $blog -> categories -> display_name }}</span>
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
                        <h5 class="me-3"><strong>{{ $comment -> users -> fullname }}</strong></h5>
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

        <!-- {{-- MODAL STARTS HERE

        <div class="modal fade" id="delete-comment-{{ $comment -> id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        {{ $comment -> blog_id }}
                        {{ $comment -> id }}
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" form="deleteComment_{{ $comment -> id }}">Save changes</button>
                    </div>
                </div>
            </div>
        </div>

        MODAL ENDS HERE --}} -->
    @endforeach
    <form action="{{ route('comment.post', ['id' => $blog -> id]) }}" method="POST" class="needs-validation" autocomplete="off">
        @csrf
        <div class="box px-5 py-4">
            <div class="col-md-3">
                <label for="select-user-field" class="form-label">Comment as...</label>
                <select class="form-select" id="select-user-field" name="commenter" required>
                    <option value="" selected disabled>Select User...</option>
                    @foreach($users as $user)
                        <option value="{{ $user -> id }}">{{ $user -> fullname }}</option>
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