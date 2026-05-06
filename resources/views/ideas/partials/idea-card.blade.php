<div class="card h-100 shadow-sm">
    <div class="card-body">
        <h5 class="card-title mb-3">
            <a href="{{ route('ideas.show', $idea) }}" class="text-decoration-none">
                {{ $idea->title }}
            </a>
        </h5>
        
        <p class="card-text text-muted mb-3">
            {{ Str::limit($idea->description, 100) }}
        </p>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="small text-muted">
                <i class="fas fa-user me-1"></i> {{ $idea->user->name }}
            </div>
            <div class="small text-muted">
                <i class="far fa-clock me-1"></i> {{ $idea->created_at->diffForHumans() }}
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="badge bg-{{ $idea->status == 'new' ? 'primary' : ($idea->status == 'under_review' ? 'warning' : ($idea->status == 'approved' ? 'success' : 'danger')) }}">
                {{ 
                    $idea->status == 'new' ? 'Новая' : 
                    ($idea->status == 'under_review' ? 'На рассмотрении' : 
                    ($idea->status == 'approved' ? 'Одобренная' : 'Отклонённая')) 
                }}
            </span>
            
            <div class="d-flex align-items-center">
                <i class="fas fa-thumbs-up text-success me-1"></i>
                <span>{{ $idea->votes_count }}</span>
            </div>
        </div>
    </div>
    <div class="card-footer bg-white">
        <a href="{{ route('ideas.show', $idea) }}" class="btn btn-sm btn-outline-primary w-100">
            Подробнее
        </a>
    </div>
</div>