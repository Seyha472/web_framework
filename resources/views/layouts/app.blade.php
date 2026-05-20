<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('app.name', 'Furniture Shop'))</title>
    <style>
        :root {
            color-scheme: light;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f7f5f2;
            color: #2c2c2c;
            line-height: 1.6;
        }

        .page-shell {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .site-nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem 1.5rem;
            background: #1f1f1f;
            color: white;
        }

        .site-nav .brand a {
            text-decoration: none;
            color: white;
            font-weight: 700;
            font-size: 1.1rem;
        }

        .nav-links {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .nav-links a {
            color: #ddd;
            text-decoration: none;
            padding: 0.5rem 0.75rem;
            border-radius: 0.35rem;
            transition: background 0.2s ease;
        }

        .nav-links a.active,
        .nav-links a:hover {
            background: #e3b77d;
            color: #1f1f1f;
        }

        .page-content {
            flex: 1;
            width: min(1160px, calc(100% - 3rem));
            margin: 2rem auto;
            padding: 0 0.25rem;
        }

        .site-footer {
            background: #1f1f1f;
            color: #dcdcdc;
            text-align: center;
            padding: 1.25rem;
        }

        .hero {
            background: linear-gradient(135deg, #f6e2c5 0%, #ffffff 100%);
            border-radius: 1rem;
            padding: 2.5rem;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.08);
            margin-bottom: 2rem;
        }

        .hero h1 {
            margin: 0 0 0.75rem;
            font-size: clamp(2rem, 4vw, 3.5rem);
        }

        .hero p {
            max-width: 60ch;
            margin: 0;
            font-size: 1rem;
            color: #4c4c4c;
        }

        .button-group {
            margin-top: 1.75rem;
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
        }

        .button-group a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.95rem 1.3rem;
            text-decoration: none;
            border-radius: 0.65rem;
            background: #1f1f1f;
            color: #fff;
            font-weight: 600;
            transition: transform 0.2s ease, background 0.2s ease;
        }

        .button-group a.secondary {
            background: #f1c27d;
            color: #1f1f1f;
        }

        .button-group a:hover {
            transform: translateY(-1px);
        }

        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 1.5rem;
        }

        .card {
            background: white;
            border-radius: 1rem;
            overflow: hidden;
            border: 1px solid #e2d8cd;
            box-shadow: 0 20px 40px rgba(25, 25, 25, 0.05);
        }

        .card img {
            width: 100%;
            display: block;
            aspect-ratio: 4 / 3;
            object-fit: cover;
        }

        .card-body {
            padding: 1.25rem;
        }

        .card-body h3 {
            margin: 0 0 0.65rem;
            font-size: 1.15rem;
        }

        .card-body p {
            margin: 0;
            color: #5f5f5f;
            font-size: 0.98rem;
        }

        .product-meta {
            display: flex;
            justify-content: space-between;
            gap: 0.75rem;
            margin-top: 1rem;
            flex-wrap: wrap;
            color: #1f1f1f;
            font-weight: 700;
        }

        .section-title {
            margin-top: 0;
            font-size: 2rem;
        }

        .section-intro {
            margin-bottom: 1.75rem;
            max-width: 68ch;
            color: #4f4f4f;
        }

        .info-grid {
            display: grid;
            gap: 1.5rem;
        }

        .info-card {
            border-radius: 1rem;
            border: 1px solid #e0d6c5;
            background: white;
            padding: 1.5rem;
        }

        .info-card h3 {
            margin-top: 0;
        }

        .contact-panel {
            display: grid;
            gap: 1.5rem;
        }

        .contact-panel .contact-box,
        .contact-panel form {
            background: white;
            border: 1px solid #e2d8cd;
            border-radius: 1rem;
            padding: 1.5rem;
        }

        .contact-box p,
        .contact-box a {
            color: #4c4c4c;
        }

        .contact-box a {
            text-decoration: none;
            color: #1f1f1f;
            font-weight: 600;
        }

        .contact-panel form label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }

        .contact-panel form input,
        .contact-panel form textarea {
            width: 100%;
            border: 1px solid #d8d0c3;
            border-radius: 0.75rem;
            padding: 0.95rem 1rem;
            margin-bottom: 1rem;
            font: inherit;
        }

        .contact-panel form button {
            padding: 0.95rem 1.25rem;
            border: none;
            border-radius: 0.75rem;
            background: #1f1f1f;
            color: white;
            cursor: pointer;
            font-weight: 700;
        }

        @media (min-width: 740px) {
            .contact-panel {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 720px) {
            .site-nav {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.75rem;
            }
            .button-group {
                flex-direction: column;
                align-items: stretch;
            }
        }
    </style>
</head>
<body>
<div class="page-shell">
    @include('components.navbar')

    <main class="page-content">
        @yield('content')
    </main>

    @include('components.footer')
</div>
</body>
</html>
