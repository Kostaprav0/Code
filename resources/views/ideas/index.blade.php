@extends('layouts.app')

@section('title', 'Идеи')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Идеи сотрудников</h2>
                @auth
                    <a href="{{ route('ideas.create') }}" class="btn btn-success">
                        <i class="fas fa-plus-circle me-2"></i> Новая идея
                    </a>
                @endauth
            </div>

            <!-- Фильтры и поиск -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" action="{{ route('ideas.index') }}" class="row g-3">
                        <div class="col-md-6">
                            <input type="text" name="search" class="form-control" placeholder="Поиск по заголовку или описанию..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-3">
                            <select name="status" class="form-select">
                                <option value="">Все статусы</option>
                                <option value="new" {{ request('status') == 'new' ? 'selected' : '' }}>Новые</option>
                                <option value="under_review" {{ request('status') == 'under_review' ? 'selected' : '' }}>На рассмотрении</option>
                                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Одобренные</option>
                                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Отклонённые</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="sort" class="form-select">
                                <option value="">Новые сначала</option>
                                <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Старые сначала</option>
                                <option value="votes" {{ request('sort') == 'votes' ? 'selected' : '' }}>По популярности</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">Применить фильтры</button>
                            <a href="{{ route('ideas.index') }}" class="btn btn-secondary">Сбросить</a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Список идей -->
            @if($ideas->isEmpty())
                <div class="card">
                    <div class="card-body text-center text-muted">
                        <i class="fas fa-lightbulb fa-3x mb-3"></i>
                        <p class="mb-0">Пока нет ни одной идеи. Будьте первым!</p>
                    </div>
                </div>
            @else
                <div class="row g-4">
                    @foreach($ideas as $idea)
                        <div class="col-md-6 col-lg-4">
                            @include('ideas.partials.idea-card', ['idea' => $idea])
                        </div>
                    @endforeach
                </div>

                <div class="mt-4">
                    {{ $ideas->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection