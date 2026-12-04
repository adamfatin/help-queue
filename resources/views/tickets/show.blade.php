@extends('layouts.app')

@section('title', $ticket->name)

@section('content')
    <h1>{{ $ticket->name }} <span class="topic">{{ $ticket->topic }}</span></h1>
    <p>{{ $ticket->description }}</p>
    <p><small>Created {{ $ticket->created_at->diffForHumans() }}</small></p>
    <p><a href="/tickets">← Back to the queue</a></p>
@endsection