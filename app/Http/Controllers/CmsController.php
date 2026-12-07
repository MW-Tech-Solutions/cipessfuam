<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostBulletinRequest;
use App\Models\Faq;
use App\Models\ImpactMetric;
use App\Models\LeadershipProfile;
use App\Models\PostBulletin;
use App\Services\AuditLogger;
use App\Services\HtmlSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CmsController extends Controller
{
    public function dashboard(): View
    {
        $posts = PostBulletin::with('author')->latest()->paginate(10, ['*'], 'posts_page');
        $faqs = Faq::orderBy('display_order')->get();
        $leaders = LeadershipProfile::orderBy('display_order')->get();
        $metrics = ImpactMetric::orderBy('display_order')->get();

        return view('portal.cms.dashboard', compact('posts', 'faqs', 'leaders', 'metrics'));
    }

    public function storePost(StorePostBulletinRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $coverPath = $request->hasFile('cover_image')
            ? $request->file('cover_image')->store('media/covers', 'public')
            : null;

        $pdfPath = $request->hasFile('attachment_pdf')
            ? $request->file('attachment_pdf')->store('media/bulletins', 'public')
            : null;

        $slug = Str::slug($data['title']) . '-' . strtolower(Str::random(4));

        $post = PostBulletin::create([
            'type' => $data['type'],
            'title' => $data['title'],
            'slug' => $slug,
            'summary' => $data['summary'],
            'body' => HtmlSanitizer::clean($data['body']),
            'cover_image_path' => $coverPath,
            'attachment_pdf_path' => $pdfPath,
            'event_date' => $data['event_date'] ?? null,
            'expires_at' => $data['expires_at'] ?? null,
            'is_featured' => (bool) ($data['is_featured'] ?? false),
            'status' => $data['status'],
            'author_id' => auth()->id(),
            'published_at' => $data['status'] === 'published' ? now() : null,
        ]);

        AuditLogger::log('cms.post_created', $post);

        return back()->with('success', "Publication '{$post->title}' saved.");
    }

    public function updatePost(StorePostBulletinRequest $request, PostBulletin $post): RedirectResponse
    {
        $data = $request->validated();

        $updateData = [
            'type' => $data['type'],
            'title' => $data['title'],
            'summary' => $data['summary'],
            'body' => HtmlSanitizer::clean($data['body']),
            'event_date' => $data['event_date'] ?? null,
            'expires_at' => $data['expires_at'] ?? null,
            'is_featured' => (bool) ($data['is_featured'] ?? false),
            'status' => $data['status'],
            'published_at' => $data['status'] === 'published' ? ($post->published_at ?? now()) : $post->published_at,
        ];

        if ($request->hasFile('cover_image')) {
            $updateData['cover_image_path'] = $request->file('cover_image')->store('media/covers', 'public');
        }
        if ($request->hasFile('attachment_pdf')) {
            $updateData['attachment_pdf_path'] = $request->file('attachment_pdf')->store('media/bulletins', 'public');
        }

        $post->update($updateData);
        AuditLogger::log('cms.post_updated', $post);

        return back()->with('success', "Publication '{$post->title}' updated.");
    }

    public function destroyPost(PostBulletin $post): RedirectResponse
    {
        $title = $post->title;
        AuditLogger::log('cms.post_deleted', $post, ['title' => $title]);
        $post->delete();

        return back()->with('success', "Publication '{$title}' removed.");
    }

    public function storeFaq(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', Rule::in(Faq::CATEGORIES)],
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string'],
            'display_order' => ['nullable', 'integer', 'min:1'],
        ]);

        $faq = Faq::create([
            'category' => $validated['category'],
            'question' => $validated['question'],
            'answer' => $validated['answer'],
            'display_order' => $validated['display_order'] ?? (Faq::max('display_order') + 1),
            'is_active' => true,
        ]);

        AuditLogger::log('cms.faq_created', $faq);

        return back()->with('success', 'FAQ item added.');
    }

    public function destroyFaq(Faq $faq): RedirectResponse
    {
        AuditLogger::log('cms.faq_deleted', $faq);
        $faq->delete();

        return back()->with('success', 'FAQ item deleted.');
    }

    public function storeLeader(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:180'],
            'titles_credentials' => ['required', 'string', 'max:150'],
            'designation' => ['required', 'string', 'max:180'],
            'category' => ['required', Rule::in(array_keys(LeadershipProfile::CATEGORIES))],
            'unit_name' => ['nullable', 'string', 'max:150'],
            'bio' => ['required', 'string'],
            'display_order' => ['nullable', 'integer', 'min:1'],
            'photo' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:5120'],
        ]);

        $photoPath = $request->hasFile('photo')
            ? $request->file('photo')->store('leadership', 'public')
            : null;

        $leader = LeadershipProfile::create([
            'full_name' => $validated['full_name'],
            'titles_credentials' => $validated['titles_credentials'],
            'designation' => $validated['designation'],
            'category' => $validated['category'],
            'unit_name' => $validated['unit_name'] ?? null,
            'bio' => $validated['bio'],
            'photo_path' => $photoPath,
            'display_order' => $validated['display_order'] ?? (LeadershipProfile::max('display_order') + 1),
            'is_active' => true,
        ]);

        AuditLogger::log('cms.leader_created', $leader);

        return back()->with('success', "Leadership profile '{$leader->full_name}' added.");
    }

    public function updateLeader(Request $request, LeadershipProfile $leader): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:180'],
            'titles_credentials' => ['required', 'string', 'max:150'],
            'designation' => ['required', 'string', 'max:180'],
            'category' => ['required', Rule::in(array_keys(LeadershipProfile::CATEGORIES))],
            'unit_name' => ['nullable', 'string', 'max:150'],
            'bio' => ['required', 'string'],
            'display_order' => ['required', 'integer', 'min:1'],
            'is_active' => ['nullable', 'boolean'],
            'photo' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:5120'],
        ]);

        $payload = [
            'full_name' => $validated['full_name'],
            'titles_credentials' => $validated['titles_credentials'],
            'designation' => $validated['designation'],
            'category' => $validated['category'],
            'unit_name' => $validated['unit_name'] ?? null,
            'bio' => $validated['bio'],
            'display_order' => $validated['display_order'],
            'is_active' => $request->boolean('is_active', true),
        ];

        if ($request->hasFile('photo')) {
            $payload['photo_path'] = $request->file('photo')->store('leadership', 'public');
        }

        $leader->update($payload);
        AuditLogger::log('cms.leader_updated', $leader);

        return back()->with('success', "Leadership profile '{$leader->full_name}' updated.");
    }

    public function updateMetrics(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'metrics' => ['required', 'array'],
            'metrics.*.id' => ['required', 'exists:impact_metrics,id'],
            'metrics.*.label' => ['required', 'string', 'max:120'],
            'metrics.*.metric_value' => ['required', 'integer', 'min:0'],
            'metrics.*.suffix' => ['nullable', 'string', 'max:16'],
        ]);

        foreach ($validated['metrics'] as $item) {
            ImpactMetric::where('id', $item['id'])->update([
                'label' => $item['label'],
                'metric_value' => $item['metric_value'],
                'suffix' => $item['suffix'] ?? null,
            ]);
        }

        AuditLogger::log('cms.impact_metrics_updated');

        return back()->with('success', 'M&E Impact Counters updated successfully.');
    }
}
