@extends('common.main')
@section('content')
<div style="text-align: left;">
	<h1><strong>Create Blog</strong></h1>
</div>
<hr>
<form action="{{ route('blog.create') }}" method="POST" class="needs-validation row g-3" autocomplete="off">
	@csrf
	<div class="col-md-6">
		<label for="author-field" class="form-label">Author</label>
		<select class="form-select" id="author-field" name="author" required>
			<option value="" selected disabled>Choose an Author...</option>
			@foreach($users as $user)
				<option value="{{ $user -> id }}">{{ $user -> fullname }}</option>
			@endforeach
		</select>
	</div>
	<div class="col-md-6">
		<label for="category-field" class="form-label">Category</label>
		<select class="form-select" id="category-field" name="category">
			<option value="" selected>No Category...</option>
			@foreach($categories as $category)
				<option value="{{ $category -> id }}">{{ $category -> display_name }}</option>
			@endforeach
		</select>
	</div>
	<div class="col-md-12">
		<label for="title-field" class="form-label">Title</label>
		<input type="text" class="form-control" id="title-field" name="title" required>
	</div>
	<div class="col-md-12">
		<label for="description-field" class="form-label">Description</label>
		<input type="text" class="form-control" id="description-field" name="description" required>
	</div>
	<div class="col-md-12">
		<label for="category-field" class="form-label">Tags</label>
		<div id="category-field">
			@foreach($tags as $tag)
			<div class="form-check form-check-inline">
				<input class="form-check-input" type="checkbox" id="tag-checkbox-{{ $tag -> id }}" name="blog_tags[]" value="{{ $tag -> id }}">
				<label class="form-check-label" for="tag-checkbox-{{ $tag -> id }}">{{ $tag -> display_name }}</label>
			</div>	
			@endforeach
		</div>
	</div>
	<div>
		<input type="hidden" id="content-input" name="content" required>
		<trix-toolbar id="my_toolbar"></trix-toolbar>
		<trix-editor toolbar="my_toolbar" input="content-input"></trix-editor>
	</div>
	<button type="submit" class="btn btn-primary col-md-1" style="color: white">Publish Blog</button>
</form>	
@endsection