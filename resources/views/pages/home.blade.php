@extends('layouts.app')

@section('title', 'Quizleaf')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Colombo</p>
        <h1>Quizleaf</h1>
        <p>Quizleaf stores a question, the answer, a wrong choice, and the topic.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Quiz</a>
        </div>
        <ul><li><strong>Question</strong> — stored on each Quiz Maker record.</li><li><strong>Answer</strong> — stored on each Quiz Maker record.</li><li><strong>A wrong choice</strong> — stored on each Quiz Maker record.</li><li><strong>Topic</strong> — stored on each Quiz Maker record.</li></ul>
    </div>
</section>
@endsection
