<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSafeguardTicketRequest;
use App\Models\AcademicTrack;
use App\Models\Faq;
use App\Models\ImpactMetric;
use App\Models\LeadershipProfile;
use App\Models\PostBulletin;
use App\Models\SafeguardTicket;
use App\Models\Unit;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicSiteController extends Controller
{
    public function home(): View
    {
        $units = Unit::orderBy('id')->get();
        $tracks = AcademicTrack::where('is_active', true)->orderBy('id')->get();
        $metrics = ImpactMetric::active()->get();
        $leaders = LeadershipProfile::active()->get();
        $centreLeader = LeadershipProfile::where('designation', 'like', '%Centre Leader%')->first() ?? $leaders->first();
        $latestPosts = PostBulletin::publishedActive()->orderByDesc('is_featured')->orderByDesc('published_at')->limit(4)->get();
        $faqs = Faq::active()->limit(6)->get();
        $activeAnnouncement = PostBulletin::publishedActive()
            ->where('type', 'announcement')
            ->orderByDesc('published_at')
            ->first();

        return view('public.home', compact(
            'units',
            'tracks',
            'metrics',
            'leaders',
            'centreLeader',
            'latestPosts',
            'faqs',
            'activeAnnouncement'
        ));
    }

    public function about(): View
    {
        $units = Unit::orderBy('id')->get();
        $metrics = ImpactMetric::active()->get();
        $leaders = LeadershipProfile::active()->limit(6)->get();

        return view('public.about', compact('units', 'metrics', 'leaders'));
    }

    public function management(): View
    {
        $leaders = LeadershipProfile::active()->get();

        return view('public.management', compact('leaders'));
    }

    public function unitShow(string $slug): View
    {
        $unit = Unit::where('slug', $slug)->firstOrFail();
        $courses = $unit->courses()->with('academicTrack')->orderBy('academic_track_id')->orderBy('course_code')->get();
        $otherUnits = Unit::where('id', '!=', $unit->id)->orderBy('id')->get();
        $tracks = AcademicTrack::where('is_active', true)->orderBy('id')->get();

        return view('public.unit', compact('unit', 'courses', 'otherUnits', 'tracks'));
    }

    public function programs(Request $request): View
    {
        $category = $request->query('category');
        $search = trim((string) $request->query('q', ''));
        $tracks = AcademicTrack::where('is_active', true)
            ->when($category && in_array($category, ['executive_short', 'academic_degree'], true), fn ($q) => $q->where('category', $category))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('track_code', 'like', "%{$search}%")
                        ->orWhere('title', 'like', "%{$search}%")
                        ->orWhere('target_audience', 'like', "%{$search}%")
                        ->orWhere('entry_requirements', 'like', "%{$search}%");
                });
            })
            ->withCount('courses')
            ->orderBy('id')
            ->get();

        $units = Unit::with(['courses.academicTrack'])->orderBy('id')->get();

        return view('public.programs', compact('tracks', 'units', 'category', 'search'));
    }

    public function media(Request $request): View
    {
        $type = $request->query('type', 'all');
        $query = PostBulletin::publishedActive()->with('author')->orderByDesc('published_at');

        if (in_array($type, ['news', 'event', 'bulletin', 'announcement'], true)) {
            $query->where('type', $type);
        }

        $posts = $query->paginate(9)->withQueryString();

        return view('public.media', compact('posts', 'type'));
    }

    public function mediaShow(string $slug): View
    {
        $post = PostBulletin::publishedActive()->with('author')->where('slug', $slug)->firstOrFail();
        $related = PostBulletin::publishedActive()
            ->where('id', '!=', $post->id)
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        return view('public.media-show', compact('post', 'related'));
    }

    public function faqs(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = $request->query('category', '');

        $faqs = Faq::active()
            ->when($category !== '', fn ($q) => $q->where('category', $category))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('question', 'like', "%{$search}%")
                        ->orWhere('answer', 'like', "%{$search}%");
                });
            })
            ->get();

        return view('public.faqs', compact('faqs', 'search', 'category'));
    }

    public function contact(): View
    {
        return view('public.contact');
    }

    public function contactSubmit(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:32'],
            'subject' => ['required', 'string', 'max:200'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ]);

        AuditLogger::log('public.contact_inquiry', null, null, $validated);

        return back()->with('success', 'Thank you. Your inquiry has been received by the IPESS-JOSTUM Secretariat and a response will be issued during official office hours.');
    }

    public function safeguards(): View
    {
        return view('public.safeguards');
    }

    public function safeguardsSubmit(StoreSafeguardTicketRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $isAnonymous = (bool) ($data['is_anonymous'] ?? false);

        $evidencePath = null;
        if ($request->hasFile('evidence_file')) {
            $evidencePath = $request->file('evidence_file')->store('safeguards', 'public');
        }

        do {
            $token = 'SGM-' . now()->format('Y') . '-' . random_int(10000, 99999);
        } while (SafeguardTicket::where('tracking_token', $token)->exists());

        $ticket = SafeguardTicket::create([
            'tracking_token' => $token,
            'category' => $data['category'],
            'is_anonymous' => $isAnonymous,
            'reporter_name' => $isAnonymous ? null : ($data['reporter_name'] ?? null),
            'reporter_email' => $isAnonymous ? null : ($data['reporter_email'] ?? null),
            'reporter_phone' => $isAnonymous ? null : ($data['reporter_phone'] ?? null),
            'incident_date' => $data['incident_date'] ?? null,
            'location' => $data['location'] ?? null,
            'subject' => $data['subject'],
            'description' => $data['description'],
            'evidence_path' => $evidencePath,
            'priority' => $data['priority'],
            'status' => 'open',
        ]);

        AuditLogger::log('safeguard.ticket_submitted', $ticket, null, [
            'tracking_token' => $token,
            'category' => $ticket->category,
            'is_anonymous' => $isAnonymous,
        ]);

        return redirect()->route('safeguards.track', ['token' => $token])
            ->with('success', "Your report has been logged confidentially. Please save your Tracking Token: {$token}");
    }

    public function safeguardsTrack(Request $request): View
    {
        $token = trim((string) $request->query('token', ''));
        $ticket = null;
        $notFound = false;

        if ($token !== '') {
            $ticket = SafeguardTicket::where('tracking_token', $token)->first();
            $notFound = $ticket === null;
        }

        return view('public.safeguards-track', compact('token', 'ticket', 'notFound'));
    }
}
