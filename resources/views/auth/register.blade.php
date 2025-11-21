@extends('layouts.app')

@section('content')
<div class="auth-shell mx-auto">
    <div class="row g-0 shadow-lg rounded-4 overflow-hidden bg-white flex-column-reverse flex-lg-row">
        <div class="col-lg-7 p-4 p-lg-5">
            <div class="mb-4">
                <h3 class="fw-bold mb-1">Create your account</h3>
                <p class="text-muted mb-0">Join the community and tackle tailored quizzes.</p>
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

            <form action="{{ route('register') }}" method="POST" class="auth-form">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Full name</label>
                    <input type="text"
                           name="name"
                           class="form-control form-control-lg"
                           placeholder="Jane Doe"
                           value="{{ old('name') }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email"
                           name="email"
                           class="form-control form-control-lg"
                           placeholder="name@example.com"
                           value="{{ old('email') }}"
                           required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Password</label>
                    <div class="input-group input-group-lg password-field">
                        <input type="password"
                               name="password"
                               id="register-password"
                               class="form-control"
                               placeholder="Create a strong password"
                               required>
                        <button class="btn btn-outline-secondary password-toggle" type="button" data-password-toggle="#register-password">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" class="feather feather-eye" viewBox="0 0 24 24">
                                <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <button class="btn btn-primary btn-lg w-100 mb-3">Create account</button>
                <p class="text-center mb-0">
                    Already registered?
                    <a href="{{ route('login') }}" class="text-decoration-none" data-transition-link>Log in here</a>
                </p>
            </form>
            <div class="text-center mt-3 d-lg-none">
                <a href="{{ route('login') }}" class="text-decoration-none small" data-transition-link>Already have an account? Log in</a>
            </div>
        </div>
        <div class="col-lg-5 d-flex flex-column justify-content-between auth-hero text-white p-5">
            <div>
                <p class="text-uppercase small fw-semibold tracking-wide mb-2">Level up</p>
                <h2 class="display-6 fw-bold">Sharpen your stack mastery</h2>
            </div>
            <p class="small text-opacity-75">Pick a difficulty, answer up to 20 questions, and see how you rank.</p>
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

