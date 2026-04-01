@extends('layouts.main')

@section('content')
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-sm-8">
                <div class="card p-5">

                    <div class="text-center p-3">
                        <img src={{ asset('assets/images/logo.png') }} alt="Notes logo">
                    </div>

                    <div class="row justify-content-center">
                        <div class="col-md-10 col-12">
                            <form action="{{ $action }}" method="post" novalidate>
                                @csrf
                                <div class="mb-3">
                                    <label for="email" class="form-label">E-mail</label>
                                    <input type="email" class="form-control bg-dark text-info" name="email" value="{{ old('email') }}">
                                    <x-form-error name="email" />
                                </div>
                                <div class="mb-3">
                                    <label for="password" class="form-label">Senha</label>
                                    <input type="password" class="form-control bg-dark text-info" name="password">
                                    <x-form-error name="password" />
                                </div>

                                {{ $slot }}

                                <div class="mb-3">
                                    <button type="submit" class="btn btn-secondary w-100">{{ $submitLabel }}</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
