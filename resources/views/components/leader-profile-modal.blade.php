<!-- Shared Management Committee Full Profile & Large Portrait Modal -->
<div class="modal fade" id="leaderProfileModal" tabindex="-1" aria-labelledby="leaderModalName" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg overflow-hidden">
            <div class="modal-header bg-light border-bottom">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge ipess-badge-gold" id="leaderModalCategory">Leadership</span>
                    <span class="small text-muted fw-semibold" id="leaderModalUnit"></span>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="row g-0">
                    <div class="col-md-5 d-flex align-items-center justify-content-center p-3" style="background-color: #062D1C;">
                        <img id="leaderModalPhoto" src="" alt="" class="img-fluid rounded-3 shadow" style="width: 100%; aspect-ratio: 1 / 1; object-fit: contain; background: #FFFFFF;">
                        <div id="leaderModalInitials" class="d-none text-white fw-extrabold display-3"></div>
                    </div>
                    <div class="col-md-7 p-4 p-md-4 d-flex flex-column justify-content-between">
                        <div>
                            <h4 class="fw-extrabold text-dark mb-1" id="leaderModalName"></h4>
                            <div class="small fw-semibold text-gold mb-2" id="leaderModalCredentials"></div>
                            <div class="small fw-bold text-forest pb-3 mb-3 border-bottom" id="leaderModalDesignation"></div>
                            <p class="text-secondary mb-0" id="leaderModalBio" style="white-space: pre-line; line-height: 1.7;"></p>
                        </div>
                        <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center small text-muted">
                            <span><i class="bi bi-bank text-forest me-1"></i>IPESS – JOSTUM</span>
                            <button type="button" class="btn btn-outline-ipess btn-sm" data-bs-dismiss="modal">Close Profile</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    (function () {
        var modalEl = document.getElementById('leaderProfileModal');
        if (!modalEl) return;

        modalEl.addEventListener('show.bs.modal', function (event) {
            var trigger = event.relatedTarget;
            if (!trigger) return;

            var name = trigger.getAttribute('data-name') || '';
            var credentials = trigger.getAttribute('data-credentials') || '';
            var designation = trigger.getAttribute('data-designation') || '';
            var category = trigger.getAttribute('data-category') || '';
            var unit = trigger.getAttribute('data-unit') || '';
            var bio = trigger.getAttribute('data-bio') || '';
            var photo = trigger.getAttribute('data-photo') || '';
            var initials = trigger.getAttribute('data-initials') || '';

            document.getElementById('leaderModalName').textContent = name;
            document.getElementById('leaderModalCredentials').textContent = credentials;
            document.getElementById('leaderModalDesignation').textContent = designation;
            document.getElementById('leaderModalCategory').textContent = category;
            document.getElementById('leaderModalUnit').textContent = unit;
            document.getElementById('leaderModalBio').textContent = bio;

            var imgEl = document.getElementById('leaderModalPhoto');
            var initEl = document.getElementById('leaderModalInitials');
            if (photo) {
                imgEl.src = photo;
                imgEl.alt = name;
                imgEl.classList.remove('d-none');
                initEl.classList.add('d-none');
            } else {
                imgEl.classList.add('d-none');
                initEl.textContent = initials;
                initEl.classList.remove('d-none');
            }
        });
    })();
</script>
@endpush
