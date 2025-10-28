<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sales TPS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Simple styling (you can replace with Bootstrap/Tailwind if needed) -->
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f5f5f5;
        }
        header {
            background: #333;
            color: white;
            padding: 15px;
            text-align: center;
        }
        nav {
            margin: 20px 0;
            text-align: center;
        }
        nav a {
            margin: 0 10px;
            text-decoration: none;
            padding: 8px 12px;
            background: #007bff;
            color: white;
            border-radius: 5px;
        }
        nav a:hover {
            background: #0056b3;
        }
        .container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table th, table td {
            padding: 10px;
            border: 1px solid #ddd;
        }
        button {
            background: #dc3545;
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background: #a71d2a;
        }
    </style>
</head>
<body>

<header>
    <h1>Transaction Processing System - Sales</h1>
</header>

<nav>
    <a href="{{ route('products.index') }}">Products</a>
    <a href="{{ route('sales.index') }}">Sales</a>
</nav>

<div class="container">
    @yield('content')
</div>

</body>
</html>
