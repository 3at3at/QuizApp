@extends('layouts.app')

@section('content')
<h2>Your Score</h2>

<p>Correct Answers: {{ $correct }} / {{ $total }}</p>

<a href="{{ route('quiz.start') }}" class="btn btn-primary">Try Again</a>
@endsection
