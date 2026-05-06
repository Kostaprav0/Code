@extends('layouts.app')

@section('title', 'Создать идею')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Создание новой идеи</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('ideas.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="title" class="form-label">Заголовок</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                   id="title" name="title" value="{{ old('title') }}" required autofocus>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Описание</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="6" required>{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('ideas.index') }}" class="btn btn-secondary">Отмена</a>
                            <button type="submit" class="btn btn-success">Создать идею</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection