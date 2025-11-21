<!DOCTYPE html>
<html>
<head>
    <title>Quiz App</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        body.page-transition-body {
            opacity: 0;
            transition: opacity .35s ease;
        }
        body.page-transition-body.page-transition-enter {
            opacity: 1;
        }
        body.page-transition-body.page-transition-exit {
            opacity: 0;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-light min-vh-100 d-flex flex-column page-transition-body">

<nav class="bg-white shadow-sm py-3 mb-4">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="{{ route('quiz.start') }}" class="navbar-brand fw-bold text-primary">Quiz App</a>
        @auth
            <form action="{{ route('logout') }}" method="POST" class="mb-0">
                @csrf
                <button class="btn btn-outline-danger btn-sm">Logout</button>
            </form>
        @endauth
    </div>
</nav>

<main class="container flex-grow-1 py-4">
    @yield('content')
</main>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        requestAnimationFrame(() => {
            document.body.classList.add('page-transition-enter');
        });

        document.querySelectorAll('[data-transition-link]').forEach(link => {
            link.addEventListener('click', event => {
                if (event.defaultPrevented || link.target === '_blank' || event.metaKey || event.ctrlKey) {
                    return;
                }
                event.preventDefault();
                document.body.classList.remove('page-transition-enter');
                document.body.classList.add('page-transition-exit');
                const navigate = () => window.location.href = link.href;
                setTimeout(navigate, 350);
            });
        });
    });
</script>
@stack('scripts')
</body>
</html>
