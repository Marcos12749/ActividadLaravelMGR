<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Productos') - AE_MGR</title>
    
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        
        header {
            background-color: #333;
            color: white;
            padding: 1rem;
        }
        
        header h1 {
            margin: 0;
        }
        
        nav {
            margin-top: 0.5rem;
        }
        
        nav a {
            color: white;
            text-decoration: none;
            margin-right: 1rem;
        }
        
        main {
            padding: 2rem;
        }
        
        footer {
            background-color: #f4f4f4;
            padding: 1rem;
            text-align: center;
            margin-top: 2rem;
        }
    </style>
</head>
<body>
    {{-- Header --}}
    <header>
        <h1>AE_MGR</h1>
        <nav>
            <a href="{{ route('productos.index') }}">Productos</a>
            <a href="{{ url('/') }}">Inicio</a>
        </nav>
    </header>

    {{-- Main Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer>
        <p>&copy; {{ date('Y') }} AE_MGR - Desarrollado por MGR - DAW</p>
    </footer>
</body>
</html>
