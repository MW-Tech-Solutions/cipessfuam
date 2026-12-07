@extends('layouts.public')

@section('title', 'Contact Us | IPESS - JOSTUM')

@section('content')
<section class="ipess-hero py-5">
    <div class="container">
        <span class="badge bg-warning text-dark mb-2"><i class="bi bi-telephone-fill me-1"></i>Official Secretariat</span>
        <h1 class="fw-bold text-white mb-2">Contact IPESS - JOSTUM</h1>
        <p class="text-light opacity-90 mb-0">Reach our Admissions Desk, Academic Units, or Centre Directorate during official office hours.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="ipess-card p-4 h-100">
                    <h5 class="fw-bold text-forest mb-4">Unified Contact Directory</h5>
                    <div class="d-grid gap-3 small">
                        <div class="d-flex gap-3">
                            <div class="ipess-icon-box flex-shrink-0"><i class="bi bi-geo-alt-fill"></i></div>
                            <div>
                                <div class="fw-bold text-dark">Campus Address</div>
                                <div class="text-muted">{{ $siteSettings['campus_address'] ?? 'IPESS Complex, JOSTUM, Makurdi, Benue State' }}</div>
                            </div>
                        </div>
                        <div class="d-flex gap-3">
                            <div class="ipess-icon-box flex-shrink-0"><i class="bi bi-telephone-fill"></i></div>
                            <div>
                                <div class="fw-bold text-dark">Official Telephone</div>
                                <div class="text-muted">{{ $siteSettings['official_phone'] ?? '+234 8066 321 522' }}</div>
                            </div>
                        </div>
                        <div class="d-flex gap-3">
                            <div class="ipess-icon-box flex-shrink-0"><i class="bi bi-envelope-fill"></i></div>
                            <div>
                                <div class="fw-bold text-dark">Official Email</div>
                                <div class="text-muted">{{ $siteSettings['official_email'] ?? 'cipess@cipessfuam.edu.ng' }}</div>
                            </div>
                        </div>
                        <div class="d-flex gap-3">
                            <div class="ipess-icon-box flex-shrink-0"><i class="bi bi-clock-fill"></i></div>
                            <div>
                                <div class="fw-bold text-dark">Office Hours</div>
                                <div class="text-muted">{{ $siteSettings['office_hours'] ?? 'Mon - Fri: 8:00 AM - 5:00 PM | Sat: 9:00 AM - 3:00 PM' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="ipess-card p-4 p-md-5">
                    <h5 class="fw-bold mb-3">Send an Institutional Inquiry</h5>
                    <form method="POST" action="{{ route('contact.submit') }}">
                        @csrf
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Full Name</label>
                                <input type="text" name="full_name" value="{{ old('full_name') }}" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Email Address</label>
                                <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
                            </div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Phone Number</label>
                                <input type="text" name="phone" value="{{ old('phone') }}" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Subject</label>
                                <input type="text" name="subject" value="{{ old('subject') }}" class="form-control" required>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-semibold">Message</label>
                            <textarea name="message" rows="5" class="form-control" required>{{ old('message') }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-ipess px-4">
                            <i class="bi bi-send-fill me-1"></i>Submit Inquiry
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
