<div class="row">
    <div class="col">
        <div class="card p-4">
            <div class="row">
                <div class="col">
                    <h4 class="text-info">{{ $note->title }}</h4>

                    <small class="text-secondary">
                        <span class="opacity-75 me-2">
                            Criada em: <span><strong>{{ $note->created_at->format('d/m/Y H:i:s') }}</strong></span>
                        </span>
                    </small>

                    @if ($note->created_at != $note->updated_at)
                        <small class="text-secondary">
                            <span class="opacity-75 me-2">
                                Atualizada em: <span><strong>{{ $note->updated_at->format('d/m/Y H:i:s') }}</strong></span>
                            </span>
                        </small>
                    @endif
                </div>

                <div class="col text-end">
                    <a href="{{ route('note.edit', $note) }}" class="btn btn-outline-secondary btn-sm mx-1"><i class="fa-regular fa-pen-to-square"></i></a>
                    <button class="btn btn-outline-danger btn-sm mx-1" data-bs-toggle="modal" data-bs-target="#modal-{{ $note->id }}">
                        <i class="fa-regular fa-trash-can"></i>
                    </button>
                </div>
            </div>
            <p class="text-secondary">{{ $note->text }}</p>
        </div>
    </div>
</div>

@include('notes.delete-modal', compact('note'))
