@extends('layouts.main')

@section('content')
    <x-auth-card action="{{ route('login') }}" submitLabel="LOGIN">
        @if (session('error'))
            <p class="text-danger text-center">{{ session('error') }}</p>
        @endif
        <div class="mb-3 text-center">
            <span class="text-muted">Não tem uma conta?</span>
            <a href="{{ route('user.create') }}">Cadastre-se</a>
        </div>
    </x-auth-card>
@endsection
