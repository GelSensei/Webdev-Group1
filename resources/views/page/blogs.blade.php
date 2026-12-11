@extends('common.main')
@section('content')
<div style="text-align: left;">
    <h1><strong>Blogs</strong></h1>
</div>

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
</div>
@endsection