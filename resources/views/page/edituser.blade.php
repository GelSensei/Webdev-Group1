@extends('common.main')
@section('content')

<form action="{{ route('user.edit', $user->id) }}" method="POST" class="row g-3 needs-validation">
    @csrf
    @method('PUT')

    <div>
      <h1><strong>Edit user</strong></h1>
    </div>

    <hr>
    
    <div class="row g-2">

        <div class="col-md-7" style="margin-top: 3.5%;">
            <label for="titleInput" class="form-label">Name</label>
            <input class="form-control" id="titleInput" placeholder="Enter your name here" name="fullname" value="{{ $user->fullname }}">
            @error('fullname')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-7">
            <label for="titleInput" class="form-label">Email</label>
            <input class="form-control" id="titleInput" placeholder="Enter your email here" name="email" value="{{ $user->email }}">
            @error('email')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>
        

        <div class="col-md-7">
            <label for="titleInput" class="form-label">Status</label>
        <select class="form-select" aria-label="Default select example" name="status">
            <option value="">Change Status</option>
            <option value="Active" {{ request('filterstatus') == 'Active' ? 'selected' : '' }}>Active</option>
            <option value="Inactive" {{ request('filterstatus') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
        </div>
    </div>

    <div style="text-align: left;">
          <button type="submit" class="btn btn-primary" style="color: white">Save user</button>
          <a href="{{ route('user.list') }}" class="btn btn-secondary" style="color: white">Cancel</a>
      </div>

        

</form>

@endsection