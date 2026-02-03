<!doctype html>
<html lang="en">
  <head>

     @stack('styles')
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css"
     integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">

    <title>{{ $title }}</title>

    <!-- Blue Theme (Global) -->
    <style>
      :root{
        /* Palet biru */
        --blue-900:#0B2E5F;
        --blue-800:#0E3A75;
        --blue-700:#0F4C81;
        --blue-600:#1463FF;
        --blue-500:#2D7CFF;
        --blue-100:#EAF2FF;

        --text:#0f172a;
        --muted:#64748b;
        --border:#dbe7ff;

        --radius:16px;
      }

      /* Base */
      body{
        background: linear-gradient(180deg, var(--blue-100) 0%, #ffffff 45%);
        color: var(--text);
      }
      a{ color: var(--blue-700); }
      a:hover{ color: var(--blue-600); }

      /* Override Bootstrap "primary" look (Bootstrap 4 tidak pakai CSS vars, jadi override class) */
      .btn-primary{
        background-color: var(--blue-600) !important;
        border-color: var(--blue-600) !important;
      }
      .btn-primary:hover{
        background-color: #0F56E6 !important;
        border-color: #0F56E6 !important;
      }
      .btn-outline-primary{
        color: var(--blue-600) !important;
        border-color: var(--blue-600) !important;
      }
      .btn-outline-primary:hover{
        background-color: var(--blue-600) !important;
        border-color: var(--blue-600) !important;
        color:#fff !important;
      }

      /* Background & text helpers */
      .bg-primary{ background-color: var(--blue-600) !important; }
      .text-primary{ color: var(--blue-600) !important; }
      .border-primary{ border-color: var(--blue-600) !important; }

      /* Cards jadi lebih modern + nyambung sama nuansa biru */
      .card{
        border: 1px solid rgba(20, 99, 255, .10);
        border-radius: var(--radius);
        box-shadow: 0 10px 30px rgba(15, 76, 129, .08);
      }

      /* Navbar (jika di menu kamu pakai .navbar) */
      .navbar{
        background: rgba(255,255,255,.85) !important;
        backdrop-filter: blur(10px);
        border-bottom: 1px solid rgba(20, 99, 255, .12);
      }
      .navbar .navbar-brand{
        font-weight: 800;
        color: var(--blue-900) !important;
      }
      .navbar .nav-link{
        color: var(--blue-800) !important;
        font-weight: 600;
      }
      .navbar .nav-link:hover{
        color: var(--blue-600) !important;
      }

      /* Footer (jika di footer kamu pakai <footer> atau .footer) */
      footer, .footer{
        background: #ffffff;
        border-top: 1px solid rgba(20, 99, 255, .12);
        color: var(--muted);
      }
    </style>
  </head>

  <body>
    @include('layouts.menu')

    <!-- Konten di depannya diberikan @ sama yield-->
    @yield('content')
    <!-- Sampai sini -->

    @include('layouts.footer')

    <!-- Option 1: jQuery and Bootstrap Bundle (includes Popper) -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"
     integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js"
     integrity="sha384-ho+j7jyWK8fNQe+A12Hb8AhRq26LrZ/JpcUGGOn+Y7RsweNrtN/tE3MoK7ZeZDyx" crossorigin="anonymous"></script>
  </body>
</html>
