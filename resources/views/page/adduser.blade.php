@extends('common.main')
@section('content')

<form action="{{ route('user.add') }}" method="POST" class="row g-3 needs-validation">
    @csrf
    <div>
      <h1><strong>Add user</strong></h1>
    </div>

    <hr>
    
    <div class="row g-2">

        <div class="col-md-7" style="margin-top: 3.5%;">
            <label for="titleInput" class="form-label">Name</label>
            <input class="form-control" id="titleInput" placeholder="Enter your name here" required name="fullname">
        </div>

        <div class="col-md-7">
            <label for="titleInput" class="form-label">Email</label>
            <input class="form-control" id="titleInput" placeholder="Enter your email here" required name="email">
        </div>

        <div class="col-md-7">
            <label for="titleInput" class="form-label">Status</label>
        <select class="form-select" aria-label="Default select example" name="status">
            @foreach($statuses as $status)
                <option value="{{$status->id}}">{{$status->display_name}}</option>
            @endforeach
        </select>
        </div>
    </div>

    <div style="text-align: left;">
          <button type="submit" class="btn btn-primary" style="color: white">Save user</button>
          <a href="{{ route('user.list') }}" class="btn btn-secondary" style="color: white">Back</a>
      </div>

        

</form>

@endsection