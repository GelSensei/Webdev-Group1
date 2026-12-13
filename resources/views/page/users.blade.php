@extends('common.main')
@section('content')
<form action="{{ route('user.add') }}" method="POST" class="row g-3 needs-validation">
    @csrf

  <div class="d-flex justify-content-between align-items-center">
      <h1 class="mb-0"><strong>Users</strong></h1>
      <a href="{{ route('user.add') }}" class="btn btn-primary" style="color: white">Add user</a>
  </div>

    @if (session('success'))
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
      </div>
    @endif

  <hr>

  <div class="row g-2">
      <div class="col-md-5">
          <input type="text" class="form-control" placeholder="Name" name="fullname" aria-label="First name">
      </div>
      <div class="col-md-5">
          <input type="text" class="form-control" placeholder="Email" name="email" aria-label="Last name">
      </div>
      <div class="col-md-2" style="text-align: center;">
          <button type="submit" class="btn btn-primary" style="color: white">Save user</button>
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
      </tr>
    </thead>

    <tbody>
      @forelse($users as $user)
      <tr>
        <td scope="row">{{$user->fullname}}</td>
        <td>{{$user->email}}</td>
        <td class="text-left"><span class="badge rounded-pill bg-primary">{{$user->status_name}}</span></td>
        <td class="text-left"><span class="badge badge-blog">{{ $user->blog_count}}</span></td>
      </tr>
      @empty
            <tr>
                <td colspan="3">No user found.</td>
            </tr>
            @endforelse
    </tbody>
  </table>
</div>

@endsection