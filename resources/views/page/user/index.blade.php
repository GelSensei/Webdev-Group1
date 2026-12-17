@extends('common.main')
@section('content')
<style>
  	.badge-blog {
    	background-color: #c4e1ff;
		color: #1f6cbf;
	}

	.badge-active {
		background-color: #c2f3cc;
		color: #46ad79;
	}

	.badge-inactive {
		background-color: #a5a5a5;
		color: white;
	}
</style>
<form action="{{ route('user.filter') }}" method="GET" class="row g-3" autocomplete="off">
    @csrf
	<div class="d-flex justify-content-between align-items-center">
		<h1 class="mb-0"><strong>Users</strong></h1>
		<a href="{{ route('user.create_get') }}" class="btn btn-primary" style="color: white">Add user</a>
	</div>
    @if (session('success'))
		<div class="alert alert-success alert-dismissible fade show" role="alert">
			{{ session('success') }}
		</div>
	@elseif (session('failed'))
		<div class="alert alert-warning alert-dismissible fade show" role="alert">
			{{ session('failed') }}
		</div>
    @endif
	<hr>
	<div class="row g-2">
		<div class="col-md-7">
			<input type="text" class="form-control" placeholder="Search name or email" name="q" value="{{ request('q') }}" aria-label="First name">
		</div>
		<div class="col-md-3">
			<select class="form-select" aria-label="Default select example" name="status_id">
				<option value="" selected>Select all status</option>
					@foreach ($statuses as $status)
						<option value="{{ $status -> id }}" @selected(request('status_id') == $status->id)>{{ $status -> display_name }}</option>
					@endforeach
			</select>
		</div>
		<div class="col-md-1" style="text-align: center;">
			<button type="submit" class="btn btn-primary" style="color: white">Filter</button>
		</div>
		<div class="col-md-1" style="text-align: left;">
			<a href="{{ route('user.index') }}" class="btn bg:white" style="color: Orange">Reset</a>
		</div>
	</div>
</form>
<div style="padding: 2%;">
	<table class="table">
		<thead>
			<tr>
				<th scope="col">Name</th>
				<th scope="col">Email</th>
				<th scope="col">Status</th>
				<th scope="col">Blogs</th>
				<th scope="col"></th> <!-- PARA KUMPLETO YUNG LINE SA TAAS -->
			</tr>
		</thead>
		<tbody>
		@forelse ($users as $user)
			<tr>
				<td scope="row">{{ $user -> full_name }}</td>
				<td>{{ $user -> email }}</td>
				<td class="text-left">
					@if ($user -> status_id == 1)
						<span class="badge rounded-pill badge-active">Active</span>
					@else
						<span class="badge rounded-pill badge-inactive">Inactive</span>
					@endif
				</td>
				@if ($user -> blog_count < 2)
					<td class="text-left"><span class="badge rounded-pill badge-blog">{{ $user -> blog_count}} post</span></td>
				@else
					<td class="text-left"><span class="badge rounded-pill badge-blog">{{ $user -> blog_count}} posts</span></td>
				@endif
				<td>
					<div class="d-flex align-items-center">
						<a href="{{ route('user.edit_get', $user->id) }}" class="nav-link mx-3" style="color: blue">Edit</a>
						<form action="{{ route('user.delete', $user->id) }}" method="POST" id="deleteUser_{{ $user -> id }}">
							@csrf
							@method('DELETE')
						<button type="button" class="nav-link border-0 bg-transparent p-0 mx-3" style="color: red" data-bs-toggle="modal" data-bs-target="#delete-user-{{ $user -> id }}">
							Delete
						</button>
						</form>
					</div>
				</td>
			</tr>
			<x-delete_popup 
				formID="deleteUser_{{ $user -> id }}" 
				buttonID="delete-user-{{ $user -> id }}" 
				subject="user" 
				:isSpecificSubject=false 
			/>
		@empty
			<tr>
				<td colspan="5" style="text-align: center;">No user found.</td>
			</tr>
		@endforelse
		</tbody>
	</table>
</div>
<div class="fixed-bottom px-3 py-2 text-secondary d-flex flex-column">
	@foreach ($statuses as $status)
		@if ($status -> user_count < 2)
			<div>{{ $status -> user_count }} user, status: {{ $status -> display_name }}</div>
		@else
			<div>{{ $status -> user_count }} users, status: {{ $status -> display_name }}</div>
		@endif
	@endforeach
</div>
<div class="d-flex justify-content-end" style="padding: 16px 32px;">
	{{ $users -> links() }}
</div>
@endsection