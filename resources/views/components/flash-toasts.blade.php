@if(session('success') || session('error') || $errors->any())
    <div class="ipess-toast-stack no-print" aria-live="polite" aria-atomic="true">
        @if(session('success'))
            <div class="ipess-toast ipess-toast-success show" role="status" data-autohide="4500">
                <div class="ipess-toast-body">
                    <span class="ipess-toast-icon"><i class="bi bi-check-circle-fill"></i></span>
                    <div class="ipess-toast-text">
                        <div class="ipess-toast-title">Success</div>
                        <div class="ipess-toast-msg">{{ session('success') }}</div>
                    </div>
                    <button type="button" class="btn-close btn-close-sm ipess-toast-close" aria-label="Close"></button>
                </div>
                <div class="ipess-toast-progress"><span style="animation-duration: 4500ms;"></span></div>
            </div>
        @endif

        @if(session('error'))
            <div class="ipess-toast ipess-toast-danger show" role="alert" data-autohide="5500">
                <div class="ipess-toast-body">
                    <span class="ipess-toast-icon"><i class="bi bi-exclamation-triangle-fill"></i></span>
                    <div class="ipess-toast-text">
                        <div class="ipess-toast-title">Action Required</div>
                        <div class="ipess-toast-msg">{{ session('error') }}</div>
                    </div>
                    <button type="button" class="btn-close btn-close-sm ipess-toast-close" aria-label="Close"></button>
                </div>
                <div class="ipess-toast-progress"><span style="animation-duration: 5500ms;"></span></div>
            </div>
        @endif

        @if($errors->any())
            <div class="ipess-toast ipess-toast-danger show" role="alert" data-autohide="6500">
                <div class="ipess-toast-body">
                    <span class="ipess-toast-icon"><i class="bi bi-exclamation-octagon-fill"></i></span>
                    <div class="ipess-toast-text">
                        <div class="ipess-toast-title">Please Review Errors</div>
                        <ul class="mb-0 ps-3 mt-1 ipess-toast-msg">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <button type="button" class="btn-close btn-close-sm ipess-toast-close" aria-label="Close"></button>
                </div>
                <div class="ipess-toast-progress"><span style="animation-duration: 6500ms;"></span></div>
            </div>
        @endif
    </div>

    <script>
        (function () {
            document.querySelectorAll('.ipess-toast').forEach(function (toast) {
                var duration = parseInt(toast.getAttribute('data-autohide') || '4500', 10);
                var progressBar = toast.querySelector('.ipess-toast-progress span');
                var timerId = null;

                function dismiss() {
                    if (toast.classList.contains('is-hiding')) return;
                    toast.classList.add('is-hiding');
                    setTimeout(function () {
                        toast.remove();
                    }, 300);
                }

                function startTimer() {
                    timerId = setTimeout(dismiss, duration);
                    if (progressBar) progressBar.style.animationPlayState = 'running';
                }

                function pauseTimer() {
                    if (timerId) clearTimeout(timerId);
                    if (progressBar) progressBar.style.animationPlayState = 'paused';
                }

                var closeBtn = toast.querySelector('.ipess-toast-close');
                if (closeBtn) {
                    closeBtn.addEventListener('click', dismiss);
                }

                toast.addEventListener('mouseenter', pauseTimer);
                toast.addEventListener('mouseleave', function () {
                    duration = 2000;
                    startTimer();
                });

                startTimer();
            });
        })();
    </script>
@endif
