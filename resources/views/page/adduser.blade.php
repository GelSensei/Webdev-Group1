@extends('common.main')
@section('content')

<form action="{{ route('user.add') }}" method="POST" class="row g-3 needs-validation" novalidate>
    @csrf
    <div>
      <h1><strong>Add user</strong></h1>
    </div>

    <hr>
    

    <div class="mb-3" style="margin-top: 3.5%;">
        <label for="titleInput" class="form-label">Name</label>
        <input class="form-control" id="titleInput" placeholder="Enter your name here" required name="fullname">
    </div>

    <div class="mb-3">
        <label for="titleInput" class="form-label">Email</label>
        <input class="form-control" id="titleInput" placeholder="Enter your email here" name="email">
    </div>

    <div class="mb-3">
        <label for="titleInput" class="form-label">Status</label>
    <select class="form-select" aria-label="Default select example" name="author_id">
        @foreach($statuses as $status)
            <option value="{{$status->id}}">{{$status->display_name}}</option>
        @endforeach
    </select>
    </div>

    <div style="text-align: left;">
          <button type="submit" class="btn btn-primary" style="color: white">Save user</button>
          <a href="{{ route('user.list') }}" class="btn btn-secondary" style="color: white">Back</a>
      </div>

    

</form>

@endsection