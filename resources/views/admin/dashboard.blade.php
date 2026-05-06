@extends('layouts.app')

@section('title', 'Админ-панель')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <h2>Административная панель</h2>
            
            <div class="row g-4 mt-3">
                <!-- Статистика -->
                <div class="col-md-6 col-lg-3">
                    <div class="card text-white bg-primary h-100">
                        <div class="card-body">
                            <h5 class="card-title">Всего идей</h5>
                            <p class="card-text display-6">{{ $totalIdeas }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="card text-white bg-success h-100">
                        <div class="card-body">
                            <h5 class="card-title">Одобренные</h5>
                            <p class="card-text display-6">{{ $ideasByStatus['approved'] }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="card text-white bg-warning h-100">
                        <div class="card-body">
                            <h5 class="card-title">На рассмотрении</h5>
                            <p class="card-text display-6">{{ $ideasByStatus['under_review'] }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="card text-white bg-danger h-100">
                        <div class="card-body">
                            <h5 class="card-title">Пользователей</h5>
                            <p class="card-text display-6">{{ $totalUsers }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Быстрые ссылки -->
            <div class="row g-4 mt-4">
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-users fa-3x text-primary mb-3"></i>
                            <h5>Пользователи</h5>
                            <p class="text-muted">Управление ролями и доступом</p>
                            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-primary">Управлять</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-lightbulb fa-3x text-warning mb-3"></i>
                            <h5>Идеи</h5>
                            <p class="text-muted">Модерация и изменение статусов</p>
                            <a href="{{ route('admin.ideas.index') }}" class="btn btn-outline-warning">Модерировать</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-comments fa-3x text-success mb-3"></i>
                            <h5>Комментарии</h5>
                            <p class="text-muted">Просмотр и удаление</p>
                            <a href="{{ route('admin.comments.index') }}" class="btn btn-outline-success">Просмотреть</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection