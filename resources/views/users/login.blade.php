@extends('layouts.main')

@section('content')
    <x-auth-card action="{{ route('login') }}" submitLabel="LOGIN" />
@endsection
