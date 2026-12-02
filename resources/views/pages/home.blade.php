@extends('layouts.app')

@section('title', 'Teamtask')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Accra</p>
        <h1>Teamtask</h1>
        <p>Teamtask assigns a task to a person, with a due date and a blocked flag.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Team tasks</a>
        </div>
        <ul><li><strong>Task</strong> — stored on each Team Tasks record.</li><li><strong>Owner</strong> — stored on each Team Tasks record.</li><li><strong>Due</strong> — stored on each Team Tasks record.</li><li><strong>Blocked</strong> — stored on each Team Tasks record.</li></ul>
    </div>
</section>
@endsection
