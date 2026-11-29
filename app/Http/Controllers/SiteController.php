<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Ridgeline will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'trauma-activation' => [
                'title' => 'Trauma Activation',
                'summary' => 'Bay assignment with ETA boards.',
                'body' => 'Ridgeline logs activation level and bay clocks on the case.',
                'image' => 'https://images.unsplash.com/photo-1584515933487-779824d29309?auto=format&fit=crop&w=1600&q=80',
            ],
            'emergency-laparotomy-pathway' => [
                'title' => 'Emergency Laparotomy Pathway',
                'summary' => 'OR hold windows for abdominal trauma.',
                'body' => 'Lap jobs publish OR ETAs beside the invoice.',
                'image' => 'https://images.unsplash.com/photo-1580281657527-47f249e8f5eb?auto=format&fit=crop&w=1600&q=80',
            ],
            'orthopedic-trauma-fixation' => [
                'title' => 'Orthopedic Trauma Fixation',
                'summary' => 'Fracture fixation with implant kits.',
                'body' => 'Ortho cases barcode implants and post-op notes.',
                'image' => 'https://images.unsplash.com/photo-1530026405186-ed1f139313f8?auto=format&fit=crop&w=1600&q=80',
            ],
            'neurotrauma-observation' => [
                'title' => 'Neurotrauma Observation',
                'summary' => 'Neuro checks with observation boards.',
                'body' => 'Neuro pathways store exam clocks next to the claim file.',
                'image' => 'https://images.unsplash.com/photo-1629909613654-28e377c37b09?auto=format&fit=crop&w=1600&q=80',
            ],
            'icu-step-down-board' => [
                'title' => 'ICU Step-Down Board',
                'summary' => 'Step-down readiness with bed ETAs.',
                'body' => 'ICU boards publish ward targets on the case.',
                'image' => 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?auto=format&fit=crop&w=1600&q=80',
            ],
            'rehab-handoff-clinic' => [
                'title' => 'Rehab Handoff Clinic',
                'summary' => 'Structured rehab transfers after acute care.',
                'body' => 'Rehab slots store destination ETAs next to the visit.',
                'image' => 'https://images.unsplash.com/photo-1558611848-73f85dddef32?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
