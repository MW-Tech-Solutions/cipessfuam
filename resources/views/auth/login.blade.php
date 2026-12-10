@extends('layouts.public')

@section('title', 'Portal Login | IPESS - JOSTUM')

@section('content')
<section class="py-4 py-lg-5">
    <div class="container">
        <div class="row g-4 align-items-stretch ipess-auth-shell">
            <!-- Left Institutional Showcase Panel -->
            <div class="col-lg-6 d-none d-lg-flex">
                <div class="ipess-auth-visual w-100 p-5 d-flex flex-column justify-content-between">
                    <div class="ipess-auth-visual-bg" style="background-image: url('{{ asset('images/cipess/hero_1.jpg') }}');"></div>
                    <div class="ipess-auth-visual-overlay"></div>

                    <div class="ipess-auth-visual-content">
                        <div class="mb-4">
                            <x-logo-ipess height="50" :light="true" />
                        </div>
                        <span class="badge rounded-pill bg-warning text-dark fw-bold px-3 py-2 mb-3">
                            <i class="bi bi-shield-lock-fill me-1"></i> Unified Institutional Portal
                        </span>
                        <h2 class="display-6 fw-extrabold text-white mb-3">
                            One Secure Gateway for Applicants, Students &amp; Directorate
                        </h2>
                        <p class="text-light opacity-90 mb-4">
                            Access Track A–E digital admissions, Remita tuition verification, course registration, World Bank SPESSE M&amp;E analytics, and confidential Safeguards case workflows.
                        </p>

                        <div class="row g-3">
                            <div class="col-6">
                                <div class="ipess-hero-stat-pill">
                                    <div class="fw-bold text-warning small mb-1"><i class="bi bi-file-earmark-check me-1"></i>Digital Admissions</div>
                                    <div class="small text-light opacity-75">5-step wizard &amp; instant printable admission letters.</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="ipess-hero-stat-pill">
                                    <div class="fw-bold text-warning small mb-1"><i class="bi bi-patch-check me-1"></i>Role-Based Access</div>
                                    <div class="small text-light opacity-75">Dedicated desks for Registry, Bursary, Units &amp; CMS.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="ipess-auth-visual-content pt-4 mt-4 border-top border-light border-opacity-10 d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <x-logo-spesse height="32" :light="true" />
                        <x-logo-worldbank height="32" :light="true" />
                    </div>
                </div>
            </div>

            <!-- Right Sign-In Form & Demo Role Switcher -->
            <div class="col-lg-6 d-flex flex-column justify-content-center">
                <div class="ipess-auth-card p-4 p-md-5">
                    <div class="d-lg-none text-center mb-4">
                        <x-logo-ipess height="46" />
                    </div>

                    <div class="mb-4">
                        <span class="badge ipess-badge-soft mb-2">Portal Authentication</span>
                        <h3 class="fw-extrabold mb-1">Welcome Back</h3>
                        <p class="text-muted small mb-0">Sign in with your institutional or registered applicant credentials.</p>
                    </div>

                    <form method="POST" action="{{ route('login.post') }}" class="ipess-input-clean">
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold small">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus placeholder="name@cipessfuam.edu.ng">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold small">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                <input type="password" id="password" name="password" class="form-control" required placeholder="Enter your password">
                                <button class="btn btn-outline-secondary" type="button" id="toggleLoginPassword" aria-label="Toggle password visibility">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                <label class="form-check-label small" for="remember">Keep me signed in</label>
                            </div>
                            <a href="{{ route('register') }}" class="small text-forest fw-bold text-decoration-none">New Applicant? Register</a>
                        </div>

                        <button type="submit" class="btn btn-ipess btn-lg w-100 py-2 fs-6 shadow-sm">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Sign In to IPESS Portal
                        </button>
                    </form>

                    @if(!app()->isProduction() || filter_var(env('SHOW_DEMO_CREDENTIALS', false), FILTER_VALIDATE_BOOLEAN))
                    <!-- Collapsible Demo Role Switcher / Quick Credentials (Hidden automatically in Production) -->
                    <div class="mt-4 pt-4 border-top">
                        <button class="btn btn-light border w-100 d-flex justify-content-between align-items-center py-2 px-3 small fw-bold text-forest" type="button" data-bs-toggle="collapse" data-bs-target="#demoCredentialsCard" aria-expanded="false">
                            <span><i class="bi bi-key-fill text-gold me-2"></i>Demo Role Switcher / Quick Test Credentials</span>
                            <i class="bi bi-chevron-down"></i>
                        </button>
                        <div class="collapse mt-3" id="demoCredentialsCard">
                            <p class="small text-muted mb-2">Click any role to autofill credentials (Password: <code>Password@123</code>):</p>
                            @php
                                $demoAccounts = [
                                    ['role' => 'Super Admin', 'email' => 'admin@cipessfuam.edu.ng', 'icon' => 'bi-gear-wide-connected'],
                                    ['role' => 'Director / Management', 'email' => 'director@cipessfuam.edu.ng', 'icon' => 'bi-graph-up-arrow'],
                                    ['role' => 'Admissions Desk', 'email' => 'admissions@cipessfuam.edu.ng', 'icon' => 'bi-clipboard2-check'],
                                    ['role' => 'Unit Coordinator', 'email' => 'procurement.coord@cipessfuam.edu.ng', 'icon' => 'bi-diagram-3'],
                                    ['role' => 'Bursary & Finance', 'email' => 'bursary@cipessfuam.edu.ng', 'icon' => 'bi-cash-coin'],
                                    ['role' => 'Safeguards Desk', 'email' => 'safeguards@cipessfuam.edu.ng', 'icon' => 'bi-shield-check'],
                                    ['role' => 'Media & CMS', 'email' => 'media@cipessfuam.edu.ng', 'icon' => 'bi-newspaper'],
                                    ['role' => 'Applicant', 'email' => 'applicant@cipessfuam.edu.ng', 'icon' => 'bi-file-earmark-text'],
                                    ['role' => 'Enrolled Student', 'email' => 'student@cipessfuam.edu.ng', 'icon' => 'bi-mortarboard'],
                                ];
                            @endphp
                            <div class="row g-2">
                                @foreach($demoAccounts as $acc)
                                    <div class="col-sm-6">
                                        <button type="button" class="btn btn-outline-secondary btn-sm w-100 text-start py-2 px-2 demo-fill-btn" data-email="{{ $acc['email'] }}">
                                            <div class="fw-bold text-dark small"><i class="bi {{ $acc['icon'] }} text-forest me-1"></i>{{ $acc['role'] }}</div>
                                            <div class="text-muted text-truncate" style="font-size: 0.72rem;">{{ $acc['email'] }}</div>
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.demo-fill-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('email').value = this.dataset.email;
            document.getElementById('password').value = 'Password@123';
            document.getElementById('email').focus();
        });
    });

    const toggleBtn = document.getElementById('toggleLoginPassword');
    const pwdInput = document.getElementById('password');
    toggleBtn.addEventListener('click', function () {
        const isPwd = pwdInput.type === 'password';
        pwdInput.type = isPwd ? 'text' : 'password';
        this.innerHTML = isPwd ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
    });
</script>
@endpush
