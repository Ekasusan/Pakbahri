<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>GIS Lansia</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>

        body{

            background:#f1f5f9;

            margin:0;

            padding:0;

            font-family:Arial, Helvetica, sans-serif;

        }

        .sidebar{

            width:260px;

            height:100vh;

            position:fixed;

            left:0;

            top:0;

            padding:20px;

            overflow-y:auto;

        }

        .logo{

            text-align:center;

            margin-bottom:30px;

        }

        .logo img{

            width:90px;
            height:90px;

            border-radius:50%;

            background:white;

            padding:5px;

            object-fit:cover;

        }

        .logo h4{

            color:white;

            margin-top:15px;

            font-weight:bold;

        }

        .sidebar a{

            display:block;

            color:white;

            text-decoration:none;

            padding:12px 15px;

            border-radius:12px;

            margin-bottom:10px;

            transition:0.3s;

        }

        .sidebar a:hover{

            background:rgba(255,255,255,0.1);

        }

        .sidebar a i{

            margin-right:10px;

        }

        .main-content{

            margin-left:260px;

            padding:30px;

        }

        .topbar{

            background:white;

            padding:15px 20px;

            border-radius:15px;

            box-shadow:0 2px 10px rgba(0,0,0,0.05);

            margin-bottom:25px;

            display:flex;

            justify-content:space-between;

            align-items:center;

        }

        .user-box{

            font-weight:bold;

        }

    </style>

</head>

<body>

<div class="sidebar"
     style="background:
     {{ (auth()->check() && (auth()->user()->role ?? null) === 'admin')
        ? '#b84c1a'
        : '#065f46' }};">

    <div class="logo">

        <img src="{{ asset('logo/logo.png') }}">

        <h4>

            GIS LANSIA

        </h4>

    </div>

    <a href="{{ route('dashboard') }}">

        <i class="fa fa-house"></i>
        Dashboard

    </a>

    <a href="{{ route('dashboard.petugas') }}">

        <i class="fa fa-user"></i>
        Dashboard Petugas

    </a>

    <a href="{{ route('lansia.index') }}">

        <i class="fa fa-users"></i>
        Data Lansia

    </a>

    <a href="{{ route('pengguna.index') }}">

        <i class="fa fa-user-gear"></i>
        Pengguna

    </a>

    <a href="{{ route('role.index') }}">

        <i class="fa fa-lock"></i>
        Peran & Izin

    </a>

    <a href="{{ route('website.index') }}">

        <i class="fa fa-globe"></i>
        Website

    </a>

    <form action="{{ route('logout') }}"
          method="POST">

        @csrf

        <button type="submit"
                class="btn btn-danger w-100 mt-3">

            <i class="fa fa-right-from-bracket"></i>

            Logout

        </button>

    </form>

</div>

<div class="main-content">

    <div class="topbar">

        <div>

            @if(auth()->check() && ((auth()->user()->role ?? null) === 'admin'))

                <h5 class="mb-0">

                    <i class="fa fa-user-shield text-primary"></i>

                    Selamat Datang Admin

                </h5>

                <small class="text-muted">

                    Anda login sebagai administrator sistem

                </small>

            @else

                <h5 class="mb-0">

                    <i class="fa fa-user text-success"></i>

                    Selamat Datang Petugas

                </h5>

                <small class="text-muted">

                    Anda login sebagai petugas pendataan

                </small>

            @endif

        </div>

        <div class="user-box">

            {{ auth()->user()?->name ?? '' }}

        </div>

    </div>

    @yield('content')

</div>

</body>

</html>