@if(session('success') || session('error'))
    <div class="position-fixed top-0 end-0 mt-2 me-1" style="z-index: 9999">
        <div class="toast show align-items-center text-white"
            style="{{ session('success') ? 'background-color: #1a6b3a;' : 'background-color: #dc3545;' }}">
            <div class="d-flex">
                <div class="toast-body">
                    {{ session('success') ?? session('error') }}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    </div>
@endif
