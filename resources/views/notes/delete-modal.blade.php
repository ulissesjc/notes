<div class="modal fade" id="modal-{{ $note->id }}">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-center p-4">
            <i class="fa-solid fa-triangle-exclamation text-warning display-3 mb-3 opacity-50"></i>
            <h4 class="text-info">{{ $note->title }}</h4>
            <p class="text-secondary">Você tem certeza que deseja remover esta nota?</p>
            <div class="mt-3">
                <button class="btn btn-primary px-5 m-2" data-bs-dismiss="modal">
                    <i class="fa-solid fa-xmark me-2"></i>Não
                </button>
                <form action="{{ route('note.destroy', $note) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger px-5 m-2">
                        <i class="fa-solid fa-trash me-2"></i>Sim
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
