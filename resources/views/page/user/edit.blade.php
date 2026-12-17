@extends('common.main')
@section('content')

<form action="{{ route('user.edit_put', ['id' => $user -> id]) }}" method="POST" class="needs-validation" autocomplete="off">
    @csrf
    @method('PUT')
    <div>
        <h1><strong>Edit user</strong></h1>
    </div>
    <hr>
    <div class="row g-3">
        <div class="col-md-7 mt-5">
            <label for="titleInput" class="form-label">Name</label>
            <input class="form-control" id="titleInput" placeholder="Enter your name here" name="full_name" value="{{ $user->full_name }}">
            @error('full_name')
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
                @if ($statuses -> isNotEmpty())
                    @foreach($statuses as $status)
                        @if ($user -> status_id == $status -> id)
                            <option value="{{ $status->id }}" selected>{{ $status -> display_name }}</option>
                        @else
                            <option value="{{ $status->id }}">{{ $status -> display_name }}</option>
                        @endif
                    @endforeach
                @else
                    <option value="" selected disabled>No statuses found...</option>
                @endif
            </select>
            @error('status')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>
        <div style="text-align: left;">
            <button type="submit" class="btn btn-primary" style="color: white">Save user</button>
            <a href="{{ route('user.index') }}" class="btn btn-secondary" style="color: white">Cancel</a>
        </div>
    </div>
</form>
@endsection