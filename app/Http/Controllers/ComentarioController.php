<?php

namespace App\Http\Controllers;

use App\Models\Comentario;
use Illuminate\Http\Request;

class ComentarioController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'conteudo' => 'required|string|max:500',
            'post_id'  => 'required|exists:posts,id',
        ]);

        Comentario::create([
            'conteudo' => $request->conteudo,
            'user_id' => auth()->id(),
            'post_id' => $request->post_id
        ]);

        return back()->with('success', 'Comentário adicionado.');
    }

    public function destroy(Comentario $comentario)
    {
        // Segurança (403)
        if ($comentario->user_id != auth()->id()) {
            abort(403, 'Você não tem permissão para excluir este comentário.');
        }

        $comentario->delete();

        return back()->with('success', 'Comentário removido.');
    }
}