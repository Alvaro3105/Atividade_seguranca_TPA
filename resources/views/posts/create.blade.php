@extends('layouts.app')

@section('content')
    <div style="margin-bottom: 30px;">
        <a href="{{ route('posts.index') }}" class="btn btn-secondary">← Voltar para Posts</a>
    </div>

    <div class="card-form">
        <h2 style="margin-bottom: 5px;">Criar Novo Post</h2>
        <p style="margin-bottom: 25px;">O post fica associado à sua conta e só você pode editá-lo ou excluí-lo.</p>

        <form action="{{ route('posts.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="conteudo">O que você está pensando? *</label>
                <textarea id="conteudo" name="conteudo" class="form-control" rows="5" maxlength="1000"
                          placeholder="Escreva seu post aqui..." required>{{ old('conteudo') }}</textarea>
                @error('conteudo')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <a href="{{ route('posts.index') }}" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">Publicar Post</button>
            </div>
        </form>
    </div>
@endsection
