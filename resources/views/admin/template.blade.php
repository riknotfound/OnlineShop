<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href={{ asset('asset/bootstrap/css/bootstrap.min.css') }}>
    <link rel="stylesheet" href={{ asset('asset/fontawesome/css/all.min.css') }}>
    <link rel="stylesheet" href="{{ asset('asset/style.css') }}">
</head>
<body>
       <nav class="navbar navbar-expand-sm navbar-dark bg-secondary fixed-top">
            <div class="container">
              <a class="navbar-brand" href="javascript:void(0)">RikStore</a>
              <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mynavbar">
                <span class="navbar-toggler-icon"></span>
              </button>
              <div class="collapse navbar-collapse" id="mynavbar">
                <ul class="navbar-nav me-auto">
                  <li class="nav-item">
                    <a class="nav-link" href="/administrator/member">member</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="/administrator/category">Category</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="administrator/product">Product</a>
                  </li>
                </ul>
              </div>

              <div class="dropdown">
                <a href="#" data-bs-toggle="dropdown">
                        <i class="fa-solid fa-user" style="font-size: 25px"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><hr class="dropdown-divider"></li>
                    <li class="d-flex align-items-center ps-2">
                        <i class="fa-solid fa-user"></i>
                        <a class="dropdown-item" href="/profil">Profile</a>
                    <li><hr class="dropdown-divider"></li>
                    <li class="d-flex align-items-center ps-2">
                        <i class="fa-solid fa-bars"></i>
                        <a class="dropdown-item" href="#">Settings</a>
                    <li><hr class="dropdown-divider"></li>
                    <li class="d-flex align-items-center ps-2">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <a class="dropdown-item" href="/administrator/logout">Logout</a>
                    </li>
                </ul>
              </div>

              </div>
            </div>
          </nav>

    </div>
    @yield('content')
</body>
</html>
<script src="{{ asset('asset/bootstrap/js/bootstrap.min.js') }}"></script>
