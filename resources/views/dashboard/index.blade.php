@extends('layouts.app')

@section('title', 'Личный кабинет')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <h2>Личный кабинет</h2>
            <ul class="nav nav-tabs mb-4" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="ideas-tab" data-bs-toggle="tab" data-bs-target="#ideas" type="button" role="tab" aria-controls="ideas" aria-selected="true">
                        Мои идеи
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="votes-tab" data-bs-toggle="tab" data-bs-target="#votes" type="button" role="tab" aria-controls="votes" aria-selected="false">
                        Мои голоса
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="myTabContent">
                <!-- Мои идеи -->
                <div class="tab-pane fade show active" id="ideas" role="tabpanel" aria-labelledby="ideas-tab">
                    @if($myIdeas->isEmpty())
                        <div class="card">
                            <div class="card-body text-center text-muted">
                                <i class="fas fa-lightbulb fa-3x mb-3"></i>
                                <p class="mb-0">Вы пока не предложили ни одной идеи.</p>
                                <a href="{{ route('ideas.create') }}" class="btn btn-success mt-3">
                                    <i class="fas fa-plus-circle me-2"></i> Предложить идею
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Заголовок</th>
                                        <th>Статус</th>
                                        <th>Голосов</th>
                                        <th>Дата</th>
                                        <th>Действия</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($myIdeas as $idea)
                                        <tr>
                                            <td>
                                                <a href="{{ route('ideas.show', $idea) }}" class="text-decoration-none">
                                                    {{ $idea->title }}
                                                </a>
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $idea->status == 'new' ? 'primary' : ($idea->status == 'under_review' ? 'warning' : ($idea->status == 'approved' ? 'success' : 'danger')) }}">
                                                    {{ 
                                                        $idea->status == 'new' ? 'Новая' : 
                                                        ($idea->status == 'under_review' ? 'На рассмотрении' : 
                                                        ($idea->status == 'approved' ? 'Одобренная' : 'Отклонённая')) 
                                                    }}
                                                </span>
                                            </td>
                                            <td>{{ $idea->votes_count }}</td>
                                            <td>{{ $idea->created_at->format('d.m.Y') }}</td>
                                            <td>
                                                <a href="{{ route('ideas.edit', $idea) }}" class="btn btn-sm btn-outline-primary me-1">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form method="POST" action="{{ route('ideas.destroy', $idea) }}" class="d-inline" onsubmit="return confirm('Вы уверены?')">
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
                    @endif
                </div>

                <!-- Мои голоса -->
                <div class="tab-pane fade" id="votes" role="tabpanel" aria-labelledby="votes-tab">
                    @if($votedIdeas->isEmpty())
                        <div class="card">
                            <div class="card-body text-center text-muted">
                                <i class="fas fa-thumbs-up fa-3x mb-3"></i>
                                <p class="mb-0">Вы пока не поддержали ни одну идею.</p>
                            </div>
                        </div>
                    @else
                        <div class="row g-4">
                            @foreach($votedIdeas as $idea)
                                <div class="col-md-6">
                                    @include('ideas.partials.idea-card', ['idea' => $idea])
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection