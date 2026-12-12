<nav class="navbar navbar-expand-lg" style="background-color: #ffefdf; padding-left: 5%; padding-right: 10%;" >
  <div class="container-fluid">
    <a class="navbar-brand" href="{{route('welcome')}}">
        <img src="{{ asset('Ciallo.jpg') }}" class="img-fluid me-2" alt="Ciallo~!" style="width: 40px; object-fit: cover; border-radius: 50%;"><strong>MyBlog</strong> 
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <! The following are Navbar options that will be displayed on the right side of the navbar.>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="{{route('user.list')}}">Users</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="{{route('blog.list')}}">Blogs</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="{{route('blog.add')}}">New blog</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="">Trash</a>
        </li>

      </ul>
    </div>
  </div>
</nav>