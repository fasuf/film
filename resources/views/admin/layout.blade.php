<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Dashboard') - OneMovies Admin</title>

    <link href="{{ asset('template/css/bootstrap.css') }}" rel="stylesheet">
    <link href="{{ asset('template/css/font-awesome.min.css') }}" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #333;
        }
        .navbar-admin {
            background-color: #212121;
            border-radius: 0;
            border: none;
            margin-bottom: 0;
            border-bottom: 3px solid #FF8D1B;
        }
        .navbar-admin .navbar-brand {
            color: #fff;
            font-weight: bold;
            font-size: 20px;
        }
        .navbar-admin .navbar-brand span {
            color: #FF8D1B;
        }
        .navbar-admin .navbar-nav > li > a {
            color: #ddd;
        }
        .navbar-admin .navbar-nav > li > a:hover {
            color: #FF8D1B;
            background: transparent;
        }
        .admin-sidebar {
            background: #fff;
            min-height: calc(100vh - 53px);
            border-right: 1px solid #e0e0e0;
            padding: 20px 0;
            box-shadow: 2px 0 5px rgba(0,0,0,0.03);
        }
        .admin-sidebar ul.nav > li > a {
            color: #444;
            padding: 12px 20px;
            font-size: 14px;
            font-weight: 500;
            border-left: 4px solid transparent;
            transition: all 0.2s;
        }
        .admin-sidebar ul.nav > li > a:hover,
        .admin-sidebar ul.nav > li.active > a {
            color: #FF8D1B;
            background-color: #fff8f0;
            border-left-color: #FF8D1B;
        }
        .admin-sidebar ul.nav > li > a i {
            width: 24px;
            margin-right: 8px;
            font-size: 16px;
        }
        .admin-sidebar .sidebar-logout {
            padding: 15px 20px;
            margin-top: 20px;
            border-top: 1px solid #eee;
        }
        .admin-content {
            padding: 30px;
        }
        .panel-admin {
            border: none;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            border-radius: 4px;
            background: #fff;
            margin-bottom: 25px;
        }
        .panel-admin > .panel-heading {
            background-color: #fff;
            border-bottom: 1px solid #eee;
            padding: 15px 20px;
            font-weight: bold;
            font-size: 16px;
        }
        .panel-admin > .panel-body {
            padding: 20px;
        }
        .stat-card {
            background: #fff;
            border-radius: 4px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            border-left: 4px solid #FF8D1B;
            transition: transform 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-2px);
        }
        .stat-card .stat-icon {
            font-size: 36px;
            color: #FF8D1B;
            float: right;
            opacity: 0.8;
        }
        .stat-card .stat-number {
            font-size: 28px;
            font-weight: bold;
            color: #212121;
            margin: 5px 0 0;
        }
        .stat-card .stat-label {
            font-size: 13px;
            color: #777;
            text-transform: uppercase;
            font-weight: 600;
        }
        .table > thead > tr > th {
            background-color: #fafafa;
            border-bottom: 2px solid #eee;
            color: #555;
            font-size: 13px;
        }
        .table > tbody > tr > td {
            vertical-align: middle;
            font-size: 14px;
        }
        .btn-action {
            margin-right: 5px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-admin">
        <div class="container-fluid">
            <div class="navbar-header">
                <a class="navbar-brand" href="{{ route('admin.dashboard') }}">One<span>Movies</span> Admin</a>
            </div>
            <ul class="nav navbar-nav navbar-right">
                <li><a href="{{ route('home') }}" target="_blank"><i class="fa fa-external-link"></i> Lihat Website</a></li>
                <li class="dropdown">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown"><i class="fa fa-user"></i> {{ Auth::user()->name }} <span class="caret"></span></a>
                    <ul class="dropdown-menu">
                        <li>
                            <form action="{{ route('logout') }}" method="POST" style="padding: 3px 20px;">
                                @csrf
                                <button type="submit" style="background: none; border: none; padding: 0; color: #333; cursor: pointer;">
                                    <i class="fa fa-sign-out"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-sm-3 col-md-2 admin-sidebar">
                <ul class="nav nav-pills nav-stacked">
                    <li class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <a href="{{ route('admin.dashboard') }}"><i class="fa fa-dashboard"></i> Dashboard</a>
                    </li>
                    <li class="{{ request()->routeIs('admin.films.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.films.index') }}"><i class="fa fa-film"></i> Film</a>
                    </li>
                    <li class="{{ request()->routeIs('admin.casts.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.casts.index') }}"><i class="fa fa-users"></i> Cast</a>
                    </li>
                    <li class="{{ request()->routeIs('admin.genres.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.genres.index') }}"><i class="fa fa-tags"></i> Genre</a>
                    </li>
                    <li class="{{ request()->routeIs('admin.perans.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.perans.index') }}"><i class="fa fa-user-secret"></i> Peran</a>
                    </li>
                    <li class="{{ request()->routeIs('admin.kritiks.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.kritiks.index') }}"><i class="fa fa-comments"></i> Komentar</a>
                    </li>
                    <li class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <a href="{{ route('admin.users.index') }}"><i class="fa fa-user"></i> User</a>
                    </li>
                </ul>

                <div class="sidebar-logout">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-default btn-block btn-sm" onclick="return confirm('Apakah Anda yakin ingin logout?')">
                            <i class="fa fa-sign-out"></i> Logout
                        </button>
                    </form>
                </div>
            </div>

            <!-- Content Area -->
            <div class="col-sm-9 col-md-10 admin-content">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        <i class="fa fa-check-circle"></i> {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        <i class="fa fa-exclamation-circle"></i> {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        <strong><i class="fa fa-exclamation-triangle"></i> Terdapat kesalahan input:</strong>
                        <ul style="margin-top: 5px; margin-bottom: 0; padding-left: 20px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <script src="{{ asset('template/js/jquery-2.1.4.min.js') }}"></script>
    <script src="{{ asset('template/js/bootstrap.min.js') }}"></script>
</body>
</html>
