@extends('layouts.app')

@section('title', 'About')

@section('content')
    <h1>{{ $course }}</h1>

    <p>{{ $module }}</p>

    <p>
        This Laravel application demonstrates routing, controllers, Blade
        templates, and static PHP arrays.
    </p>
@endsection