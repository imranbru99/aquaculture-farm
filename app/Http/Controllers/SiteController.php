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

        return back()->with('success', 'Thanks! Tidebasin will follow up within one business day.');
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
            'trout-ras' => [
                'title' => 'Trout RAS Cycle',
                'summary' => 'Recirculating trout grow-outs with scheduled harvest windows.',
                'body' => 'Tidebasin logs DO, temperature, and feed so trout harvests land when kitchens need them.',
                'image' => 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1600&q=80',
            ],
            'tilapia-growout' => [
                'title' => 'Tilapia Grow-Out',
                'summary' => 'Tilapia lots sized for restaurant fillets and market pounds.',
                'body' => 'Grow-outs include grade notes so buyers know plate-ready sizes before ice packs leave.',
                'image' => 'https://images.unsplash.com/photo-1535591273668-578e31182c4f?auto=format&fit=crop&w=1600&q=80',
            ],
            'restaurant-harvest' => [
                'title' => 'Restaurant Harvest',
                'summary' => 'Standing kitchen harvests with iced delivery.',
                'body' => 'Restaurant jobs reserve pounds in ERP so markets cannot oversell the same tank.',
                'image' => 'https://images.unsplash.com/photo-1498654200943-1088dd4438ae?auto=format&fit=crop&w=1600&q=80',
            ],
            'market-lot' => [
                'title' => 'Market Lot',
                'summary' => 'Retail pounds for Portland-area markets.',
                'body' => 'Market lots are held separately until the stand closes.',
                'image' => 'https://images.unsplash.com/photo-1519708227418-c8fd9a32b7a2?auto=format&fit=crop&w=1600&q=80',
            ],
            'water-qc' => [
                'title' => 'Water Quality Service',
                'summary' => 'DO, ammonia, and solids checks for partner RAS rooms.',
                'body' => 'Service days document readings and corrective actions on the job record.',
                'image' => 'https://images.unsplash.com/photo-1559339352-11d035aa65de?auto=format&fit=crop&w=1600&q=80',
            ],
            'system-tour' => [
                'title' => 'System Tour',
                'summary' => 'Small-group tours of tanks, filters, and packing flow.',
                'body' => 'Tours are scheduled around feeding so guests see real operations without stressing stock.',
                'image' => 'https://images.unsplash.com/photo-1464226184884-fa280b87c399?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
