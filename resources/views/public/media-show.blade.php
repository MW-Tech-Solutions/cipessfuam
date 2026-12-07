@extends('layouts.public')

@section('title', $post->title . ' | IPESS - JOSTUM')

@section('content')
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="ipess-card p-4 p-md-5">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-3 small">
                        <span class="badge ipess-badge-soft">{{ $post->type_label }}</span>
                        <span class="text-muted"><i class="bi bi-calendar3 me-1"></i>Published {{ $post->published_at?->format('F d, Y') }}</span>
                        @if($post->event_date)
                            <span class="badge ipess-badge-gold"><i class="bi bi-calendar-event me-1"></i>Event: {{ $post->event_date->format('M d, Y') }}</span>
                        @endif
                    </div>

                    <h1 class="h2 fw-bold mb-3">{{ $post->title }}</h1>
                    <p class="lead text-muted border-start border-4 border-success ps-3 mb-4">{{ $post->summary }}</p>

                    @if($post->cover_image_path)
                        <img src="{{ asset('storage/' . $post->cover_image_path) }}" class="img-fluid rounded mb-4 w-100" style="max-height: 400px; object-fit: cover;" alt="{{ $post->title }}">
                    @endif

                    <div class="text-dark" style="white-space: pre-line;">{!! \App\Services\HtmlSanitizer::clean($post->body) !!}</div>

                    @if($post->attachment_pdf_path)
                        <div class="mt-4 p-3 rounded bg-light border d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold small"><i class="bi bi-file-earmark-pdf-fill text-danger me-2"></i>Official Bulletin / Attachment (PDF)</div>
                                <div class="small text-muted">Download the attached institutional document.</div>
                            </div>
                            <a href="{{ asset('storage/' . $post->attachment_pdf_path) }}" target="_blank" class="btn btn-ipess btn-sm">
                                <i class="bi bi-download me-1"></i>Download PDF
                            </a>
                        </div>
                    @endif

                    <div class="mt-4 pt-3 border-top">
                        <a href="{{ route('media.index') }}" class="btn btn-outline-ipess btn-sm">
                            <i class="bi bi-arrow-left me-1"></i>Back to Media &amp; Bulletins
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="ipess-card p-4">
                    <h6 class="fw-bold text-forest mb-3">Recent Publications</h6>
                    <div class="list-group list-group-flush small">
                        @foreach($related as $item)
                            <a href="{{ route('media.show', $item->slug) }}" class="list-group-item list-group-item-action px-0 py-3">
                                <div class="badge ipess-badge-soft mb-1">{{ $item->type_label }}</div>
                                <div class="fw-semibold text-dark">{{ $item->title }}</div>
                                <div class="text-muted">{{ $item->published_at?->format('M d, Y') }}</div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
