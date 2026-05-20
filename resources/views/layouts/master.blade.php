<!DOCTYPE html>
<html>
<head>
    <title>Product Project</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:Arial, sans-serif;
            background:#f4f4f4;
        }

        /* Navbar */

        .navbar{
            background:#222;
            padding:15px;
        }

        .navbar ul{
            list-style:none;
            display:flex;
        }

        .navbar ul li{
            margin-right:20px;
        }

        .navbar ul li a{
            color:white;
            text-decoration:none;
            font-size:18px;
        }

        .navbar ul li a:hover{
            color:yellow;
        }

        /* Main Content */

        .container{
            width:90%;
            margin:auto;
            padding:20px;
        }

        /* Product Cards */

        .product-card{
            background:white;
            padding:20px;
            margin-bottom:20px;
            border-radius:10px;
            box-shadow:0px 2px 5px rgba(0,0,0,0.2);
        }

        .product-card h2{
            color:#333;
            margin-bottom:10px;
        }

        .product-card p{
            margin:5px 0;
        }

        /* Footer */

        .footer{
            background:#222;
            color:white;
            text-align:center;
            padding:20px;
            margin-top:40px;
        }

    </style>

</head>
<body>

    {{-- Navbar --}}
    @include('components.navbar')

    {{-- Main Content --}}
    <div class="container">
        @yield('content')
    </div>

    {{-- Footer --}}
    @include('components.footer')

</body>
</html>