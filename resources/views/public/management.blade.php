@extends('layouts.public')

@section('title', 'Management Committee | IPESS - JOSTUM')

@section('content')
<section class="ipess-hero py-5">
    <div class="container">
        <span class="badge bg-warning text-dark mb-2"><i class="bi bi-people-fill me-1"></i>Governance Directory</span>
        <h1 class="fw-extrabold text-white mb-2">IPESS - JOSTUM Management Committee</h1>
        <p class="text-light opacity-90 mb-0">
            Academic leadership, university governance, and unit directorate overseeing the World Bank SPESSE Centre of Excellence.
        </p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            @foreach($leaders as $leader)
                @php
                    $initials = collect(explode(' ', $leader->full_name))->filter()->take(2)->map(fn($w) => strtoupper(substr($w, 0, 1)))->implode('');
                    $photoUrl = $leader->photo_path ? asset('storage/' . $leader->photo_path) : '';
                @endphp
                <div class="col-md-6 col-lg-4">
                    <div class="ipess-card ipess-card-hover h-100 overflow-hidden d-flex flex-column">
                        <div class="position-relative bg-light" style="aspect-ratio: 1 / 1;">
                            @if($photoUrl)
                                <img src="{{ $photoUrl }}" alt="{{ $leader->full_name }}" class="w-100 h-100 d-block" style="object-fit: cover; object-position: center top;">
                            @else
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-success-subtle text-forest fw-extrabold display-4">{{ $initials }}</div>
                            @endif
                            <span class="badge ipess-badge-gold position-absolute top-0 start-0 m-3 shadow-sm">{{ $leader->category_label }}</span>
                        </div>
                        <div class="p-4 d-flex flex-column flex-grow-1">
                            @if($leader->unit_name)
                                <div class="small text-muted mb-1"><i class="bi bi-building me-1 text-forest"></i>{{ $leader->unit_name }}</div>
                            @endif
                            <h5 class="fw-bold mb-0">{{ $leader->full_name }}</h5>
                            <div class="small text-gold fw-semibold mb-1">{{ $leader->titles_credentials }}</div>
                            <div class="small fw-semibold text-forest mb-2">{{ $leader->designation }}</div>
                            <p class="small text-secondary flex-grow-1 mb-3">{{ \Illuminate\Support\Str::limit($leader->bio, 150) }}</p>
                            <div class="pt-2 border-top">
                                <button type="button"
                                        class="btn btn-ipess btn-sm w-100"
                                        data-bs-toggle="modal"
                                        data-bs-target="#leaderProfileModal"
                                        data-name="{{ $leader->full_name }}"
                                        data-credentials="{{ $leader->titles_credentials }}"
                                        data-designation="{{ $leader->designation }}"
                                        data-category="{{ $leader->category_label }}"
                                        data-unit="{{ $leader->unit_name ?? 'IPESS - JOSTUM' }}"
                                        data-bio="{{ $leader->bio }}"
                                        data-photo="{{ $photoUrl }}"
                                        data-initials="{{ $initials }}">
                                    <i class="bi bi-arrows-fullscreen me-1"></i>View Large Portrait &amp; Full Bio
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<x-leader-profile-modal />
@endsection
