@extends('layouts.app')

@section('title', $book->title)

@section('content')
<div class="container">
    <a href="{{ route('dashboard') }}" class="btn btn-secondary mb-3">← Kembali ke Dashboard</a>

    <div class="card mb-3 shadow">
        <div class="row g-0">
            <div class="col-md-4">
                @if($book->cover_image)
                    <img src="{{ asset('storage/' . $book->cover_image) }}" class="img-fluid rounded-start" alt="Cover {{ $book->title }}">
                @else
                    <img src="https://via.placeholder.com/300x400.png?text=No+Cover" class="img-fluid rounded-start" alt="No Cover">
                @endif
            </div>
            <div class="col-md-8">
                <div class="card-body">
                    <h2 class="card-title">{{ $book->title }}</h2>
                    <h5 class="text-muted mb-3">{{ $book->author }}</h5>
                    
                    <div class="book-info mb-4">
                        <table class="table table-borderless">
                            <tr>
                                <td style="width: 150px;"><strong>Penerbit</strong></td>
                                <td>: {{ $book->publisher ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Tahun Terbit</strong></td>
                                <td>: {{ $book->year_published ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>ISBN</strong></td>
                                <td>: {{ $book->isbn ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Kategori</strong></td>
                                <td>: {{ $book->category->name ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Stok Tersedia</strong></td>
                                <td>: 
                                    @if($book->stock > 0)
                                        <span class="badge bg-success">{{ $book->stock }} buku tersedia</span>
                                    @else
                                        <span class="badge bg-danger">Tidak tersedia</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                    
                    <hr>
                    <h5>Sinopsis:</h5>
                    <p style="white-space: pre-line; text-align: justify;">{{ $book->description ?? 'Sinopsis buku belum tersedia.' }}</p>
                    
                    <hr>
                    
                    <div class="rating-section mb-4">
                        <h5 class="mb-3"><i class="fas fa-star text-warning me-2"></i>Rating Buku</h5>
                        <div class="d-flex align-items-center mb-3 p-3 bg-light rounded">
                            <div class="rating-display text-center me-4">
                                <div class="display-4 mb-0 fw-bold text-primary">{{ number_format($book->average_rating, 1) }}</div>
                                <div class="stars fs-5">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= round($book->average_rating))
                                            <i class="fas fa-star text-warning"></i>
                                        @else
                                            <i class="far fa-star text-muted"></i>
                                        @endif
                                    @endfor
                                </div>
                                <div class="mt-1 text-muted small">({{ $book->ratings->count() }} rating)</div>
                            </div>
                            
                            @auth
                            <div class="flex-grow-1">
                                <form action="{{ route('books.rate', $book) }}" method="POST" id="ratingForm">
                                    @csrf
                                    <div class="mb-2">
                                        <label class="form-label fw-semibold">Beri rating:</label>
                                    </div>
                                    <div class="rating-stars">
                                        @php
                                            $userRating = auth()->user()->ratings()->where('book_id', $book->id)->first()?->rating ?? 0;
                                        @endphp
                                        @for($i = 1; $i <= 5; $i++)
                                            <label class="rating-star">
                                                <input type="radio" name="rating" value="{{ $i }}" {{ $userRating == $i ? 'checked' : '' }} onchange="this.form.submit()">
                                                <i class="fas fa-star {{ $userRating >= $i ? 'text-warning' : 'text-muted' }}"></i>
                                            </label>
                                        @endfor
                                    </div>
                                    @if($userRating > 0)
                                        <div class="mt-2">
                                            <small class="text-success"><i class="fas fa-check-circle me-1"></i>Anda memberikan rating {{ $userRating }} bintang</small>
                                        </div>
                                    @endif
                                </form>
                            </div>
                            @else
                            <div class="flex-grow-1 text-center">
                                <p class="text-muted mb-0">Login untuk memberikan rating</p>
                            </div>
                            @endauth
                        </div>
                    </div>

                    <style>
                        .rating-stars {
                            display: flex;
                            gap: 0.5rem;
                        }
                        
                        .rating-star {
                            cursor: pointer;
                            margin: 0;
                        }
                        
                        .rating-star input[type="radio"] {
                            display: none;
                        }
                        
                        .rating-star i {
                            font-size: 2rem;
                            transition: all 0.2s ease;
                        }
                        
                        .rating-star:hover i {
                            transform: scale(1.2);
                        }
                        
                        .rating-display {
                            min-width: 150px;
                            border-right: 2px solid var(--gray-300);
                            padding-right: 1.5rem;
                        }
                    </style>

                    <div class="comments-section">
                        <h5>Komentar</h5>
                        
                        @auth
                            <form action="{{ route('books.comment', $book) }}" method="POST" class="mb-4">
                                @csrf
                                <div class="form-group">
                                    <textarea name="comment" class="form-control" rows="3" placeholder="Tulis komentar Anda..."></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary mt-2">Kirim Komentar</button>
                            </form>
                        @endauth

                        <div class="comments-list">
                            @forelse($book->comments->sortByDesc('created_at') as $comment)
                                <div class="comment border-bottom pb-3 mb-3">
                                    <div class="d-flex gap-3">
                                        <div class="flex-shrink-0">
                                            <img src="{{ $comment->user->profile && $comment->user->profile->avatar ? asset('storage/' . $comment->user->profile->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($comment->user->name) . '&size=50&background=667eea&color=fff' }}" 
                                                 alt="{{ $comment->user->name }}" 
                                                 class="rounded-circle"
                                                 style="width: 50px; height: 50px; object-fit: cover; border: 2px solid #e0e0e0;">
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div>
                                                    <h6 class="mb-0">{{ $comment->user->name }}</h6>
                                                    <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
                                                </div>
                                                @auth
                                                @if(Auth::user()->role === 'admin' || Auth::user()->role === 'petugas' || Auth::id() === $comment->user_id)
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-link text-muted p-0" type="button" id="dropdownComment{{ $comment->id }}" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="fas fa-ellipsis-v"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownComment{{ $comment->id }}">
                                                        @if(Auth::id() === $comment->user_id)
                                                        <li>
                                                            <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#editCommentModal{{ $comment->id }}">
                                                                <i class="fas fa-edit me-2"></i>Edit
                                                            </a>
                                                        </li>
                                                        @endif
                                                        <li>
                                                            <form action="{{ route('comments.delete', $comment->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus komentar ini?')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="dropdown-item text-danger">
                                                                    <i class="fas fa-trash me-2"></i>Hapus
                                                                </button>
                                                            </form>
                                                        </li>
                                                    </ul>
                                                </div>
                                                @endif
                                                @endauth
                                            </div>
                                            <p class="mb-2 mt-2" id="comment-text-{{ $comment->id }}">{{ $comment->comment }}</p>
                                            
                                            <!-- Like/Dislike & Reply Buttons -->
                                            <div class="d-flex align-items-center gap-3 mb-2">
                                                @auth
                                                <form action="{{ route('comments.like', $comment->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="action" value="like">
                                                    <button type="submit" class="btn btn-sm btn-link text-decoration-none p-0 {{ $comment->userLikeStatus(Auth::id()) === 'like' ? 'text-primary fw-bold' : 'text-muted' }}">
                                                        <i class="fas fa-thumbs-up me-1"></i>{{ $comment->likesCount() }}
                                                    </button>
                                                </form>
                                                
                                                <form action="{{ route('comments.like', $comment->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="action" value="dislike">
                                                    <button type="submit" class="btn btn-sm btn-link text-decoration-none p-0 {{ $comment->userLikeStatus(Auth::id()) === 'dislike' ? 'text-danger fw-bold' : 'text-muted' }}">
                                                        <i class="fas fa-thumbs-down me-1"></i>{{ $comment->dislikesCount() }}
                                                    </button>
                                                </form>
                                                
                                                <button class="btn btn-sm btn-link text-decoration-none p-0 text-muted" onclick="toggleReplyForm({{ $comment->id }})">
                                                    <i class="fas fa-reply me-1"></i>Balas
                                                </button>
                                                @endauth
                                            </div>

                                            <!-- Reply Form (Hidden by default) -->
                                            @auth
                                            <div id="reply-form-{{ $comment->id }}" class="reply-form mt-2" style="display: none;">
                                                <form action="{{ route('comments.reply', $comment->id) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="parent_user_id" id="parent-user-{{ $comment->id }}" value="">
                                                    <div class="d-flex gap-2">
                                                        <img src="{{ Auth::user()->profile && Auth::user()->profile->avatar ? asset('storage/' . Auth::user()->profile->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&size=35&background=667eea&color=fff' }}" 
                                                             alt="{{ Auth::user()->name }}" 
                                                             class="rounded-circle"
                                                             style="width: 35px; height: 35px; object-fit: cover;">
                                                        <div class="flex-grow-1">
                                                            <div id="mention-tag-{{ $comment->id }}" class="mention-tag mb-1" style="display: none;">
                                                                <small class="text-muted">Membalas: <strong id="mention-name-{{ $comment->id }}"></strong></small>
                                                                <button type="button" class="btn btn-sm btn-link text-danger p-0 ms-2" onclick="clearMention({{ $comment->id }})">
                                                                    <i class="fas fa-times"></i>
                                                                </button>
                                                            </div>
                                                            <textarea name="reply" id="reply-textarea-{{ $comment->id }}" class="form-control form-control-sm" rows="2" placeholder="Tulis balasan Anda..." required></textarea>
                                                            <div class="mt-2">
                                                                <button type="submit" class="btn btn-primary btn-sm">Kirim</button>
                                                                <button type="button" class="btn btn-secondary btn-sm" onclick="closeReplyForm({{ $comment->id }})">Batal</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                            @endauth

                                            <!-- Replies List -->
                                            @if($comment->replies->count() > 0)
                                            <div class="replies-list mt-3">
                                                @foreach($comment->replies->sortBy('created_at') as $reply)
                                                <div class="reply d-flex gap-2 mb-3">
                                                    <img src="{{ $reply->user->profile && $reply->user->profile->avatar ? asset('storage/' . $reply->user->profile->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($reply->user->name) . '&size=35&background=667eea&color=fff' }}" 
                                                         alt="{{ $reply->user->name }}" 
                                                         class="rounded-circle flex-shrink-0"
                                                         style="width: 35px; height: 35px; object-fit: cover; border: 2px solid #e0e0e0;">
                                                    <div class="flex-grow-1">
                                                        <div class="d-flex justify-content-between align-items-start">
                                                            <div>
                                                                <h6 class="mb-0 small">
                                                                    {{ $reply->user->name }}
                                                                    @if($reply->parent_user_id)
                                                                        <i class="fas fa-arrow-right mx-1 text-muted" style="font-size: 0.7rem;"></i>
                                                                        <span class="text-primary">@if($reply->parentUser){{ $reply->parentUser->name }}@endif</span>
                                                                    @endif
                                                                </h6>
                                                                <small class="text-muted" style="font-size: 0.75rem;">{{ $reply->created_at->diffForHumans() }}</small>
                                                            </div>
                                                            <div class="d-flex gap-2">
                                                                @auth
                                                                <button class="btn btn-sm btn-link text-muted p-0" onclick="replyToReply({{ $comment->id }}, {{ $reply->user_id }}, '{{ $reply->user->name }}')" title="Balas">
                                                                    <i class="fas fa-reply" style="font-size: 0.8rem;"></i>
                                                                </button>
                                                                @if(Auth::user()->role === 'admin' || Auth::user()->role === 'petugas' || Auth::id() === $reply->user_id)
                                                                <div class="dropdown">
                                                                    <button class="btn btn-sm btn-link text-muted p-0" type="button" id="dropdownReply{{ $reply->id }}" data-bs-toggle="dropdown" aria-expanded="false">
                                                                        <i class="fas fa-ellipsis-v" style="font-size: 0.8rem;"></i>
                                                                    </button>
                                                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownReply{{ $reply->id }}">
                                                                        @if(Auth::id() === $reply->user_id)
                                                                        <li>
                                                                            <a class="dropdown-item small" href="#" data-bs-toggle="modal" data-bs-target="#editReplyModal{{ $reply->id }}">
                                                                                <i class="fas fa-edit me-2"></i>Edit
                                                                            </a>
                                                                        </li>
                                                                        @endif
                                                                        <li>
                                                                            <form action="{{ route('replies.delete', $reply->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus balasan ini?')">
                                                                                @csrf
                                                                                @method('DELETE')
                                                                                <button type="submit" class="dropdown-item small text-danger">
                                                                                    <i class="fas fa-trash me-2"></i>Hapus
                                                                                </button>
                                                                            </form>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                                @endif
                                                                @endauth
                                                            </div>
                                                        </div>
                                                        <p class="mb-0 small mt-1">{{ $reply->reply }}</p>
                                                        
                                                        {{-- Like/Dislike Balasan --}}
                                                        <div class="mt-2">
                                                            @auth
                                                            @php
                                                                $replyLikeStatus = $reply->userLikeStatus(Auth::id());
                                                            @endphp
                                                            <form action="{{ route('replies.like', $reply->id) }}" method="POST" class="d-inline">
                                                                @csrf
                                                                <input type="hidden" name="action" value="like">
                                                                <button type="submit" class="btn btn-sm p-0 me-2 {{ $replyLikeStatus === 'like' ? 'text-primary' : 'text-muted' }}" title="Suka">
                                                                    <i class="fas fa-thumbs-up"></i>
                                                                    <span class="small ms-1">{{ $reply->likesCount() }}</span>
                                                                </button>
                                                            </form>
                                                            <form action="{{ route('replies.like', $reply->id) }}" method="POST" class="d-inline">
                                                                @csrf
                                                                <input type="hidden" name="action" value="dislike">
                                                                <button type="submit" class="btn btn-sm p-0 {{ $replyLikeStatus === 'dislike' ? 'text-danger' : 'text-muted' }}" title="Tidak Suka">
                                                                    <i class="fas fa-thumbs-down"></i>
                                                                    <span class="small ms-1">{{ $reply->dislikesCount() }}</span>
                                                                </button>
                                                            </form>
                                                            @else
                                                            <span class="text-muted small">
                                                                <i class="fas fa-thumbs-up"></i> {{ $reply->likesCount() }}
                                                                <i class="fas fa-thumbs-down ms-2"></i> {{ $reply->dislikesCount() }}
                                                            </span>
                                                            @endauth
                                                        </div>
                                                    </div>
                                                </div>
                                                @endforeach
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <p class="text-muted">Belum ada komentar untuk buku ini.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Edit Comment Modals --}}
    @auth
    @foreach($book->comments as $comment)
    @if(Auth::id() === $comment->user_id)
    <div class="modal fade" id="editCommentModal{{ $comment->id }}" tabindex="-1" aria-labelledby="editCommentModalLabel{{ $comment->id }}" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editCommentModalLabel{{ $comment->id }}">Edit Komentar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('comments.update', $comment->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="editComment{{ $comment->id }}" class="form-label">Komentar</label>
                            <textarea class="form-control" id="editComment{{ $comment->id }}" name="comment" rows="4" required>{{ $comment->comment }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
    @endforeach
    @endauth

    {{-- Edit Reply Modals --}}
    @auth
    @foreach($book->comments as $comment)
        @foreach($comment->replies as $reply)
        @if(Auth::id() === $reply->user_id)
        <div class="modal fade" id="editReplyModal{{ $reply->id }}" tabindex="-1" aria-labelledby="editReplyModalLabel{{ $reply->id }}" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editReplyModalLabel{{ $reply->id }}">Edit Balasan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('replies.update', $reply->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="editReply{{ $reply->id }}" class="form-label">Balasan</label>
                                <textarea class="form-control" id="editReply{{ $reply->id }}" name="reply" rows="3" required>{{ $reply->reply }}</textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endif
        @endforeach
    @endforeach
    @endauth

    {{-- Section Buku Rekomendasi --}}
    @if($relatedBooks && $relatedBooks->count() > 0)
    <div class="mt-5">
        <h4 class="mb-3"><i class="fas fa-book-reader me-2"></i>Buku Terkait / Rekomendasi</h4>
        <div class="row">
            @foreach($relatedBooks as $relatedBook)
            <div class="col-md-3 mb-3">
                <div class="card h-100 shadow-sm">
                    <a href="{{ route('books.show', $relatedBook) }}" class="text-decoration-none">
                        @if($relatedBook->cover_image)
                            <img src="{{ asset('storage/' . $relatedBook->cover_image) }}" class="card-img-top" alt="{{ $relatedBook->title }}" style="height: 250px; object-fit: cover;">
                        @else
                            <img src="https://via.placeholder.com/200x300.png?text=No+Cover" class="card-img-top" alt="No Cover" style="height: 250px; object-fit: cover;">
                        @endif
                        <div class="card-body">
                            <h6 class="card-title text-dark">{{ Str::limit($relatedBook->title, 50) }}</h6>
                            <p class="card-text text-muted small">{{ $relatedBook->author }}</p>
                            <div class="d-flex align-items-center">
                                <div class="stars small">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= round($relatedBook->average_rating))
                                            <i class="fas fa-star text-warning"></i>
                                        @else
                                            <i class="far fa-star text-warning"></i>
                                        @endif
                                    @endfor
                                </div>
                                <span class="ms-2 small text-muted">({{ number_format($relatedBook->average_rating, 1) }})</span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<style>
    .reply-form {
        background-color: #f8f9fa;
        padding: 10px;
        border-radius: 8px;
        border-left: 3px solid #667eea;
    }
    
    .replies-list {
        background-color: #f8f9fa;
        padding: 10px;
        border-radius: 8px;
        border-left: 3px solid #ddd;
    }
</style>
@endpush

@push('scripts')
<script>
function toggleReplyForm(commentId) {
    const form = document.getElementById('reply-form-' + commentId);
    if (form.style.display === 'none') {
        form.style.display = 'block';
        // Clear mention when opening
        clearMention(commentId);
    } else {
        form.style.display = 'none';
    }
}

function closeReplyForm(commentId) {
    const form = document.getElementById('reply-form-' + commentId);
    form.style.display = 'none';
    clearMention(commentId);
    // Clear textarea
    document.getElementById('reply-textarea-' + commentId).value = '';
}

function replyToReply(commentId, parentUserId, parentUserName) {
    // Show reply form
    const form = document.getElementById('reply-form-' + commentId);
    form.style.display = 'block';
    
    // Set parent user ID
    document.getElementById('parent-user-' + commentId).value = parentUserId;
    
    // Show mention tag
    const mentionTag = document.getElementById('mention-tag-' + commentId);
    const mentionName = document.getElementById('mention-name-' + commentId);
    mentionTag.style.display = 'block';
    mentionName.textContent = parentUserName;
    
    // Focus textarea
    document.getElementById('reply-textarea-' + commentId).focus();
}

function clearMention(commentId) {
    // Hide mention tag
    const mentionTag = document.getElementById('mention-tag-' + commentId);
    mentionTag.style.display = 'none';
    
    // Clear parent user ID
    document.getElementById('parent-user-' + commentId).value = '';
}
</script>
@endpush
