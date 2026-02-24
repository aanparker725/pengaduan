<!DOCTYPE html>
<html>
<head>
    <title>Sistem Pengaduan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body{
            background: linear-gradient(135deg, #667eea, #764ba2);
            min-height:100vh;
            padding:40px;
        }

        .container{
            background:white;
            padding:30px;
            border-radius:20px;
            box-shadow:0 15px 40px rgba(0,0,0,0.1);
        }

        h2{
            margin-bottom:25px;
            font-weight:600;
        }

        /* Statistik Card */
        .card-grid{
            display:grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap:20px;
            margin-bottom:30px;
        }

        .card{
            padding:25px;
            border-radius:15px;
            color:white;
            text-align:center;
            transition:0.3s;
        }

        .card:hover{
            transform:translateY(-5px);
        }

        .primary{background:#4e73df;}
        .warning{background:#f6c23e;}
        .info{background:#36b9cc;}
        .success{background:#1cc88a;}

        .card h3{
            font-size:14px;
            margin-bottom:10px;
            opacity:0.9;
        }

        .card h1{
            font-size:28px;
        }

        /* Button */
        .btn{
            display:inline-block;
            padding:10px 20px;
            border-radius:10px;
            text-decoration:none;
            margin-right:10px;
            font-weight:500;
            transition:0.3s;
        }

        .btn-dark{
            background:#2d3748;
            color:white;
        }

        .btn-dark:hover{
            background:#1a202c;
        }

        .btn-danger{
            background:#e53e3e;
            color:white;
        }

        .btn-danger:hover{
            background:#c53030;
        }

        /* Alert */
        .alert{
            padding:12px 18px;
            border-radius:10px;
            margin-bottom:20px;
            font-weight:500;
        }

        .alert-success{
            background:#d4edda;
            color:#155724;
        }

        .alert-error{
            background:#f8d7da;
            color:#721c24;
        }

        /* Status warna lama tetap bisa dipakai */
        .red{color:#e53e3e}
        .yellow{color:#f6c23e}
        .green{color:#1cc88a}
    </style>
</head>
<body>

<div class="container">

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="alert alert-error">
    {{ session('error') }}
</div>
@endif

@yield('content')

</div>

</body>
</html>