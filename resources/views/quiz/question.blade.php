@extends('layouts.app')

@section('content')
@php
    $current = session('quiz.index') + 1;
    $total = count(session('quiz.questions'));
    $progress = ($current / max($total, 1)) * 100;
@endphp

<div class="quiz-shell mx-auto">
    <div class="card border-0 shadow-sm mb-4 quiz-top-card">
        <div class="card-body d-flex flex-column flex-md-row justify-content-between gap-3">
            <div>
                <p class="text-uppercase text-muted fw-semibold small mb-1">{{ $question->category->name }}</p>
                <h4 class="mb-0">Difficulty: <span class="text-primary">{{ ucfirst($question->difficulty) }}</span></h4>
            </div>
            <div class="text-md-end">
                <p class="text-muted mb-1">Question {{ $current }} of {{ $total }}</p>
                <div class="progress rounded-pill" style="height: 8px;">
                    <div class="progress-bar bg-gradient" role="progressbar" style="width: {{ $progress }}%;" aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow quiz-question-card">
        <div class="card-body p-4 p-lg-5">
            <div class="d-flex align-items-start gap-3 mb-4">
                <span class="quiz-badge">{{ $current }}</span>
                <div>
                    <p class="text-muted mb-1">Question prompt</p>
                    <h3 class="fw-semibold mb-0">{{ $question->text }}</h3>
                </div>
            </div>

            <form action="{{ route('quiz.answer') }}" method="POST" class="quiz-options">
                @csrf

                <div class="row g-3">
                    @foreach($question->options as $opt)
                        <div class="col-md-6">
                            <label class="quiz-option-card {{ $selectedOptionId === $opt->id ? 'active' : '' }}">
                                <input type="radio"
                                       name="option_id"
                                       value="{{ $opt->id }}"
                                       class="quiz-option-input"
                                       {{ $selectedOptionId === $opt->id ? 'checked' : '' }}
                                       required>
                                <span>{{ $opt->text }}</span>
                            </label>
                        </div>
                    @endforeach
                </div>

                <div class="d-flex flex-column flex-md-row justify-content-end align-items-stretch align-items-md-center gap-3 mt-4">
                    <button type="submit" class="btn btn-primary btn-lg px-5 w-100 w-md-auto">{{ $isLast ? 'Submit Quiz' : 'Next Question' }}</button>
                </div>
            </form>

            @if($hasPrevious)
                <form action="{{ route('quiz.back') }}" method="POST" class="mt-3">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary w-100 w-md-auto">Back</button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
@once
    <style>
        .quiz-shell {
            max-width: 960px;
        }
        .quiz-top-card .progress-bar {
            background: linear-gradient(90deg, #5a4ff3, #6dd5fa);
        }
        .quiz-question-card {
            border-radius: 1.5rem;
        }
        .quiz-badge {
            width: 48px;
            height: 48px;
            border-radius: 16px;
            background: #f0f3ff;
            color: #5a4ff3;
            font-weight: 700;
            font-size: 1.25rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .quiz-option-card {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1rem 1.25rem;
            border-radius: 1rem;
            border: 1px solid #e1e5f5;
            cursor: pointer;
            transition: all .2s ease;
            background-color: #fff;
            height: 100%;
        }
        .quiz-option-card.active,
        .quiz-option-card:hover,
        .quiz-option-card:has(.quiz-option-input:checked) {
            border-color: #5a4ff3;
            box-shadow: 0 8px 24px rgba(90, 79, 243, 0.12);
        }
        .quiz-option-card span {
            font-weight: 500;
        }
        .quiz-option-input {
            display: none;
        }
        .quiz-option-card::before {
            content: '';
            width: 18px;
            height: 18px;
            border-radius: 50%;
            border: 2px solid #b6b9d6;
            transition: all .2s ease;
        }
        .quiz-option-card.active::before,
        .quiz-option-card:has(.quiz-option-input:checked)::before {
            border-color: #5a4ff3;
            box-shadow: inset 0 0 0 6px #5a4ff3;
        }
        @media (max-width: 576px) {
            .quiz-option-card {
                height: auto;
            }
            .quiz-badge {
                width: 40px;
                height: 40px;
            }
        }
    </style>
@endonce
@endpush

