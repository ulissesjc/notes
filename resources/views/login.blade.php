@extends('layouts.main')

@section('content')
    <x-auth-card action="{{ route('login') }}" submitLabel="LOGIN">
        @if (session('error'))
            <p class="text-danger text-center">{{ session('error') }}</p>
        @endif
    </x-auth-card>
@endsection
