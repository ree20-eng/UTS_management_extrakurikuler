<!DOCTYPE html>
<html>
<head>
    <title>Ekstrakurikuler</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font lucu -->
    <link href="https://fonts.googleapis.com/css2?family=Fredoka&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Fredoka', sans-serif;
            background: linear-gradient(to right, #ffd6e0, #ffeaf4);
        }

        .card {
            border-radius: 20px;
            border: none;
        }

        h2 {
            color: #ff6f91;
        }

        .btn-primary {
            background-color: #ff8fab;
            border: none;
        }

        .btn-primary:hover {
            background-color: #ff6f91;
        }

        .btn-success {
            background-color: #ffb3c6;
            border: none;
            color: black;
        }

        .btn-success:hover {
            background-color: #ff8fab;
        }

        .form-control, .form-select {
            border-radius: 15px;
        }

        .badge {
            background-color: #ff8fab !important;
        }
    </style>
</head>

<body>

<div class="container mt-4">
    <div class="text-center mb-4">
        <h2>🎀 Data Ekstrakurikuler 🎀</h2>
        <p class="text-muted">Aplikasi Siswa SD</p>
    </div>

    @yield('content')
</div>

</body>
</html>