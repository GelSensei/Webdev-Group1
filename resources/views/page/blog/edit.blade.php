@extends('common.main')
@section('content')
<div style="text-align: left;">
	<h1><strong>Edit Blog</strong></h1>
</div>
<hr>
<form action="{{ route('blog.edit_put', ['id' => $blog -> id]) }}" method="POST" class="needs-validation row g-3" autocomplete="off" novalidate>
	@csrf
	@method('PUT')
	<div class="col-md-6">
		<label for="author-field" class="form-label">Author</label>
		<select class="form-select" id="author-field" name="author" required>
		<option value="" disabled>Choose an Author...</option>
		@if ($users -> isNotEmpty())
			@foreach ($users as $user)
				@if ($user -> id == $blog -> user_id)
					<option value="{{ $user -> id }}" selected>{{ $user -> full_name }}</option>
				@else
					<option value="{{ $user -> id }}">{{ $user -> full_name }}</option>
				@endif
			@endforeach
		@else
			<option value="" selected disabled>No users found...</option>
		@endif
		</select>
	</div>
	<div class="col-md-6">
		<label for="category-field" class="form-label">Category</label>
		<select class="form-select" id="category-field" name="category">
		<option value="">Choose a Category...</option>
		@if ($categories -> isNotEmpty())
			@foreach ($categories as $category)
				@if ($category -> id == $blog -> category_id)
					<option value="{{ $category -> id }}" selected>{{ $category -> display_name }}</option>
				@else
					<option value="{{ $category -> id }}">{{ $category -> display_name }}</option>
				@endif
			@endforeach
		@else
			<option value="" selected disabled>No categories found...</option>
		@endif
		</select>
	</div>
	<div class="col-md-12">
		<label for="title-field" class="form-label">Title</label>
		<input type="text" class="form-control" id="title-field" name="title" value="{{ $blog -> title }}" required>
	</div>
	<div class="col-md-12">
		<label for="description-field" class="form-label">Description</label>
		<input type="text" class="form-control" id="description-field" name="description" value="{{ $blog -> description }}" required>
	</div>
	<div class="col-md-12">
		<label for="category-field" class="form-label">Tags</label>
		<div id="category-field">
		@forelse ($tags as $tag)
			@if ($blog -> tags() -> pluck('tag_id') -> contains($tag -> id))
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
		@empty
				<div class="form-check form-check-inline">
					<input class="form-check-input" type="checkbox" id="NULL" name="blog_tags[]" value="" checked disabled>
					<label class="form-check-label">No Tags Found</label>
				</div>
		@endforelse
		</div>
	</div>
	<div>
		<input type="hidden" id="content-input" name="content" value="{{ $blog -> content }}" required>
		<trix-toolbar id="my_toolbar"></trix-toolbar>
		<trix-editor toolbar="my_toolbar" input="content-input"></trix-editor>
		@error('content')
			<div class="text-danger small">{{ $message }}</div>
		@enderror
	</div>
	<button type="submit" class="btn btn-primary col-md-1 mx-2" style="color: white">Save Changes</button>
</form>
<script>
    // Na-🐄 from bootstrap
    (() => {
    'use strict'
    const forms = document.querySelectorAll('.needs-validation')
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
        if (!form.checkValidity()) {
            event.preventDefault()
            event.stopPropagation()
        }
        form.classList.add('was-validated')
        }, false)
    })
    })()
</script>
@endsection