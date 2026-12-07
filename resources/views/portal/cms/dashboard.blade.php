@extends('layouts.portal')

@section('title', 'Media & CMS Editor')
@section('page_title', 'Media & Institutional CMS Editor')
@section('page_subtitle', 'Publish News, Events, Bulletins with PDF attachments, manage FAQs, Leadership Profiles, and M&E Counters')

@section('content')
<ul class="nav nav-tabs mb-4" role="tablist">
    <li class="nav-item"><button class="nav-link active fw-semibold" data-bs-toggle="tab" data-bs-target="#cmsPosts" type="button"><i class="bi bi-newspaper me-1"></i>News &amp; Bulletins</button></li>
    <li class="nav-item"><button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#cmsLeaders" type="button"><i class="bi bi-people me-1"></i>Management Profiles</button></li>
    <li class="nav-item"><button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#cmsFaqs" type="button"><i class="bi bi-question-circle me-1"></i>FAQs</button></li>
    <li class="nav-item"><button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#cmsMetrics" type="button"><i class="bi bi-bar-chart-line me-1"></i>M&amp;E Counters</button></li>
</ul>

<div class="tab-content">
    <!-- Tab 1: News, Events & Bulletins -->
    <div class="tab-pane fade show active" id="cmsPosts">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="ipess-card p-4">
                    <h6 class="fw-bold text-forest mb-3">Create News / Event / Bulletin</h6>
                    <form method="POST" action="{{ route('cms.posts.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-2 mb-2">
                            <div class="col-6">
                                <label class="form-label small fw-semibold">Type</label>
                                <select name="type" class="form-select form-select-sm" required>
                                    @foreach(\App\Models\PostBulletin::TYPES as $k => $v)
                                        <option value="{{ $k }}">{{ $v }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-semibold">Status</label>
                                <select name="status" class="form-select form-select-sm" required>
                                    <option value="published">Published</option>
                                    <option value="draft">Draft</option>
                                    <option value="pending_approval">Pending Approval</option>
                                    <option value="archived">Archived</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Title</label>
                            <input type="text" name="title" class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Summary</label>
                            <textarea name="summary" rows="2" class="form-control form-control-sm" required></textarea>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Body Content (HTML Sanitized)</label>
                            <textarea name="body" rows="4" class="form-control form-control-sm" required></textarea>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-6">
                                <label class="form-label small fw-semibold">Event Date (Optional)</label>
                                <input type="date" name="event_date" class="form-control form-control-sm">
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-semibold">Auto-Expiry Date</label>
                                <input type="date" name="expires_at" class="form-control form-control-sm">
                            </div>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Cover Image (JPG/PNG, max 5MB)</label>
                            <input type="file" name="cover_image" class="form-control form-control-sm" accept=".jpg,.jpeg,.png">
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Bulletin Attachment (PDF, max 5MB)</label>
                            <input type="file" name="attachment_pdf" class="form-control form-control-sm" accept=".pdf">
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="featCheck">
                            <label class="form-check-label small" for="featCheck">Feature on Home Page</label>
                        </div>
                        <button type="submit" class="btn btn-ipess btn-sm w-100"><i class="bi bi-cloud-arrow-up me-1"></i>Save Publication</button>
                    </form>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="ipess-card p-4">
                    <h6 class="fw-bold text-forest mb-3">Existing Publications</h6>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle small mb-0">
                            <thead class="table-light">
                                <tr><th>Title</th><th>Type</th><th>Status</th><th>Expires</th><th>Action</th></tr>
                            </thead>
                            <tbody>
                                @foreach($posts as $post)
                                    <tr>
                                        <td class="fw-semibold">{{ $post->title }}</td>
                                        <td><span class="badge ipess-badge-soft">{{ $post->type_label }}</span></td>
                                        <td><span class="badge {{ $post->status === 'published' ? 'bg-success' : 'bg-secondary' }} text-uppercase">{{ $post->status }}</span></td>
                                        <td>{{ $post->expires_at?->format('M d, Y') ?? 'Never' }}</td>
                                        <td>
                                            <form method="POST" action="{{ route('cms.posts.destroy', $post) }}" onsubmit="return confirm('Delete this publication?');">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-outline-danger btn-sm py-0"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">{{ $posts->links() }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tab 2: Management Profiles -->
    <div class="tab-pane fade" id="cmsLeaders">
        <div class="ipess-card p-4 mb-4">
            <h6 class="fw-bold text-forest mb-3">Update Existing Leadership Profiles (Photo &amp; Bio)</h6>
            @foreach($leaders as $leader)
                <form method="POST" action="{{ route('cms.leaders.update', $leader) }}" enctype="multipart/form-data" class="p-3 border rounded mb-3 small">
                    @csrf @method('PUT')
                    <div class="row g-2 align-items-center">
                        <div class="col-md-3"><input type="text" name="full_name" value="{{ $leader->full_name }}" class="form-control form-control-sm" required></div>
                        <div class="col-md-2"><input type="text" name="titles_credentials" value="{{ $leader->titles_credentials }}" class="form-control form-control-sm" required></div>
                        <div class="col-md-3"><input type="text" name="designation" value="{{ $leader->designation }}" class="form-control form-control-sm" required></div>
                        <div class="col-md-2">
                            <select name="category" class="form-select form-select-sm">
                                @foreach(\App\Models\LeadershipProfile::CATEGORIES as $ck => $cl)
                                    <option value="{{ $ck }}" @selected($leader->category === $ck)>{{ $cl }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-1"><input type="number" name="display_order" value="{{ $leader->display_order }}" class="form-control form-control-sm" required></div>
                        <div class="col-md-1 d-grid"><button type="submit" class="btn btn-ipess btn-sm">Save</button></div>
                        <div class="col-md-8"><input type="text" name="bio" value="{{ $leader->bio }}" class="form-control form-control-sm" required></div>
                        <div class="col-md-4"><input type="file" name="photo" class="form-control form-control-sm" accept=".jpg,.jpeg,.png"></div>
                    </div>
                </form>
            @endforeach
        </div>
    </div>

    <!-- Tab 3: FAQs -->
    <div class="tab-pane fade" id="cmsFaqs">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="ipess-card p-4">
                    <h6 class="fw-bold text-forest mb-3">Add FAQ Item</h6>
                    <form method="POST" action="{{ route('cms.faqs.store') }}">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Category</label>
                            <select name="category" class="form-select form-select-sm" required>
                                @foreach(\App\Models\Faq::CATEGORIES as $cat)
                                    <option value="{{ $cat }}">{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Question</label>
                            <input type="text" name="question" class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Answer</label>
                            <textarea name="answer" rows="4" class="form-control form-control-sm" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-ipess btn-sm w-100">Add FAQ</button>
                    </form>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="ipess-card p-4">
                    <h6 class="fw-bold text-forest mb-3">Published FAQs</h6>
                    <div class="list-group list-group-flush small">
                        @foreach($faqs as $faq)
                            <div class="list-group-item px-0 d-flex justify-content-between align-items-start gap-2">
                                <div>
                                    <span class="badge ipess-badge-soft mb-1">{{ $faq->category }}</span>
                                    <div class="fw-semibold">{{ $faq->question }}</div>
                                    <div class="text-muted">{{ $faq->answer }}</div>
                                </div>
                                <form method="POST" action="{{ route('cms.faqs.destroy', $faq) }}">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-outline-danger btn-sm py-0"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tab 4: M&E Impact Counters -->
    <div class="tab-pane fade" id="cmsMetrics">
        <div class="ipess-card p-4">
            <h6 class="fw-bold text-forest mb-3">Update Verified M&amp;E Impact Counters</h6>
            <form method="POST" action="{{ route('cms.metrics.update') }}">
                @csrf
                @foreach($metrics as $idx => $metric)
                    <div class="row g-2 align-items-center mb-2">
                        <input type="hidden" name="metrics[{{ $idx }}][id]" value="{{ $metric->id }}">
                        <div class="col-md-5"><input type="text" name="metrics[{{ $idx }}][label]" value="{{ $metric->label }}" class="form-control form-control-sm" required></div>
                        <div class="col-md-4"><input type="number" name="metrics[{{ $idx }}][metric_value]" value="{{ $metric->metric_value }}" class="form-control form-control-sm" required></div>
                        <div class="col-md-3"><input type="text" name="metrics[{{ $idx }}][suffix]" value="{{ $metric->suffix }}" class="form-control form-control-sm" placeholder="Suffix e.g. +"></div>
                    </div>
                @endforeach
                <button type="submit" class="btn btn-ipess btn-sm mt-3"><i class="bi bi-save me-1"></i>Save Impact Counters</button>
            </form>
        </div>
    </div>
</div>
@endsection
