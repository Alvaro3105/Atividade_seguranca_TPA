@extends('layouts.app')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h1>Posts</h1>
        <a href="{{ route('posts.create') }}" class="btn btn-primary">+ Novo Post</a>
    </div>

    @if ($posts->isEmpty())
        <div style="background-color: var(--card-bg); border: 1px solid var(--border-color); padding: 40px; text-align: center; border-radius: 12px;">
            <div style="font-size: 3rem; margin-bottom: 15px;">💬</div>
            <h2>Nenhum post por aqui...</h2>
        </div>
    @else
        <div class="songs-list">
            @foreach ($posts as $index => $post)
                <div class="song-item" style="display: block;">
                    <div class="song-details">
                        <span class="song-index">{{ $index + 1 }}</span>
                        <div>
                            <span class="song-title">{{ $post->conteudo }}</span>
                            <div class="song-album-info">
                                Autor: {{ $post->user->name ?? 'Usuário removido' }}
                                · {{ $post->created_at->format('d/m/Y H:i') }}
                            </div>
                        </div>
                    </div>

                    {{-- Só o autor vê os botões de editar e excluir (o controller também confere) --}}
                    @if (auth()->id() === $post->user_id)
                        <div class="form-actions" style="justify-content: flex-start; margin-top: 10px;">
                            <a href="{{ route('posts.edit', $post) }}" class="btn btn-secondary">Editar</a>
                            <form action="{{ route('posts.destroy', $post) }}" method="POST"
                                  onsubmit="return confirm('Excluir este post?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Excluir</button>
                            </form>
                        </div>
                    @endif

                    <div style="margin-top: 15px; padding-left: 20px; border-left: 2px solid var(--border-color);">
                        <h4 style="margin-bottom: 10px;">Comentários ({{ $post->comentarios->count() }})</h4>

                        @foreach ($post->comentarios as $comentario)
                            <div style="margin-bottom: 10px;">
                                <strong>{{ $comentario->user->name ?? 'Usuário removido' }}</strong>
                                <small style="color: var(--text-muted);">{{ $comentario->created_at->format('d/m/Y H:i') }}</small>
                                <p>{{ $comentario->conteudo }}</p>

                                @if (auth()->id() === $comentario->user_id)
                                    <form action="{{ route('comentarios.destroy', $comentario) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Excluir comentário</button>
                                    </form>
                                @endif
                            </div>
                        @endforeach

                        <form action="{{ route('comentarios.store') }}" method="POST" style="margin-top: 10px;">
                            @csrf
                            <input type="hidden" name="post_id" value="{{ $post->id }}">
                            <div class="form-group">
                                <textarea name="conteudo" class="form-control" rows="2" maxlength="500"
                                          placeholder="Escreva um comentário..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Comentar</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
