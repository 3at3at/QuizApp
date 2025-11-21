@extends('layouts.app')

@section('content')
<div class="quiz-start-shell mx-auto">
    <div class="row g-4 align-items-center">
        <div class="col-lg-7">
            <div class="card border-0 shadow-lg quiz-start-hero h-100">
                <div class="card-body p-4 p-lg-5">
                    <p class="text-uppercase small fw-semibold text-primary mb-2">Challenge yourself</p>
                    <h1 class="display-5 fw-bold mb-3">Pick your track, test your stack.</h1>
                    <p class="text-muted fs-5 mb-4">Practice curated questions spanning Laravel, Java, and .NET, tailored to your difficulty of choice.</p>
                    <ul class="list-unstyled text-muted mb-4">
                        <li class="mb-2 d-flex align-items-center gap-2">
                            <span class="quiz-check">✓</span> 20 questions per difficulty and category
                        </li>
                        <li class="mb-2 d-flex align-items-center gap-2">
                            <span class="quiz-check">✓</span> Mix of easy, medium, and hard modes
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <span class="quiz-check">✓</span> Smart progress tracking with instant results
                        </li>
                    </ul>
                    <div class="d-flex gap-3 flex-wrap">
                        <div class="pill">
                            <small class="text-uppercase text-muted d-block">Categories</small>
                            <strong>{{ $categories->count() }}</strong>
                        </div>
                        <div class="pill">
                            <small class="text-uppercase text-muted d-block">Max questions</small>
                            <strong>20</strong>
                        </div>
                        <div class="pill">
                            <small class="text-uppercase text-muted d-block">Difficulty modes</small>
                            <strong>3</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card border-0 shadow quiz-start-form">
                <div class="card-body p-4 p-lg-5">
                    <h4 class="fw-bold mb-3">Customize your quiz</h4>
                    <p class="text-muted mb-4">Select the topics that matter and the challenge level you’re ready for.</p>

                    <form action="{{ route('quiz.begin') }}" method="POST" class="needs-validation">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Category</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" class="feather feather-layers" viewBox="0 0 24 24">
                                        <polygon points="12 2 2 7 12 12 22 7 12 2"/>
                                        <polyline points="2 17 12 22 22 17"/>
                                        <polyline points="2 12 12 17 22 12"/>
                                    </svg>
                                </span>
                                <select name="category_id" class="form-select" required>
                                    @foreach($categories as $c)
                                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Difficulty</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" class="feather feather-sliders" viewBox="0 0 24 24">
                                        <line x1="4" y1="21" x2="4" y2="14"/>
                                        <line x1="4" y1="10" x2="4" y2="3"/>
                                        <line x1="12" y1="21" x2="12" y2="12"/>
                                        <line x1="12" y1="8" x2="12" y2="3"/>
                                        <line x1="20" y1="21" x2="20" y2="16"/>
                                        <line x1="20" y1="12" x2="20" y2="3"/>
                                        <line x1="1" y1="14" x2="7" y2="14"/>
                                        <line x1="9" y1="8" x2="15" y2="8"/>
                                        <line x1="17" y1="16" x2="23" y2="16"/>
                                    </svg>
                                </span>
                                <select name="difficulty" class="form-select" required>
                                    <option value="easy">Easy</option>
                                    <option value="medium">Medium</option>
                                    <option value="hard">Hard</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Number of questions</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" class="feather feather-hash" viewBox="0 0 24 24">
                                        <line x1="4" y1="9" x2="20" y2="9"/>
                                        <line x1="4" y1="15" x2="20" y2="15"/>
                                        <line x1="10" y1="3" x2="8" y2="21"/>
                                        <line x1="16" y1="3" x2="14" y2="21"/>
                                    </svg>
                                </span>
                                <input type="number" name="count" class="form-control" value="10" min="1" max="20" required>
                            </div>
                            <small class="text-muted">Tip: aim for 20 questions to see the full set per difficulty.</small>
                        </div>

                        <button class="btn btn-primary btn-lg w-100 py-3">Launch Quiz</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
@once
    <style>
        .quiz-start-shell {
            max-width: 1100px;
        }
        .quiz-start-hero {
            border-radius: 1.5rem;
            background: radial-gradient(circle at top left, rgba(90, 79, 243, 0.2), transparent), #fff;
        }
        .quiz-check {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: #e6e8ff;
            color: #5a4ff3;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            font-weight: 700;
        }
        .pill {
            padding: 0.75rem 1.25rem;
            border-radius: 1rem;
            border: 1px solid #e1e5f5;
            background: #fff;
            min-width: 120px;
        }
        .pill strong {
            font-size: 1.5rem;
            display: block;
            color: #1b1f3b;
        }
        .quiz-start-form {
            border-radius: 1.5rem;
        }
        .input-group-text svg {
            color: #5a4ff3;
        }
    </style>
@endonce
@endpush

