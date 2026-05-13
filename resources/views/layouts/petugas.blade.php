<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>Petugas GIS Lansia</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>

        body{
            background:#ecfdf5;
        }

        .sidebar{

            width:260px;
            height:100vh;

            position:fixed;

            left:0;
            top:0;

            background:#065f46;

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

            background:#047857;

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

            PETUGAS

        </h4>

    </div>

    <a href="{{ route('dashboard.petugas') }}">

        <i class="fa fa-house"></i>
        Dashboard Petugas

    </a>

    <a href="{{ route('lansia.index') }}">

        <i class="fa fa-users"></i>
        Data Lansia

    </a>

</div>

<div class="main">

    <div class="alert alert-success">

        <h4>

            Selamat Datang Petugas

        </h4>

    </div>

    @yield('content')

</div>

</body>

</html>