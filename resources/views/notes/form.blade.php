@extends('layouts.main')

@section('content')
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col">
                @include('components.top-bar')

                <div class="row">
                    <div class="col">
                        <p class="display-6 mb-0">{{ $function }} NOTA</p>
                    </div>
                    <div class="col text-end">
                        <a href="{{ route('home') }}" class="btn btn-outline-danger">
                            <i class="fa-solid fa-xmark"></i>
                        </a>
                    </div>
                </div>

                <form action="{{ $action }}" method= "post">
                    @csrf
                    @method($method)
                    <div class="row mt-3">
                        <div class="col">
                            <div class="mb-3">
                                <label class="form-label">Título</label>
                                <input type="text" class="form-control bg-primary text-white" name="title" value="{{ old('title', $note->title) }}">
                                <x-form-error name="title" />
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Texto</label>
                                <textarea class="form-control bg-primary text-white" name="text" rows="5">{{ old('text', $note->text) }}</textarea>
                                <x-form-error name="text" />
                            </div>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col text-end">
                            <a href="{{ route('home') }}" class="btn btn-primary px-5"><i class="fa-solid fa-ban me-2"></i>Cancelar</a>
                            <button type="submit" class="btn btn-secondary px-5"><i class="fa-regular fa-circle-check me-2"></i>Salvar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
