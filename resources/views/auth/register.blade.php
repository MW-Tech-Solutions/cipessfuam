@extends('layouts.public')

@section('title', 'Applicant Registration | IPESS - JOSTUM')

@section('content')
<section class="py-4 py-lg-5">
    <div class="container">
        <div class="row g-4 align-items-stretch ipess-auth-shell">
            <!-- Left Institutional Admissions Overview Panel -->
            <div class="col-lg-5 d-none d-lg-flex">
                <div class="ipess-auth-visual w-100 p-5 d-flex flex-column justify-content-between">
                    <div class="ipess-auth-visual-bg" style="background-image: url('{{ asset('images/cipess/hero_2.jpg') }}');"></div>
                    <div class="ipess-auth-visual-overlay"></div>

                    <div class="ipess-auth-visual-content">
                        <div class="mb-4">
                            <x-logo-ipess height="48" :light="true" />
                        </div>
                        <span class="badge rounded-pill bg-warning text-dark fw-bold px-3 py-2 mb-3">
                            <i class="bi bi-mortarboard-fill me-1"></i> {{ $siteSettings['academic_session'] ?? '2026/2027' }} Online Admissions
                        </span>
                        <h2 class="h2 fw-extrabold text-white mb-3">
                            Begin Your PESS Certification or Degree Journey
                        </h2>
                        <p class="small text-light opacity-90 mb-4">
                            Create your prospective applicant profile to apply into Track A (Short Executive), Track B (World Bank Sponsored Advanced Certificate), Track C (PGD), Track D (MSc / PhD), or Track E (BSc).
                        </p>

                        <ul class="list-unstyled small d-grid gap-3">
                            <li class="d-flex align-items-start gap-2">
                                <i class="bi bi-1-circle-fill text-warning fs-5"></i>
                                <span><strong>Create Account:</strong> Instant access to your personal Admissions Dashboard.</span>
                            </li>
                            <li class="d-flex align-items-start gap-2">
                                <i class="bi bi-2-circle-fill text-warning fs-5"></i>
                                <span><strong>Complete 5-Step Wizard:</strong> Select Track &amp; Unit, upload credentials, and submit.</span>
                            </li>
                            <li class="d-flex align-items-start gap-2">
                                <i class="bi bi-3-circle-fill text-warning fs-5"></i>
                                <span><strong>Track &amp; Print Offer:</strong> Monitor screening status and print your Official Admission Letter.</span>
                            </li>
                        </ul>
                    </div>

                    <div class="ipess-auth-visual-content pt-4 mt-4 border-top border-light border-opacity-10">
                        <x-logo-jostum height="38" :light="true" />
                    </div>
                </div>
            </div>

            <!-- Right Registration Form Card -->
            <div class="col-lg-7 d-flex flex-column justify-content-center">
                <div class="ipess-auth-card p-4 p-md-5">
                    <div class="d-lg-none text-center mb-4">
                        <x-logo-ipess height="46" />
                    </div>

                    <div class="mb-4">
                        <span class="badge ipess-badge-soft mb-2">New Prospective Applicant</span>
                        <h3 class="fw-extrabold mb-1">Create Applicant Account</h3>
                        <p class="text-muted small mb-0">Fill in your accurate details as they appear on your academic credentials.</p>
                    </div>

                    <form method="POST" action="{{ route('register.post') }}" class="ipess-input-clean">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold small">Full Name (Surname First)</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control" required placeholder="e.g., Orngu Terna David">
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="email" class="form-label fw-semibold small">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
                                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" required placeholder="you@example.com">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label fw-semibold small">Phone Number</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-telephone-fill"></i></span>
                                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}" class="form-control" required placeholder="+234 800 000 0000">
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="password" class="form-label fw-semibold small">Password (min. 8 characters)</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                    <input type="password" id="password" name="password" class="form-control" required placeholder="Create strong password">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label fw-semibold small">Confirm Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-shield-check"></i></span>
                                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required placeholder="Repeat password">
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-ipess btn-lg w-100 py-2 fs-6 shadow-sm">
                            <i class="bi bi-person-plus-fill me-2"></i>Register &amp; Launch Application Wizard
                        </button>
                    </form>

                    <div class="text-center mt-4 pt-3 border-top small">
                        Already have an IPESS portal account?
                        <a href="{{ route('login') }}" class="text-forest fw-bold text-decoration-none ms-1">Sign In Here <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
