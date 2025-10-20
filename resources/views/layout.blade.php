<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css')}}">
    <title>Student Management</title>
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col md-12">
              <nav class="navbar navbar-expand-lg navbar-light bg-light">
                  <div class="container-fluid">
                      <a class="navbar-brand" href="#">Student Management</a>

                      <div class="d-flex">
                          @guest
                              <a href="{{ url('/login') }}" class="btn btn-primary me-3">Se connecter</a>
                          @endguest

                          @auth
                              <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                                  @csrf
                                  <button type="submit" class="btn btn-danger">Déconnexion</button>
                              </form>
                          @endauth
                      </div>
                  </div>
              </nav>

            </div>
        </div>
        <div class="row">
            <div class="col-md-3 p-0">
                <!-- The sidebar -->
                <div class="sidebar">
                  <a href="{{ url('/home') }}" class="{{ request()->is('home') ? 'active' : '' }}">Home</a>
                  <a href="{{ url('/students') }}" class="{{ request()->is('students*') ? 'active' : '' }}">Student</a>
                  <a href="{{ url('/teachers') }}" class="{{ request()->is('teachers*') ? 'active' : '' }}">Teacher</a>
                  <a href="{{ url('/courses') }}" class="{{ request()->is('courses*') ? 'active' : '' }}">Courses</a>
                  <a href="{{ url('/batches') }}" class="{{ request()->is('batches*') ? 'active' : '' }}">Batches</a>
                  <a href="{{ url('/enrollments') }}" class="{{ request()->is('enrollments*') ? 'active' : '' }}">Enrollments</a>
                </div>
            </div>
           <div class="col-md-9 p-0">   
              <div class="">
                @yield('content')
              </div>
            </div>

        </div>
    </div>  
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>  
</body>
</html>