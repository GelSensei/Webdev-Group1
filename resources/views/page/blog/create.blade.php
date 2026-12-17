@extends('common.main')
@section('content')
<div style="text-align: left;">
	<h1><strong>Create Blog</strong></h1>
</div>
<hr>
<form action="{{ route('blog.create_post') }}" method="POST" class="needs-validation row g-3" autocomplete="off" novalidate>
	@csrf
	<div class="col-md-6">
		<label for="author-field" class="form-label">Author</label>
		<select class="form-select" id="author-field" name="author" required>
			@if ($users -> isNotEmpty())
				<option value="" selected disabled>Choose an Author...</option>
				@foreach ($users as $user)
					<option value="{{ $user -> id }}">{{ $user -> full_name }}</option>
				@endforeach
			@else
				<option value="" selected disabled>No authors found...</option>
			@endif
		</select>
		<div class="invalid-feedback">
			Please choose an author.
		</div>
	</div>
	<div class="col-md-6">
		<label for="category-field" class="form-label">Category</label>
		<select class="form-select" id="category-field" name="category">
			@if ($users -> isNotEmpty())
				<option value="" selected>No Category...</option>
				@foreach ($categories as $category)
					<option value="{{ $category -> id }}">{{ $category -> display_name }}</option>
				@endforeach
			@else
				<option value="" selected disabled>No categories found...</option>
			@endif
		</select>
		<div class="invalid-feedback">
			Something went wrong, please try again.
		</div>
	</div>
	<div class="col-md-12">
		<label for="title-field" class="form-label">Title</label>
		<input type="text" class="form-control" id="title-field" name="title" required>
		<div class="invalid-feedback">
			Please provide a title.
		</div>
	</div>
	<div class="col-md-12">
		<label for="description-field" class="form-label">Description</label>
		<input type="text" class="form-control" id="description-field" name="description" required>
		<div class="invalid-feedback">
			Please provide a description.
		</div>
	</div>
	<div class="col-md-12">
		<label for="category-field" class="form-label">Tags</label>
		<div id="category-field">
			@forelse ($tags as $tag)
				<div class="form-check form-check-inline">
					<input class="form-check-input" type="checkbox" id="tag-checkbox-{{ $tag -> id }}" name="blog_tags[]" value="{{ $tag -> id }}">
					<label class="form-check-label" for="tag-checkbox-{{ $tag -> id }}">{{ $tag -> display_name }}</label>
				</div>
			@empty
				<div class="form-check form-check-inline">
					<input class="form-check-input" type="checkbox" id="NULL" name="blog_tags[]" value="" checked disabled>
					<label class="form-check-label">No Tags Found</label>
				</div>
			@endforelse
		</div>
		<div class="invalid-feedback">
			Something went wrong, please try again.
		</div>
	</div>
	<div>
		<input type="hidden" id="content-input" name="content" required>
		<trix-toolbar id="my_toolbar"></trix-toolbar>
		<trix-editor toolbar="my_toolbar" input="content-input"></trix-editor>
		@error('content')
			<div class="text-danger small">{{ $message }}</div>
		@enderror
	</div>
	<button type="submit" class="btn btn-primary col-md-1 mx-2" style="color: white">Publish Blog</button>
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