<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $query = Post::with(['category', 'author']);

        if ($request->filled('type') && in_array($request->type, ['news', 'review', 'guide', 'tutorial'], true)) {
            $query->ofType((string) $request->type);
        }

        if ($request->filled('status') && in_array($request->status, ['draft', 'published', 'archived'], true)) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search): void {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%")
                    ->orWhere('reviewer_name', 'like', "%{$search}%");
            });
        }

        $posts = $query->latest()->paginate(15)->withQueryString();
        $categories = Category::active()->orderBy('name')->get();

        $typeCounts = [
            'all' => Post::count(),
            'news' => Post::where('type', 'news')->count(),
            'review' => Post::where('type', 'review')->count(),
            'guide' => Post::whereIn('type', ['guide', 'tutorial'])->count(),
        ];

        return view('admin.posts.index', compact('posts', 'categories', 'typeCounts'));
    }

    public function create(): View
    {
        $categories = Category::active()->orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('admin.posts.create', compact('categories', 'tags'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePost($request);

        $baseSlug = Str::slug($validated['title']) ?: 'post-'.time();
        $slug = $baseSlug;
        $counter = 1;
        while (Post::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        $validated['slug'] = $slug;
        $validated['user_id'] = auth()->id() ?? 1;
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['key_takeaways'] = $this->parseTakeaways($request);
        $validated['clinical_references'] = $this->parseReferences($request);

        if ($validated['status'] === 'published') {
            $validated['published_at'] = now();
        }

        if (! empty($validated['reviewer_name'])) {
            $validated['last_medically_reviewed_at'] = now();
        }

        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')->store('posts', 'public');
        }

        $post = Post::create($validated);

        if ($request->filled('tags')) {
            $post->tags()->sync($request->tags);
        }

        return redirect()->route('admin.posts.index')
            ->with('success', 'Clinical article has been created and saved.');
    }

    public function edit(Post $post): View
    {
        $post->load(['category', 'tags']);
        $categories = Category::active()->orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('admin.posts.edit', compact('post', 'categories', 'tags'));
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $validated = $this->validatePost($request);

        if ($post->title !== $validated['title']) {
            $baseSlug = Str::slug($validated['title']) ?: 'post-'.time();
            $slug = $baseSlug;
            $counter = 1;
            while (Post::where('slug', $slug)->where('id', '!=', $post->id)->exists()) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }
            $validated['slug'] = $slug;
        }

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['key_takeaways'] = $this->parseTakeaways($request);
        $validated['clinical_references'] = $this->parseReferences($request);

        if ($validated['status'] === 'published' && ! $post->published_at) {
            $validated['published_at'] = now();
        }

        if (! empty($validated['reviewer_name'])) {
            $validated['last_medically_reviewed_at'] = now();
        }

        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')->store('posts', 'public');
        }

        $post->update($validated);

        if ($request->has('tags')) {
            $post->tags()->sync($request->tags ?? []);
        }

        return redirect()->route('admin.posts.index')
            ->with('success', 'Clinical article has been updated.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->tags()->detach();
        $post->delete();

        return redirect()->route('admin.posts.index')
            ->with('success', 'Article has been deleted.');
    }

    public function uploadImage(Request $request): JsonResponse
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
        ]);

        $path = $request->file('image')->store('posts/content', 'public');

        return response()->json([
            'success' => true,
            'url' => asset('storage/'.$path),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePost(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'excerpt' => 'nullable|string|max:600',
            'category_id' => 'required|exists:categories,id',
            'type' => 'required|in:news,review,guide,tutorial',
            'status' => 'required|in:draft,published,archived',
            'reviewer_name' => 'nullable|string|max:160',
            'reviewer_credentials' => 'nullable|string|max:255',
            'evidence_grade' => 'nullable|in:A,B,C',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            'is_featured' => 'nullable|boolean',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
        ]);
    }

    /**
     * @return array<int, string>|null
     */
    private function parseTakeaways(Request $request): ?array
    {
        $raw = $request->input('key_takeaways_text', $request->input('key_takeaways'));
        if (is_array($raw)) {
            $items = array_values(array_filter(array_map('trim', $raw)));

            return empty($items) ? null : $items;
        }
        if (is_string($raw) && trim($raw) !== '') {
            $lines = preg_split('/\r\n|\r|\n/', trim($raw)) ?: [];
            $items = array_values(array_filter(array_map(fn (string $l) => ltrim(trim($l), '-•* '), $lines)));

            return empty($items) ? null : $items;
        }

        return null;
    }

    /**
     * Parse lines formatted as: Title | Journal | Year | PMID | URL
     *
     * @return array<int, array<string, string>>|null
     */
    private function parseReferences(Request $request): ?array
    {
        $raw = $request->input('clinical_references_text', $request->input('clinical_references'));
        if (is_array($raw)) {
            return empty($raw) ? null : array_values($raw);
        }
        if (! is_string($raw) || trim($raw) === '') {
            return null;
        }

        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            return empty($decoded) ? null : $decoded;
        }

        $lines = preg_split('/\r\n|\r|\n/', trim($raw)) ?: [];
        $refs = [];
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $parts = array_map('trim', explode('|', $line));
            $pmid = preg_replace('/[^0-9]/', '', $parts[3] ?? '') ?: '';
            $refs[] = [
                'title' => $parts[0] ?? $line,
                'journal' => $parts[1] ?? '',
                'year' => $parts[2] ?? '',
                'pmid' => $pmid,
                'url' => ($parts[4] ?? '') ?: ($pmid !== '' ? "https://pubmed.ncbi.nlm.nih.gov/{$pmid}/" : ''),
            ];
        }

        return empty($refs) ? null : $refs;
    }
}
