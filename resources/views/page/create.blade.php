@extends('common.main')
@section('content')
<div style="text-align: left;">
    <h1><strong>Create Blog</strong></h1>
</div>

<hr>

<form action="{{ route('blog.add') }}" method="POST" class="row g-3 needs-validation" novalidate>
  @csrf

  <select class="form-select" aria-label="Default select example" name="author_id">
    <option selected>Choose an Author</option>
    <option value="" selected disabled>Choose an Author</option>
    @foreach($users as $user)
    <option value="{{$user->id}}">{{$user->fullname}}</option>
    @endforeach
  </select>

  <div class="mb-3" style="margin-top: 3.5%;">
    <label for="titleInput" class="form-label">Title</label>
    <input class="form-control" id="titleInput" placeholder="Enter the title here" required name="title">
  </div>

  <div class="mb-3">
    <label for="descriptInput" class="form-label">Description</label>
    <input class="form-control" id="descriptInput" placeholder="Enter the description here" required name="description">
  </div>

  <div class="mb-3">
    <label for="BodyInput" class="form-label">Body</label>
    <textarea class="form-control" id="BodyInput" rows="3" name="body"></textarea>
  </div>

  <button type="submit" class="btn btn-primary" style="color: white">Publish blog</button>
</form>

@endsection