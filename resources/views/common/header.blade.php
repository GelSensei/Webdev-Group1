<nav class="navbar navbar-expand-lg" style="background-color: #ffddb9;">
  <div class="container-fluid">
    <a class="navbar-brand" href="{{route('welcome')}}">
        <img src="{{ asset('Ciallo.jpg') }}" class="img-fluid" alt="Ciallo~!" style="width: 45px; object-fit: cover; border-radius: 50%;"> MyBlog
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="{{route('user.list')}}">Users</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{route('blog.list')}}">Blogs</a>
        </li>
        <li class="nav-item">
<<<<<<< HEAD
          <a class="nav-link" href="{{route('blog.add')}}">New blog</a>
=======
          <a class="nav-link" href="{{route('blog.createPage')}}">New blog</a>
>>>>>>> origin/Fedelis
        </li>
      </ul>
    </div>
  </div>
</nav>