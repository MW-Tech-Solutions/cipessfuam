@extends('layouts.public')

@section('title', 'Media, News & Quarterly Bulletins | IPESS - JOSTUM')

@section('content')
<section class="ipess-hero py-5">
    <div class="container">
        <span class="badge bg-warning text-dark mb-2"><i class="bi bi-newspaper me-1"></i>Institutional Communications</span>
        <h1 class="fw-bold text-white mb-2">Media, News, Events &amp; Bulletins</h1>
        <p class="text-light opacity-90 mb-0">Official IPESS-JOSTUM announcements, stakeholder workshops, and SPESSE quarterly publications.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <ul class="nav nav-pills mb-4 gap-2">
            @foreach(['all' => 'All Publications', 'news' => 'News', 'event' => 'Events', 'bulletin' => 'Quarterly Bulletins', 'announcement' => 'Announcements'] as $key => $label)
                <li class="nav-item">
                    <a class="nav-link {{ $type === $key ? 'active bg-success' : 'bg-white border text-dark' }}" href="{{ route('media.index', $key === 'all' ? [] : ['type' => $key]) }}">
                        {{ $label }}
                    </a>
                </li>
            @endforeach
        </ul>

        <div class="row g-4">
            @forelse($posts as $post)
                <div class="col-md-6 col-lg-4">
                    <div class="ipess-card ipess-card-hover h-100 overflow-hidden d-flex flex-column">
                        @if($post->cover_image_path)
                            <img src="{{ asset('storage/' . $post->cover_image_path) }}" class="w-100" style="height: 185px; object-fit: cover;" alt="{{ $post->title }}">
                        @endif
                        <div class="p-4 d-flex flex-column flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center mb-2 small">
                                <span class="badge ipess-badge-soft">{{ $post->type_label }}</span>
                                <span class="text-muted">{{ $post->published_at?->format('M d, Y') }}</span>
                            </div>
                            <h5 class="fw-bold mb-2">{{ $post->title }}</h5>
                            <p class="small text-secondary flex-grow-1">{{ $post->summary }}</p>
                            @if($post->event_date)
                                <div class="small text-forest fw-semibold mb-2">
                                    <i class="bi bi-calendar-event me-1"></i>Event Date: {{ $post->event_date->format('M d, Y') }}
                                </div>
                            @endif
                            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                <a href="{{ route('media.show', $post->slug) }}" class="small fw-semibold text-forest text-decoration-none">
                                    Read Full Article <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                                @if($post->attachment_pdf_path)
                                    <a href="{{ asset('storage/' . $post->attachment_pdf_path) }}" target="_blank" class="badge bg-danger text-decoration-none">
                                        <i class="bi bi-file-earmark-pdf me-1"></i>PDF
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="ipess-card p-5 text-center text-muted">
                        <i class="bi bi-journal-x fs-1 d-block mb-2"></i>
                        No active publications found in this category.
                    </div>
                </div>
            @endforelse
        </div>

        <div class="mt-4">{{ $posts->links() }}</div>
    </div>
</section>
@endsection
