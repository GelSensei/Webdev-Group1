@extends('common.main')
@section('content')
<style>
  .badge-blog {
    background-color: #c4e1ff;
    color: #1f6cbf;
  }

  .badge-active {
    background-color: #c2f3cc;
    color: #46ad79;
  }

  .badge-inactive {
    background-color: #a5a5a5;
    color: white;
  }
</style>


<form action="{{ route('user.filter') }}" method="GET" class="row g-3">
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
      <div class="col-md-7">
          <input type="text" class="form-control" placeholder="Search name or email" name="searchuser" aria-label="First name">
      </div>

      <div class="col-md-3">
          <select class="form-select" name="filterstatus">
            <option value="">All Statuses</option>
            <option value="Active" {{ request('filterstatus') == 'Active' ? 'selected' : '' }}>Active</option>
            <option value="Inactive" {{ request('filterstatus') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
          </select>
      </div>
      
      <div class="col-md-1" style="text-align: center;">
          <button type="submit" class="btn btn-primary" style="color: white">Filter</button>
      </div>

      <div class="col-md-1" style="text-align: left;">
        <a href="{{route('user.list')}}" class="btn bg:white" style="color: Orange">Reset</a>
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
        <td class="text-left">
          @if($user->status == 'Active')
              <span class="badge rounded-pill badge-active">
                  {{ $user->status }}
              </span>
          @else
              <span class="badge rounded-pill badge-inactive">
                  {{ $user->status }}
              </span>
          @endif
        </td>
        <td class="text-left"><span class="badge rounded-pill badge-blog">{{ $user->blog_count}} post/s</span></td>
        <td>
          <div class="d-flex align-items-center gap-3">
            <a href="{{route('user.edit', $user->id)}}" class="nav-link" style="color: blue">Edit</a>
            <form action="{{ route('user.delete', $user->id) }}" method="POST"
              onsubmit="return confirm('Are you sure you want to delete this user?')">
                @csrf
                @method('DELETE')
              <button type="submit" class="nav-link border-0 bg-transparent p-0" style="color: red">
                  Delete
              </button>
            </form>
          </div>
        </td>
        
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