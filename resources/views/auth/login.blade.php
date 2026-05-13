<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Login GIS Lansia</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{

            height:100vh;

            display:flex;

            justify-content:center;

            align-items:center;

            background:linear-gradient(
                135deg,
                #0f172a,
                #1e3a8a
            );

            font-family:Arial, Helvetica, sans-serif;

        }

        .login-container{

            width:950px;

            background:white;

            border-radius:20px;

            overflow:hidden;

            display:flex;

            box-shadow:0 10px 40px rgba(0,0,0,0.3);

        }

        .left-side{

            width:50%;

            background:linear-gradient(
                135deg,
                #2563eb,
                #1e40af
            );

            color:white;

            padding:60px;

            display:flex;

            flex-direction:column;

            justify-content:center;

            align-items:center;

            text-align:center;

        }

        .left-side img{

            width:130px;
            height:130px;

            border-radius:50%;

            background:white;

            padding:8px;

            object-fit:cover;

            margin-bottom:20px;

        }

        .left-side h1{

            font-weight:bold;

            margin-bottom:15px;

        }

        .left-side p{

            opacity:0.9;

        }

        .right-side{

            width:50%;

            padding:60px;

        }

        .right-side h2{

            font-weight:bold;

            margin-bottom:10px;

            color:#1e293b;

        }

        .right-side p{

            color:#64748b;

            margin-bottom:30px;

        }

        .form-control{

            height:50px;

            border-radius:10px;

        }

        .btn-login{

            height:50px;

            border-radius:10px;

            font-weight:bold;

            background:#2563eb;

            border:none;

        }

        .btn-login:hover{

            background:#1d4ed8;

        }

    </style>

</head>

<body>

<div class="login-container">

    <div class="left-side">

        <img src="{{ asset('logo/logo.png') }}">

        <h1>

            GIS LANSIA

        </h1>

        <p>

            Sistem Informasi Geografis Pendataan Lansia

        </p>

    </div>

    <div class="right-side">

        <h2>

            Selamat Datang

        </h2>

        <p>

            Silakan login untuk masuk ke sistem

        </p>

        @if ($errors->any())

            <div class="alert alert-danger">

                {{ $errors->first() }}

            </div>

        @endif

        <form action="{{ route('login.post') }}"
              method="POST">

            @csrf

            <div class="mb-3">

                <label class="form-label">

                    Email

                </label>

                <input type="email"
                       name="email"
                       class="form-control"
                       placeholder="Masukkan email"
                       required>

            </div>

            <div class="mb-4">

                <label class="form-label">

                    Password

                </label>

                <input type="password"
                       name="password"
                       class="form-control"
                       placeholder="Masukkan password"
                       required>

            </div>

            <button type="submit"
                    class="btn btn-primary btn-login w-100">

                <i class="fa fa-right-to-bracket"></i>

                Login

            </button>

        </form>

    </div>

</div>

</body>

</html>