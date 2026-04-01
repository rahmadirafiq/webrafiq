<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Cerita Lebaran - Ramadhan Kareem')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Tajawal:wght@300;400;500;700&family=Amiri:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --teal-deep: #1a6b7a;
            --teal-mid: #2a9dab;
            --teal-light: #a7d8db;
            --teal-pale: #d0e8e9;
            --gold: #c9a84c;
            --gold-light: #f0d080;
            --cream: #fdf9f0;
            --dark: #0d3d47;
            --text-body: #2c4a52;
            --white: #ffffff;
            --shadow-card: 0 20px 60px rgba(26, 107, 122, 0.18);
            --radius-card: 30px;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Tajawal', sans-serif;
            background: linear-gradient(135deg, #a7d8db 0%, #d0e8e9 50%, #b8e0e2 100%);
            min-height: 100vh;
            color: var(--text-body);
            position: relative;
            overflow-x: hidden;
        }

        /* Decorative background pattern */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                radial-gradient(circle at 20% 20%, rgba(201, 168, 76, 0.08) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(42, 157, 171, 0.12) 0%, transparent 50%),
                url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%232a9dab' fill-opacity='0.04'%3E%3Cpath d='M30 0l4 8h8l-6 6 2 8-8-5-8 5 2-8-6-6h8z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 0;
        }

        /* Main wrapper */
        .page-wrapper {
            position: relative;
            z-index: 1;
            padding: 20px 16px 40px;
        }

        /* White floating card container */
        .main-card {
            background: var(--white);
            border-radius: var(--radius-card);
            box-shadow: var(--shadow-card);
            overflow: hidden;
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Sticky sidebar layout */
        .content-area {
            display: flex;
            align-items: flex-start;
            gap: 0;
        }

        .main-content {
            flex: 1;
            min-width: 0;
        }

        .sidebar-wrapper {
            width: 280px;
            flex-shrink: 0;
            padding: 28px 20px 28px 0;
        }

        .sidebar-inner {
            position: sticky;
            top: 20px;
        }

        /* Responsive */
        @media (max-width: 900px) {
            .content-area {
                flex-direction: column;
            }

            .sidebar-wrapper {
                width: 100%;
                padding: 0 24px 24px;
            }

            .sidebar-inner {
                position: static;
            }
        }

        @media (max-width: 600px) {
            .page-wrapper {
                padding: 10px 8px 30px;
            }

            .main-card {
                border-radius: 20px;
            }
        }

        /* Scrollbar styling */
        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: var(--teal-pale);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--teal-mid);
            border-radius: 3px;
        }

        .reveal {
            opacity: 0;
            transform: translateY(40px);
            transition: all 0.8s ease;
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }
        
    </style>

    @yield('styles')
</head>

<body>

    <div class="page-wrapper">
        <div class="main-card">

            {{-- Navbar --}}
            @include('partials.navbar')

            {{-- Hero / Main slot --}}
            @yield('hero')

            {{-- Body: Main Content + Sidebar --}}
            <div class="content-area">
                <div class="main-content">
                    @yield('content')
                </div>
                <aside class="sidebar-wrapper">
                    <div class="sidebar-inner">
                        @include('partials.sidebar')
                    </div>
                </aside>
            </div>

            {{-- Footer --}}
            @include('partials.footer')

        </div>
    </div>

    @yield('scripts')
</body>

</html>