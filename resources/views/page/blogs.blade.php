@extends('common.main')
@section('content')
<div style="text-align: left;">
    <h1><strong>Blogs</strong></h1>
</div>
<<<<<<< HEAD

<hr>

<div style="padding: 2%;">
  <table class="table">
    <thead>
      <tr>
        <th scope="col">title</th>
        <th scope="col">Description</th>
        <th scope="col">Author</th>
        <th scope="col">Created</th>
      </tr>
    </thead>

    <tbody>
      <tr>
        @forelse($blogs as $blog)
        <td>{{ $blog->title}}</td>
        <td>{{ $blog->description}}</td>
        <td>{{ $blog->author_name}}</td>
        <td>{{ $blog->created}}</td>
      </tr>
      @empty
      <tr>
          <td colspan="4">No blogs found.</td>
      </tr>
      @endforelse
    </tbody>
  </table>
=======
<hr>
@if(session('success'))
	<div class="alert alert-success">
		{{ session('success') }}
	</div>
@elseif(session('no_blogs'))
	<div class="alert alert-danger">
		{{ session('no_blogs') }}
	</div>
@endif
<div style="padding: 2%;">
    <table class="table">
        <thead>
            <tr>
                <th scope="col">Title</th>
                <th scope="col">Description</th>
                <th scope="col">Author</th>
                <th scope="col">Created</th>
                <th scope="col">Update</th>
				<th scope="col">Read</th>
            </tr>
        </thead>
        <tbody>
			<tr>
			@forelse($blogs as $blog)
				<td>{{ $blog -> title }}</td>
				<td>{{ $blog -> description }}</td>
				<td>{{ $blog -> users -> fullname }}</td>
				<td>{{ $blog -> published_at -> format('M d, Y') }}</td>
				<td><a href="{{ route('blog.updatePage', ['id' => $blog -> id]) }}">Link</a></td>
				<td><a href="{{ route('blog.read', ['id' => $blog -> id]) }}">Link</a></td>
			</tr>
			@empty
			<tr>
				<td colspan="6" style="text-align: center;">No blogs found.</td>
			</tr>
			@endforelse
        </tbody>
    </table>
>>>>>>> origin/Fedelis
</div>
@endsection