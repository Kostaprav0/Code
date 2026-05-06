@extends('layouts.app')

@section('title', 'Комментарии')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-warning text-white">
                    <h4 class="mb-0"><i class="fas fa-comments me-2"></i>Комментарии</h4>
                </div>
                <div class="card-body">
                    @if($comments->isEmpty())
                        <div class="text-center text-muted">
                            <p>Комментариев пока нет.</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Пользователь</th>
                                        <th>Идея</th>
                                        <th>Текст</th>
                                        <th>Дата</th>
                                        <th>Действия</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($comments as $comment)
                                    <tr>
                                        <td>{{ $comment->id }}</td>
                                        <td>{{ $comment->user->name ?? 'N/A' }}</td>
                                        <td>
                                            <a href="{{ route('ideas.show', $comment->idea) }}">
                                                {{ Str::limit($comment->idea->title, 30) }}
                                            </a>
                                        </td>
                                        <td>{{ Str::limit($comment->text, 50) }}</td>
                                        <td>{{ $comment->created_at->format('d.m.Y H:i') }}</td>
                                        <td>
                                            <form action="{{ route('admin.comments.destroy', $comment) }}" method="POST" class="d-inline" 
                                                  onsubmit="return confirm('Вы уверены, что хотите удалить этот комментарий?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="fas fa-trash"></i> Удалить
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="d-flex justify-content-center">
                            {{-- Пагинация будет добавлена, если количество комментариев будет большим --}}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection