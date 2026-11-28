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

        return back()->with('success', 'Thanks! Spokehaven will follow up about your bike shortly.');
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
            'bike-sale-build' => [
                'title' => 'Bike Sale / Build',
                'summary' => 'New bikes with setup and first-ride checks.',
                'body' => 'Spokehaven builds leave the stand dialed for Portland streets — brakes, gears, and lights checked.',
                'image' => 'https://images.unsplash.com/photo-1485965120184-e220f721d03e?auto=format&fit=crop&w=1600&q=80',
            ],
            'bike-fit' => [
                'title' => 'Bike Fit',
                'summary' => 'Position fitting with saved notes for future service.',
                'body' => 'Fits capture reach and saddle data so later tweaks start from your baseline.',
                'image' => 'https://images.unsplash.com/photo-1511994298241-608e28f14f3d?auto=format&fit=crop&w=1600&q=80',
            ],
            'tune-up' => [
                'title' => 'Tune-Up',
                'summary' => 'Seasonal tunes for commute and weekend bikes.',
                'body' => 'Tune tickets list wear items before you approve parts — no surprise carts.',
                'image' => 'https://images.unsplash.com/photo-1571068316344-75bc76f77890?auto=format&fit=crop&w=1600&q=80',
            ],
            'repair-ticket' => [
                'title' => 'Repair Ticket',
                'summary' => 'Flats, drivetrains, brakes, and diagnostics.',
                'body' => 'Intake photos and notes keep the queue honest about ETA.',
                'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80',
            ],
            'e-bike-service' => [
                'title' => 'E-Bike Service',
                'summary' => 'System checks and wear service for e-bikes.',
                'body' => 'E-bike tickets separate mechanical work from firmware/system checks.',
                'image' => 'https://images.unsplash.com/photo-1532298229145-1ecae65ee2d7?auto=format&fit=crop&w=1600&q=80',
            ],
            'custom-build' => [
                'title' => 'Custom Build',
                'summary' => 'Frameset and parts builds with parts tracking.',
                'body' => 'Custom builds track ordered parts and labor so the invoice matches the stand.',
                'image' => 'https://images.unsplash.com/photo-1507035895480-2b3156c31fc8?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
