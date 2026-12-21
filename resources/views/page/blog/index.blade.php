@extends('common.main')
@section('content')
<form action="{{ route('blog.create_get') }}" method="GET" class="d-flex justify-content-between align-items-center">
	<h1><strong>Blogs</strong></h1>
	<button type="submit" class="btn btn-primary">
		<span class="mx-5">New Blog</span>
	</button>
</form>
<form action="{{ route('blog.filter') }}" method="GET" class="row d-flex align-items-center px-1 pt-2" autocomplete="off">
	<div class="col-md-5">
		<div class="input-group">
			<span class="input-group-text"><i class="bi bi-search"></i></span>
			<input type="text" class="form-control" name="q" value="{{ request('q') }}">
		</div>
	</div>
	<div class="col-md-3">
		<select class="border form-select w-100 d-flex justify-content-between" name="user_id" style="color: dimgray;">
			<option value="0" selected>All authors</option>
			@forelse ($users as $user)
				<option value="{{ $user -> id }}" @selected(request('user_id') == $user->id)>{{ $user -> full_name }}</option>
			@empty
				<option value="" selected disabled>No authors found...</option>
			@endforelse
		</select>
	</div>
	<div class="col-md-3">
		<select class="border form-select w-100 d-flex justify-content-between" name="category_id" style="color: dimgray;">
			<option value="0" selected>All categories</option>
			@forelse ($categories as $category)
				<option value="{{ $category -> id }}" @selected(request('category_id') == $category->id)>{{ $category -> display_name }}</option>
			@empty
				<option value="" selected disabled>No categories found...</option>
			@endforelse
		</select>
	</div>
	<div class="col-md-1">
		<button type="submit" class="btn btn-primary w-100">
			Filter
		</button>
	</div>
</form>
<hr>
@if (session('success'))
	<div class="alert alert-success">
		{{ session('success') }}
	</div>
@elseif (session('no_blogs'))
	<div class="alert alert-danger">
		{{ session('no_blogs') }}
	</div>
@endif
<div class="row align-items-center p-2">
    @forelse ($blogs as $blog)
		<div class="col-md-4 mb-3">
			<div class="card w-100" style="height: 14rem;">
				<div class="card-body">
					@if ($blog -> categories)
						<span class="badge rounded-pill mb-2" style="background-color: thistle; color: blueviolet;">{{ $blog -> categories -> display_name }}</span>
					@endif
					<a href="{{ route('blog.read', ['id' => $blog -> id]) }}" style="text-decoration: none; color: #1c1c1c;">
						<h4 class="card-title">{{ $blog -> title }}</h4>
					</a>
					<p class="card-text px-2">{{ str($blog -> description) -> limit(90) }}</p>
				</div>
				<div class="card-footer text-body-secondary">
					<p class="card-subtitle text-body-secondary">
						<div class="float-start">
							<span class="pe-2">{{ str($blog -> users?->full_name ?? 'Deleted User') -> limit(20) }}</span>
							<i class="bi bi-dash-lg pe-2"></i>
							{{ $blog -> published_at -> format('M d') }}
						</div>
						<div class="float-end">
							<form action="{{ route('blog.delete', ['id' => $blog -> id]) }}" method="POST" id="deleteBlog_{{ $blog -> id }}">
								@csrf
								@method('DELETE')
								<a href="{{ route('blog.edit_get', ['id' => $blog -> id]) }}" class="card-link" style="color: blue; text-decoration: none;">Edit</a>
								<button type="button" class="btn btn-link" style="color: red; text-decoration: none;" data-bs-toggle="modal" data-bs-target="#delete-blog-{{ $blog -> id }}">Delete</button>
							</form>
						</div>
					</p>
				</div>
			</div>
		</div>
		<x-delete_popup 
			formID="deleteBlog_{{ $blog -> id }}" 
			buttonID="delete-blog-{{ $blog -> id }}" 
			subject="blog" 
			:isSpecificSubject=false 
		/>
	@empty
	<div class="p-5" style="text-align: center;">
		No blogs found...
	</div>
	@endforelse
</div>
<div class="d-flex justify-content-end" style="padding: 16px 32px;">
	{{ $blogs -> links() }}
</div>
@endsection