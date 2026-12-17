@extends('common.main')
@section('content')

<form action="{{ route('user.create_post') }}" method="POST" class="needs-validation" autocomplete="off">
    @csrf
    <div>
        <h1><strong>Add user</strong></h1>
    </div>
    <hr>
    <div class="row g-3">
        <div class="col-md-7 mt-5">
            <label for="titleInput" class="form-label">Name</label>
            <input class="form-control" id="titleInput" placeholder="Enter your name here" name="full_name">
            @error ('full_name')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-7">
            <label for="titleInput" class="form-label">Email</label>
            <input class="form-control" id="titleInput" placeholder="Enter your email here" name="email">
            @error ('email')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-7">
            <label for="titleInput" class="form-label">Status</label>
        <select class="form-select" aria-label="Default select example" name="status">
            @if ($statuses -> isNotEmpty())
                <option value="" selected disabled>Select status...</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status -> id }}">{{ $status -> display_name }}</option>
                @endforeach
            @else
                <option value="" selected disabled>No statuses found...</option>
            @endif
        </select>
        @error ('status')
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