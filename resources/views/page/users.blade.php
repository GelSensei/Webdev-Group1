@extends('common.main')
@section('content')
<div style="text-align: left;">
    <h1><strong>Users</strong></h1>
</div>
<<<<<<< HEAD

<hr>

<form action="{{ route('user.add') }}" method="POST" class="row g-3 needs-validation" novalidate>
    @csrf

  <div class="row g-2";>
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
        <th scope="col">Blogs</th>
      </tr>
    </thead>

    <tbody>
      @forelse($users as $user)
      <tr>
        <td scope="row">{{$user->fullname}}</td>
        <td>{{$user->email}}</td>
        <td>{{ $user->blog_count}}</td>
      </tr>
      @empty
            <tr>
                <td colspan="3">No user found.</td>
            </tr>
            @endforelse
    </tbody>
  </table>
=======
<hr>
<form action="{{ route('user.create') }}" method="POST" class="needs-validation">
    @csrf
    <div class="row g-2";>
        <div class="col-md-5">
            <input type="text" class="form-control" placeholder="Name" name="fullname" aria-label="First name" required>
        </div>
        <div class="col-md-5">
            <input type="text" class="form-control" placeholder="Email" name="email" aria-label="Last name" required>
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
                <th scope="col">Blogs</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
                <tr>
                    <td scope="row">{{ $user -> fullname }}</td>
                    <td>{{ $user -> email }}</td>
                    <td>{{ $user -> blog_count}}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" style="text-align: center;">No user found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
>>>>>>> origin/Fedelis
</div>

@endsection