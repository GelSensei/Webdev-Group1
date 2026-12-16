@extends('common.main')
@section('content')
<div style="text-align: left;">
	<h1><strong>Edit Blog</strong></h1>
</div>
<hr>
<form action="{{ route('blog.update', ['id' => $blog -> id]) }}" method="POST" class="needs-validation row g-3" autocomplete="off">
	@csrf
	@method('PUT')
	<div class="col-md-6">
		<label for="author-field" class="form-label">Author</label>
		<select class="form-select" id="author-field" name="author" required>
		<option value="" disabled>Choose an Author...</option>
		@foreach($users as $user)
			@if ($user -> id == $blog -> id)
				<option value="{{ $user -> id }}" selected>{{ $user -> fullname }}</option>
			@else
				<option value="{{ $user -> id }}">{{ $user -> fullname }}</option>
			@endif
		@endforeach
		</select>
	</div>
	<div class="col-md-6">
		<label for="category-field" class="form-label">Category</label>
		<select class="form-select" id="category-field" name="category">
		<option value="" disabled>Choose a Category...</option>
		@foreach($categories as $category)
			@if ($category -> id == $blog -> blog_category_id)
				<option value="{{ $category -> id }}" selected>{{ $category -> display_name }}</option>
			@else
				<option value="{{ $category -> id }}">{{ $category -> display_name }}</option>
			@endif
		@endforeach
		</select>
	</div>
	<div class="col-md-12">
		<label for="title-field" class="form-label">Title</label>
		<input type="text" class="form-control" id="title-field" name="title" value="{{ old('title', $blog -> title) }}" required>
	</div>
	<div class="col-md-12">
		<label for="description-field" class="form-label">Description</label>
		<input type="text" class="form-control" id="description-field" name="description" value="{{ old('description', $blog -> description) }}" required>
	</div>
	<div class="col-md-12">
		<label for="category-field" class="form-label">Tags</label>
		<div id="category-field">
		@foreach($tags as $tag)
			@if($blog -> tags() -> pluck('blog_tags_id') -> contains($tag -> id))
				<div class="form-check form-check-inline">
					<input class="form-check-input" type="checkbox" id="tag-checkbox-{{ $tag -> id }}" name="blog_tags[]" value="{{ $tag -> id }}" checked>
					<label class="form-check-label" for="tag-checkbox-{{ $tag -> id }}">{{ $tag -> display_name }}</label>
				</div>
			@else
				<div class="form-check form-check-inline">
					<input class="form-check-input" type="checkbox" id="tag-checkbox-{{ $tag -> id }}" name="blog_tags[]" value="{{ $tag -> id }}">
					<label class="form-check-label" for="tag-checkbox-{{ $tag -> id }}">{{ $tag -> display_name }}</label>
				</div>
			@endif
		@endforeach
		</div>
	</div>
	<div>
		<input type="hidden" id="content-input" name="content" value="{{ old('content', $blog -> content) }}" required>
		<trix-toolbar id="my_toolbar"></trix-toolbar>
		<trix-editor toolbar="my_toolbar" input="content-input"></trix-editor>
	</div>
	<button type="submit" class="btn btn-primary col-md-1" style="color: white">Save Changes</button>
</form>
@endsection