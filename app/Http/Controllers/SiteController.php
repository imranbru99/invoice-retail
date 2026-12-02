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

        return back()->with('success', 'Thanks! Slatepeak will follow up within one business day.');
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
            'record' => [
                'title' => 'Invoice Retail',
                'category' => 'Retail',
                'blurb' => 'Invoice number, Bill to, Issued, Tax, Shelf price, Approved',
                'body' => 'Summitworks records Invoice Retail for Invoice Retail in Dublin.',
                'image' => '',
            ],
            'party' => [
                'title' => 'Accounts · Invoice Retail',
                'category' => 'Retail',
                'blurb' => 'Shopper, Loyalty code, Visits, Last visit, Open balance, Window end',
                'body' => 'Summitworks records Accounts · Invoice Retail for Invoice Retail in Dublin.',
                'image' => '',
            ],
            'cash' => [
                'title' => 'Money · Summitworks',
                'category' => 'Retail',
                'blurb' => 'Money record, Issued, Net, Tax, Approved, Money note',
                'body' => 'Summitworks records Money · Summitworks for Invoice Retail in Dublin.',
                'image' => '',
            ],
            'crew' => [
                'title' => 'Crew · Dublin',
                'category' => 'Retail',
                'blurb' => 'Person, Shift, Hired, Hours this week, Station, Overtime ok',
                'body' => 'Summitworks records Crew · Dublin for Invoice Retail in Dublin.',
                'image' => '',
            ],
            'supply' => [
                'title' => 'Suppliers · Invoice Retail',
                'category' => 'Retail',
                'blurb' => 'Supplier, Supplier SKU, Next delivery, Preferred, Quality ok, Currency',
                'body' => 'Summitworks records Suppliers · Invoice Retail for Invoice Retail in Dublin.',
                'image' => '',
            ],
            'diary' => [
                'title' => 'Diary · Summitworks',
                'category' => 'Retail',
                'blurb' => 'Entry, Time, Severity, Witness, Visible to the team, Next step',
                'body' => 'Summitworks records Diary · Summitworks for Invoice Retail in Dublin.',
                'image' => '',
            ],
        ];
    }
}
