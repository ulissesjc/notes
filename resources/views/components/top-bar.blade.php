<div class="row mb-3 mt-3 align-items-center">
    <div class="col">
    <a href="{{ route('home') }}">
        <img src="{{ asset('assets/images/logo.png') }}" alt="Notes logo">
    </a>
    </div>
    <div class="col text-center">
        Um simples bloco de notas!
    </div>
    <div class="col">
        <div class="d-flex justify-content-end align-items-center">
            <span class="me-3"><i class="fa-solid fa-user-circle fa-lg text-secondary me-3"></i>{{ auth()->user()->email  }}</span>
            <form action="{{ route('logout') }}" method="post">
                @csrf
                <button type="submit" class="btn btn-outline-secondary px-3">
                    Logout<i class="fa-solid fa-arrow-right-from-bracket ms-2"></i>
                </button>
            </form>
        </div>
    </div>
</div>

<hr>
