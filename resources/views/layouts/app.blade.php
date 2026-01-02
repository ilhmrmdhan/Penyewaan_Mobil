<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Surya Rental Mobil')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #f4f4f4;
            font-family: 'Poppins', sans-serif;
            color: #333;
        }

        nav.navbar {
            background-color: #2e2e33;
        }

        .navbar-brand,
        .nav-link {
            color: #ffb347 !important;
            font-weight: 600;
        }

        .nav-link:hover {
            color: #ffc766 !important;
        }

        header {
            background: linear-gradient(135deg, #ffb347, #ffe194);
            color: #2e2e33;
            padding: 80px 0;
            text-align: center;
        }

        header h1 {
            font-size: 3rem;
            font-weight: 700;
        }

        header p {
            font-size: 1.2rem;
        }

        header .btn {
            background-color: #2e2e33;
            color: #fff;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
        }

        section h2 {
            color: #2e2e33;
            font-weight: 600;
            margin-bottom: 40px;
        }

        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-6px);
        }

        .btn-primary {
            background-color: #ff9f43;
            border: none;
            font-weight: 600;
            border-radius: 8px;
        }

        #contact {
            background-color: #2e2e33;
            color: #ffb347;
            padding: 60px 0;
        }

        #contact .btn {
            background-color: #ffb347;
            color: #2e2e33;
            font-weight: 600;
        }

        footer {
            background-color: #1e1e22;
            color: #ffcc70;
            text-align: center;
            padding: 20px 0;
        }
    </style>
    @stack('styles')
</head>
<body>
    @yield('content')
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
