@extends('layouts.app')

@section('title', 'Laravel POS')

@section('content')
    <h1>Laravel Point of Sale System</h1>

    <p>
        Welcome to the Laravel POS application. This system manages customer
        accounts and user accounts.
    </p>

    <a class="button" href="{{ route('customers') }}">
        View Customer Accounts
    </a>

    <a class="button" href="{{ route('users') }}">
        View User Accounts
    </a>
@endsection