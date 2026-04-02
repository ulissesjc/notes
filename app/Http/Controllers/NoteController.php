<?php

namespace App\Http\Controllers;

use App\Http\Requests\NoteRequest;
use App\Models\Note;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NoteController extends Controller
{
        use AuthorizesRequests;
        /**
         * Display a listing of the resource.
         */
        public function index()
        {
            $notes = Auth::user()->notes()->paginate(5);
            return view('home', compact('notes'));
        }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('notes.form', [
            'function' => 'NOVA',
            'action' => route('note.store'),
            'method' => 'POST',
            'note' => new Note()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(NoteRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = Auth::id();

        Note::create($data);

        return redirect()
            ->route('home')
            ->with('success', 'Nota cadastrada com sucesso!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Note $note)
    {
        return view('notes.form', [
            'function' => 'EDITAR',
            'action' => route('note.update', $note),
            'method' => 'PUT',
            'note' => $note
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(NoteRequest $request, Note $note)
    {
        $this->authorize('update', $note);

        $data = $request->validated();

        $note->update($data);

        return redirect()
            ->route('home')
            ->with('success', 'Nota atualizada com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Note $note)
    {
        $this->authorize('delete', $note);

        $note->delete();

        return redirect()
            ->route('home')
            ->with('success', 'Nota removida com sucesso!');
    }
}
