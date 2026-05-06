@extends('layouts.app')

@section('title', $idea->title)

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h1 class="card-title mb-3">{{ $idea->title }}</h1>
                    
                    <p class="card-text fs-5">{{ $idea->description }}</p>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <span class="text-muted">
                                <i class="fas fa-user me-1"></i> {{ $idea->user->name }}
                            </span>
                            <span class="text-muted ms-3">
                                <i class="far fa-clock me-1"></i> {{ $idea->created_at->format('d.m.Y H:i') }}
                            </span>
                        </div>
                        
                        <span class="badge bg-{{ $idea->status == 'new' ? 'primary' : ($idea->status == 'under_review' ? 'warning' : ($idea->status == 'approved' ? 'success' : 'danger')) }} fs-6">
                            {{ 
                                $idea->status == 'new' ? 'Новая' : 
                                ($idea->status == 'under_review' ? 'На рассмотрении' : 
                                ($idea->status == 'approved' ? 'Одобренная' : 'Отклонённая')) 
                            }}
                        </span>
                    </div>
                    
                    <div class="border-top pt-3 mt-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <form method="POST" action="{{ route('ideas.vote', $idea) }}" class="me-3">
                                    @csrf
                                    <button type="submit" class="btn btn-link p-0 text-decoration-none" 
                                            {{ $idea->isVoted ? 'disabled' : (Auth::check() && Auth::user()->id === $idea->user_id ? 'disabled' : '') }}>
                                        <i class="fas fa-thumbs-up {{ $idea->isVoted ? 'text-success' : 'text-muted' }} me-1"></i>
                                        <span class="text-dark">{{ $idea->votes_count }}</span>
                                    </button>
                                </form>
                                
                                @if($idea->isVoted)
                                    <small class="text-success">Вы поддержали</small>
                                @endif
                            </div>
                            
                            <div>
                                @can('update', $idea)
                                    <a href="{{ route('ideas.edit', $idea) }}" class="btn btn-sm btn-outline-primary me-2">
                                        <i class="fas fa-edit"></i> Редактировать
                                    </a>
                                    <form method="POST" action="{{ route('ideas.destroy', $idea) }}" class="d-inline" onsubmit="return confirm('Вы уверены, что хотите удалить эту идею?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-trash"></i> Удалить
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Комментарии -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Комментарии ({{ $idea->comments->count() }})</h5>
                </div>
                
                @auth
                    <div class="card-body">
                        <form method="POST" action="{{ route('ideas.comments.store', $idea) }}">
                            @csrf
                            <div class="mb-3">
                                <label for="text" class="form-label">Добавить комментарий</label>
                                <textarea class="form-control @error('text') is-invalid @enderror" 
                                          id="text" name="text" rows="3" required>{{ old('text') }}</textarea>
                                @error('text')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-primary">Отправить</button>
                        </form>
                    </div>
                @endauth
                
                <div class="list-group list-group-flush">
                    @forelse($idea->comments as $comment)
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between">
                                <h6 class="mb-1">{{ $comment->user->name }}</h6>
                                <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
                            </div>
                            <p class="mb-1">{{ $comment->text }}</p>
                            
                            @can('update', $comment)
                                <div class="mt-2">
                                    <form method="POST" action="{{ route('comments.destroy', $comment) }}" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-trash"></i> Удалить
                                        </button>
                                    </form>
                                </div>
                            @endcan
                        </div>
                    @empty
                        <div class="list-group-item text-muted">
                            Нет комментариев
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection