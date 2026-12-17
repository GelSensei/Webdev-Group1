@extends('common.main')
@section('content')
<div style="text-align: left;">
	<h1><strong>Trash</strong></h1>
</div>
<hr>
<div>
    <h3 style="text-align: left;">Users</h3>
    <div class="row g-1 px-3">
        @forelse ($users as $user)
            <div class="col-md-10">
                <span class="me-2" style="font-size: 16px;">{{ $user -> full_name }}</span>
                <span class="text-secondary">deleted {{ $user -> deleted_at -> diffForHumans() }}.</span>
            </div>
            <div class="col-md-1">
                <form action="{{ route('trash.user_restore', ['id' => $user -> id]) }}" method="POST" id="restoreUser_{{ $user -> id }}">
                @csrf
                @method('PATCH')
                    <button type="button" class="btn btn-link" style="color: green; text-decoration: none;" data-bs-toggle="modal" data-bs-target="#restore-user-{{ $user -> id }}">Restore</button>
                </form>
                <x-delete_forever 
                    formID="restoreUser_{{ $user -> id }}" 
                    buttonID="restore-user-{{ $user -> id }}" 
                    subject="blog"
                    :isDelete=false
                />
            </div>
            <div class="col-md-1">
                <form action="{{ route('trash.user_delete', ['id' => $user -> id]) }}" method="POST" id="deleteUser_{{ $user -> id }}">
                @csrf
                @method('DELETE')
                    <button type="button" class="btn btn-link" style="color: red; text-decoration: none;" data-bs-toggle="modal" data-bs-target="#delete-user-{{ $user -> id }}">Delete forever</button>
                </form>
                <x-delete_forever 
                    formID="deleteUser_{{ $user -> id }}" 
                    buttonID="delete-user-{{ $user -> id }}" 
                    subject="user"
                    :isDelete=true
                />
            </div>
        @empty
            <div class="col-md-12" style="text-align: center;">
                No users found...
            </div>
        @endforelse
    </div>
    <h3 style="text-align: left;">Blogs</h3>
    <div class="row g-1 px-3">
        @forelse ($blogs as $blog)
            <div class="col-md-10">
                <span class="me-2" style="font-size: 16px;">{{ $blog -> title }}</span>
                <span class="text-secondary">by {{ $blog -> users -> full_name }} deleted {{ $blog -> deleted_at -> diffForHumans() }}.</span>
            </div>
            <div class="col-md-1">
                <form action="{{ route('trash.blog_restore', ['id' => $blog -> id]) }}" method="POST" id="restoreBlog_{{ $blog -> id }}">
                @csrf
                @method('PATCH')
                    <button type="button" class="btn btn-link" style="color: green; text-decoration: none;" data-bs-toggle="modal" data-bs-target="#restore-blog-{{ $blog -> id }}">Restore</button>
                </form>
                <x-delete_forever 
                    formID="restoreBlog_{{ $blog -> id }}" 
                    buttonID="restore-blog-{{ $blog -> id }}" 
                    subject="blog"
                    :isDelete=false
                />
            </div>
            <div class="col-md-1">
                <form action="{{ route('trash.blog_delete', ['id' => $blog -> id]) }}" method="POST" id="deleteBlog_{{ $blog -> id }}">
                @csrf
                @method('DELETE')
                    <button type="button" class="btn btn-link" style="color: red; text-decoration: none;" data-bs-toggle="modal" data-bs-target="#delete-blog-{{ $blog -> id }}">Delete forever</button>
                </form>
                <x-delete_forever 
                    formID="deleteBlog_{{ $blog -> id }}" 
                    buttonID="delete-blog-{{ $blog -> id }}" 
                    subject="blog"
                    :isDelete=true
                />
            </div>
        @empty
            <div class="col-md-12" style="text-align: center;">
                No blogs found...
            </div>
        @endforelse
    </div>
</div>
@endsection