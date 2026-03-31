@extends('layouts.main')

@section('content')
    <div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col">

            @include('components.top-bar')

            @if ($notes->isEmpty())
                <div class="row mt-5">
                    <div class="col text-center">
                        <p class="display-6 mb-5 text-secondary opacity-50">Você não possui notas disponíveis!</p>
                        <a href="{{ route('note.create') }}" class="btn btn-secondary btn-lg p-3 px-5">
                            <i class="fa-regular fa-pen-to-square me-3"></i>Crie sua primeira nota
                        </a>
                    </div>
                </div>
            @else
                <div class="d-flex justify-content-end mb-3">
                    <a href="{{ route('note.create') }}" class="btn btn-secondary px-3">
                        <i class="fa-regular fa-pen-to-square me-2"></i>Nova Nota
                    </a>
                </div>

                @foreach ($notes as $note)
                    @include('notes.note')
                @endforeach

                <div class="mt-3">
                    {{ $notes->links() }}
                </div>
            @endif
        </div>
    </div>
    </div>
@endsection
