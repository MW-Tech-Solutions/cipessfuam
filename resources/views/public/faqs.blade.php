@extends('layouts.public')

@section('title', 'Frequently Asked Questions | IPESS - JOSTUM')

@section('content')
<section class="ipess-hero py-5">
    <div class="container">
        <span class="badge bg-warning text-dark mb-2"><i class="bi bi-question-circle-fill me-1"></i>Admissions &amp; SPESSE Helpdesk</span>
        <h1 class="fw-bold text-white mb-2">Frequently Asked Questions</h1>
        <p class="text-light opacity-90 mb-0">Search answers on SPESSE programmes, Track A-E eligibility, 200-level transfer CGPA, and tuition waivers.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <form method="GET" action="{{ route('faqs') }}" class="ipess-card p-3 mb-4">
            <div class="row g-2 align-items-center">
                <div class="col-md-5">
                    <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Search questions or keywords (e.g., CGPA, Track B, SPESSE)...">
                </div>
                <div class="col-md-4">
                    <select name="category" class="form-select">
                        <option value="">All Categories</option>
                        @foreach(\App\Models\Faq::CATEGORIES as $cat)
                            <option value="{{ $cat }}" @selected($category === $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-grid">
                    <button type="submit" class="btn btn-ipess"><i class="bi bi-search me-1"></i>Filter FAQs</button>
                </div>
            </div>
        </form>

        <div class="accordion" id="faqsPageAccordion">
            @forelse($faqs as $idx => $faq)
                <div class="accordion-item ipess-card mb-2 overflow-hidden">
                    <h2 class="accordion-header">
                        <button class="accordion-button {{ $idx > 0 ? 'collapsed' : '' }} fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faqRow{{ $faq->id }}">
                            <span class="badge ipess-badge-soft me-2">{{ $faq->category }}</span> {{ $faq->question }}
                        </button>
                    </h2>
                    <div id="faqRow{{ $faq->id }}" class="accordion-collapse collapse {{ $idx === 0 ? 'show' : '' }}" data-bs-parent="#faqsPageAccordion">
                        <div class="accordion-body text-secondary">{{ $faq->answer }}</div>
                    </div>
                </div>
            @empty
                <div class="ipess-card p-5 text-center text-muted">
                    <i class="bi bi-search fs-1 d-block mb-2"></i>
                    No FAQs matched your search filter.
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
