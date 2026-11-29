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

        return back()->with('success', 'Thanks! Glucentra will follow up within one business day.');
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
            'diabetes-consult' => [
                'title' => 'Diabetes Consult',
                'summary' => 'Endocrinology consult with A1C boards.',
                'body' => 'Glucentra logs therapy goals on the consult job.',
                'image' => 'https://images.unsplash.com/photo-1488459716781-31f655e75f91?auto=format&fit=crop&w=1600&q=80',
            ],
            'cgm-onboarding' => [
                'title' => 'CGM Onboarding',
                'summary' => 'Sensor starts with alert training.',
                'body' => 'CGM jobs attach sensor lot and start dates.',
                'image' => 'https://images.unsplash.com/photo-1488477181946-6428a0291777?auto=format&fit=crop&w=1600&q=80',
            ],
            'insulin-pump-program' => [
                'title' => 'Insulin Pump Program',
                'summary' => 'Pump starts with basal profiles.',
                'body' => 'Pump visits publish set-change windows beside invoices.',
                'image' => 'https://images.unsplash.com/photo-1489710437720-ebb67ec84dd2?auto=format&fit=crop&w=1600&q=80',
            ],
            'type1-type2-pathway' => [
                'title' => 'Type 1 / Type 2 Pathway',
                'summary' => 'Disease-specific care plans.',
                'body' => 'Pathway cases store titration notes on the file.',
                'image' => 'https://images.unsplash.com/photo-1491013516836-7db643ee125a?auto=format&fit=crop&w=1600&q=80',
            ],
            'diabetes-education-dsme' => [
                'title' => 'Diabetes Education (DSME)',
                'summary' => 'Accredited education visits.',
                'body' => 'DSME slots document curriculum modules.',
                'image' => 'https://images.unsplash.com/photo-1492725764893-90b379c2b6e0?auto=format&fit=crop&w=1600&q=80',
            ],
            'cgm-review-clinic' => [
                'title' => 'CGM Review Clinic',
                'summary' => 'Download reviews with pattern notes.',
                'body' => 'Reviews publish next-adjustment dates.',
                'image' => 'https://images.unsplash.com/photo-1498654077810-1f9cf1c4a7d7?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
