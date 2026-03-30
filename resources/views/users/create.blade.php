@extends('layouts.main')

@section('content')
    <x-auth-card action="{{ route('user.store') }}" submitLabel="FINALIZAR">
        <div class="mb-3">
            <label for="password_confirmation" class="form-label">Confirmar senha</label>
            <input type="password" class="form-control bg-dark text-info" name="password_confirmation">
            <x-form-error name="password_confirmation" />
        </div>
    </x-auth-card>
@endsection
