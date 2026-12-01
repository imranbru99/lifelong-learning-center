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

        return back()->with('success', 'Thanks! Lifespan will follow up within one business day.');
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
            'lifelong-learning-intake' => [
                'title' => 'Lifelong Learning Intake',
                'summary' => 'Lifelong Learning Intake intake with ERP tracking.',
                'body' => 'Lifespan lifelong learning intake desks log prerequisites, adviser notes, and billing codes on one learner record.',
                'image' => 'https://images.unsplash.com/photo-1503676151724-2577492512d9?auto=format&fit=crop&w=1600&q=80',
            ],
            'community-course-tracks' => [
                'title' => 'Community Course Tracks',
                'summary' => 'Community Course Tracks intake with ERP tracking.',
                'body' => 'Lifespan community course tracks desks log prerequisites, adviser notes, and billing codes on one learner record.',
                'image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80',
            ],
            'seniors-workshop-labs' => [
                'title' => 'Seniors Workshop Labs',
                'summary' => 'Seniors Workshop Labs intake with ERP tracking.',
                'body' => 'Lifespan seniors workshop labs desks log prerequisites, adviser notes, and billing codes on one learner record.',
                'image' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1600&q=80',
            ],
            'learning-path-desk' => [
                'title' => 'Learning Path Desk',
                'summary' => 'Learning Path Desk intake with ERP tracking.',
                'body' => 'Lifespan learning path desk desks log prerequisites, adviser notes, and billing codes on one learner record.',
                'image' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1600&q=80',
            ],
            'classroom-registrar' => [
                'title' => 'Classroom & Registrar',
                'summary' => 'Classroom & Registrar intake with ERP tracking.',
                'body' => 'Lifespan classroom & registrar desks log prerequisites, adviser notes, and billing codes on one learner record.',
                'image' => 'https://images.unsplash.com/photo-1573164713704-8395c97db3c7?auto=format&fit=crop&w=1600&q=80',
            ],
            'intergenerational-programs' => [
                'title' => 'Intergenerational Programs',
                'summary' => 'Intergenerational Programs intake with ERP tracking.',
                'body' => 'Lifespan intergenerational programs desks log prerequisites, adviser notes, and billing codes on one learner record.',
                'image' => 'https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
