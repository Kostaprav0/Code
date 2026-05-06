@extends('layouts.app')

@section('title', 'Модерация идей')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Модерация идей</h2>
            </div>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Заголовок</th>
                            <th>Автор</th>
                            <th>Статус</th>
                            <th>Голосов</th>
                            <th>Дата</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($ideas as $idea)
                            <tr>
                                <td>
                                    <a href="{{ route('ideas.show', $idea) }}" class="text-decoration-none">
                                        {{ $idea->title }}
                                    </a>
                                </td>
                                <td>{{ $idea->user->name }}</td>
                                <td>
                                    <form method="POST" action="{{ route('admin.ideas.updateStatus', $idea) }}" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <select name="status" class="form-select form-select-sm d-inline-block w-auto" onchange="this.form.submit()">
                                            <option value="new" {{ $idea->status == 'new' ? 'selected' : '' }}>Новая</option>
                                            <option value="under_review" {{ $idea->status == 'under_review' ? 'selected' : '' }}>На рассмотрении</option>
                                            <option value="approved" {{ $idea->status == 'approved' ? 'selected' : '' }}>Одобренная</option>
                                            <option value="rejected" {{ $idea->status == 'rejected' ? 'selected' : '' }}>Отклонённая</option>
                                        </select>
                                    </form>
                                </td>
                                <td>{{ $idea->votes_count }}</td>
                                <td>{{ $idea->created_at->format('d.m.Y') }}</td>
                                <td>
                                    <form method="POST" action="{{ route('admin.ideas.destroy', $idea) }}" class="d-inline" onsubmit="return confirm('Вы уверены, что хотите удалить эту идею?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection