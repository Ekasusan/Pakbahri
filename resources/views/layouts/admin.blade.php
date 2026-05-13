<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>Admin GIS Lansia</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>

        body{
            background:#f1f5f9;
        }

        .sidebar{

            width:260px;
            height:100vh;

            position:fixed;

            left:0;
            top:0;

            background:#1e293b;

            padding:20px;

        }

        .sidebar a{

            display:block;

            color:white;

            text-decoration:none;

            padding:12px;

            border-radius:10px;

            margin-bottom:10px;

        }

        .sidebar a:hover{

            background:#334155;

        }

        .main{

            margin-left:260px;

            padding:30px;

        }

    </style>

</head>

<body>

<div class="sidebar">

    <div class="text-center mb-4">

        <img src="{{ asset('logo/logo.png') }}"
             width="90">

        <h4 class="text-white mt-2">

            ADMIN

        </h4>

    </div>

    <a href="{{ route('dashboard') }}">

        <i class="fa fa-house"></i>
        Dashboard

    </a>

    <a href="{{ route('lansia.index') }}">

        <i class="fa fa-users"></i>
        Data Lansia

    </a>

    <a href="{{ route('pengguna.index') }}">

        <i class="fa fa-user"></i>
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

</div>

<div class="main">

    <div class="alert alert-primary">

        <h4>

            Selamat Datang Admin

        </h4>

    </div>

    @yield('content')

</div>

</body>

</html>