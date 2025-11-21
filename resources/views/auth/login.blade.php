@extends('layouts.app')

@section('content')
<div class="auth-shell mx-auto">
    <div class="row g-0 shadow-lg rounded-4 overflow-hidden bg-white">
        <div class="col-lg-5 d-none d-lg-flex flex-column justify-content-between auth-hero text-white p-5">
            <div>
                <p class="text-uppercase small fw-semibold tracking-wide mb-2">Secure Access</p>
                <h2 class="display-6 fw-bold">Sign in & conquer new quizzes</h2>
            </div>
            <p class="small text-opacity-75">Stay sharp with curated Laravel, Java, and .NET questions crafted for every level.</p>
        </div>
        <div class="col-lg-7 p-4 p-lg-5">
            <div class="mb-4">
                <h3 class="fw-bold mb-1">Welcome back</h3>
                <p class="text-muted mb-0">Log in to continue your quiz journey.</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="auth-form">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email"
                           name="email"
                           class="form-control form-control-lg"
                           placeholder="name@example.com"
                           value="{{ old('email') }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Password</label>
                    <div class="input-group input-group-lg password-field">
                        <input type="password"
                               name="password"
                               id="login-password"
                               class="form-control"
                               placeholder="Your password"
                               required>
                        <button class="btn btn-outline-secondary password-toggle" type="button" data-password-toggle="#login-password">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" class="feather feather-eye" viewBox="0 0 24 24">
                                <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div></div>
                    <a href="{{ route('register') }}" class="text-decoration-none" data-transition-link>Need an account? Sign up</a>
                </div>

                <button class="btn btn-primary btn-lg w-100">Login</button>
            </form>
            <div class="text-center mt-3 d-lg-none">
                <a href="{{ route('register') }}" class="text-decoration-none small" data-transition-link>Prefer to sign up instead?</a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
@once
    <style>
        .auth-shell {
            max-width: 950px;
        }
        .auth-hero {
            background: linear-gradient(135deg, #5a4ff3, #6dd5fa);
        }
        .password-toggle {
            border-left: 0;
        }
        .password-toggle svg {
            pointer-events: none;
        }
    </style>
@endonce
@endpush

@push('scripts')
@once
    <script>
        document.querySelectorAll('[data-password-toggle]').forEach(button => {
            button.addEventListener('click', () => {
                const target = document.querySelector(button.dataset.passwordToggle);
                if (!target) {
                    return;
                }
                const isPassword = target.getAttribute('type') === 'password';
                target.setAttribute('type', isPassword ? 'text' : 'password');
                button.classList.toggle('btn-outline-secondary', !isPassword);
                button.classList.toggle('btn-outline-primary', isPassword);
            });
        });
    </script>
@endonce
@endpush