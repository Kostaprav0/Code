@extends('layouts.app')

@section('title', 'Главная')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-body text-center py-5">
                    <h1 class="display-4 mb-3">Добро пожаловать в Сервис идей ФосАгро</h1>
                    <p class="lead text-muted mb-4">Ваш голос важен! Делитесь идеями по улучшению работы предприятия.</p>
                    
                    @guest
                        <div class="d-grid gap-3 d-sm-flex justify-content-sm-center">
                            <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-4 me-sm-3">Зарегистрироваться</a>
                            <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-lg px-4">Войти</a>
                        </div>
                    @else
                        <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                            <a href="{{ route('ideas.create') }}" class="btn btn-success btn-lg px-4 me-sm-3">
                                <i class="fas fa-plus-circle me-2"></i> Предложить идею
                            </a>
                            <a href="{{ route('ideas.index') }}" class="btn btn-primary btn-lg px-4">
                                <i class="fas fa-lightbulb me-2"></i> Просмотреть идеи
                            </a>
                        </div>
                    @endguest
                </div>
            </div>
        </div>
    </div>
</div>
@endsection