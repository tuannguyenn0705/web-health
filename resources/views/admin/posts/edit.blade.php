@extends('layouts.admin')

@section('title', 'Edit Clinical Article')
@section('header_title', 'Edit Clinical Article')

@include('admin.posts._quill_editor_assets')

@section('header_actions')
<div class="flex items-center gap-2">
    <a href="{{ route('posts.show', $post->slug) }}" target="_blank"
       class="inline-flex items-center text-xs sm:text-sm font-semibold text-[#1B6B50] bg-[#EEF4F0] border border-[#DFEAE2] px-3.5 py-2 rounded-full transition">
        View Live Article
    </a>
    <a href="{{ route('admin.posts.index') }}"
       class="inline-flex items-center text-xs sm:text-sm font-medium text-[#0E2A1F] bg-white border border-[#DFEAE2] px-4 py-2 rounded-full hover:bg-[#EEF4F0] transition">
        All Articles
    </a>
</div>
@endsection

@section('content')
@php
    $takeawaysString = is_array($post->key_takeaways) ? implode("\n", $post->key_takeaways) : '';
    $referencesString = '';
    if (is_array($post->clinical_references)) {
        $lines = [];
        foreach ($post->clinical_references as $ref) {
            $lines[] = implode(' | ', [
                $ref['title'] ?? '',
                $ref['journal'] ?? '',
                $ref['year'] ?? '',
                $ref['pmid'] ?? '',
                $ref['url'] ?? '',
            ]);
        }
        $referencesString = implode("\n", $lines);
    }
@endphp

<form id="postEditForm" data-quill-form action="{{ route('admin.posts.update', $post) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @method('PUT')

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-2xl text-sm">
            <p class="font-semibold mb-1">Please correct the following fields:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white p-6 rounded-2xl border border-[#DFEAE2] space-y-5">
                <div>
                    <label for="title" class="block text-xs font-semibold uppercase tracking-wider text-[#0E2A1F] mb-1.5">
                        Article Headline <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="title" id="title" required value="{{ old('title', $post->title) }}"
                           class="w-full px-4 py-2.5 bg-[#F7F9F7] border border-[#DFEAE2] rounded-xl text-sm font-medium text-[#0E2A1F]">
                    <p class="text-xs text-[#5C6F66] font-mono mt-1">URL: /posts/{{ $post->slug }}</p>
                </div>

                <div>
                    <label for="excerpt" class="block text-xs font-semibold uppercase tracking-wider text-[#0E2A1F] mb-1.5">
                        Clinical Lead Excerpt
                    </label>
                    <textarea name="excerpt" id="excerpt" rows="3"
                              class="w-full px-4 py-2.5 bg-[#F7F9F7] border border-[#DFEAE2] rounded-xl text-sm text-[#0E2A1F]">{{ old('excerpt', $post->excerpt) }}</textarea>
                </div>

                <div>
                    <label for="key_takeaways_text" class="block text-xs font-semibold uppercase tracking-wider text-[#0E2A1F] mb-1.5">
                        Key Clinical Takeaways (One bullet per line)
                    </label>
                    <textarea name="key_takeaways_text" id="key_takeaways_text" rows="4"
                              class="w-full px-4 py-2.5 bg-[#EEF4F0]/50 border border-[#DFEAE2] rounded-xl text-xs sm:text-sm text-[#0E2A1F]">{{ old('key_takeaways_text', $takeawaysString) }}</textarea>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-[#DFEAE2] space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-[#0E2A1F]">
                        Long-Form Article Body <span class="text-red-500">*</span>
                    </label>
                    <span id="uploadStatusBadge" class="hidden text-xs font-medium text-[#1B6B50] bg-[#EEF4F0] px-2.5 py-1 rounded-lg border border-[#DFEAE2]">
                        Uploading image...
                    </span>
                </div>

                <div>
                    <div id="quillEditorContainer"></div>
                </div>
                <input type="hidden" name="content" id="content_input" value="{{ old('content', $post->content) }}">
            </div>

            <div class="bg-white p-6 rounded-2xl border border-[#DFEAE2] space-y-2">
                <label for="clinical_references_text" class="block text-xs font-semibold uppercase tracking-wider text-[#0E2A1F]">
                    Peer-Reviewed PubMed Citations (Title | Journal | Year | PMID | URL)
                </label>
                <textarea name="clinical_references_text" id="clinical_references_text" rows="4"
                          class="w-full px-4 py-2.5 bg-[#F7F9F7] border border-[#DFEAE2] rounded-xl font-mono text-xs text-[#0E2A1F]">{{ old('clinical_references_text', $referencesString) }}</textarea>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white p-5 rounded-2xl border border-[#DFEAE2] space-y-4">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-[#0E2A1F] border-b border-[#EEF4F0] pb-2.5">
                    Publishing Controls
                </h3>

                <div>
                    <label for="status" class="block text-xs font-medium text-[#5C6F66] mb-1.5">Publication Status</label>
                    <select name="status" id="status" class="w-full px-3.5 py-2.5 bg-[#F7F9F7] border border-[#DFEAE2] rounded-xl text-sm text-[#0E2A1F]">
                        <option value="published" {{ old('status', $post->status) === 'published' ? 'selected' : '' }}>Published (Live)</option>
                        <option value="draft" {{ old('status', $post->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="archived" {{ old('status', $post->status) === 'archived' ? 'selected' : '' }}>Archived</option>
                    </select>
                </div>

                <label class="flex items-center gap-2.5 cursor-pointer select-none pt-1">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $post->is_featured) ? 'checked' : '' }}
                           class="h-4 w-4 text-[#0E2A1F] border-[#DFEAE2] rounded">
                    <span class="text-sm font-medium text-[#0E2A1F]">Feature in Homepage Hero</span>
                </label>

                <div class="pt-3 border-t border-[#EEF4F0] flex flex-col gap-2">
                    <button type="submit" class="w-full py-2.5 px-4 bg-[#0E2A1F] hover:bg-[#1B6B50] text-white rounded-full text-sm font-semibold transition cursor-pointer">
                        Save Article Updates
                    </button>
                    <a href="{{ route('admin.posts.index') }}" class="w-full py-2 px-4 bg-[#EEF4F0] hover:bg-[#DFEAE2] text-[#0E2A1F] rounded-full text-xs font-medium transition text-center">
                        Cancel
                    </a>
                </div>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-[#DFEAE2] space-y-4">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-[#0E2A1F] border-b border-[#EEF4F0] pb-2.5">
                    YMYL Medical Review &amp; Grading
                </h3>

                <div>
                    <label for="evidence_grade" class="block text-xs font-medium text-[#5C6F66] mb-1.5">Clinical Evidence Grade</label>
                    <select name="evidence_grade" id="evidence_grade" class="w-full px-3.5 py-2 bg-[#F7F9F7] border border-[#DFEAE2] rounded-xl text-sm text-[#0E2A1F]">
                        <option value="">None / General Editorial</option>
                        <option value="A" {{ old('evidence_grade', $post->evidence_grade) === 'A' ? 'selected' : '' }}>Grade A: Strong Human RCTs</option>
                        <option value="B" {{ old('evidence_grade', $post->evidence_grade) === 'B' ? 'selected' : '' }}>Grade B: Moderate Clinical Data</option>
                        <option value="C" {{ old('evidence_grade', $post->evidence_grade) === 'C' ? 'selected' : '' }}>Grade C: Emerging Research</option>
                    </select>
                </div>

                <div>
                    <label for="reviewer_name" class="block text-xs font-medium text-[#5C6F66] mb-1.5">Medical Reviewer Name</label>
                    <input type="text" name="reviewer_name" id="reviewer_name" value="{{ old('reviewer_name', $post->reviewer_name) }}"
                           class="w-full px-3.5 py-2 bg-[#F7F9F7] border border-[#DFEAE2] rounded-xl text-xs sm:text-sm text-[#0E2A1F]">
                </div>

                <div>
                    <label for="reviewer_credentials" class="block text-xs font-medium text-[#5C6F66] mb-1.5">Reviewer Credentials</label>
                    <input type="text" name="reviewer_credentials" id="reviewer_credentials" value="{{ old('reviewer_credentials', $post->reviewer_credentials) }}"
                           class="w-full px-3.5 py-2 bg-[#F7F9F7] border border-[#DFEAE2] rounded-xl text-xs text-[#0E2A1F]">
                </div>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-[#DFEAE2] space-y-4">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-[#0E2A1F] border-b border-[#EEF4F0] pb-2.5">
                    Classification
                </h3>

                @php
                    $selectedType = old('type', $post->type === 'tutorial' ? 'guide' : $post->type);
                @endphp
                <div>
                    <label for="type" class="block text-xs font-medium text-[#5C6F66] mb-1.5">Article Format <span class="text-red-500">*</span></label>
                    <select name="type" id="type" required class="w-full px-3.5 py-2.5 bg-[#F7F9F7] border border-[#DFEAE2] rounded-xl text-sm text-[#0E2A1F]">
                        <option value="guide" {{ $selectedType === 'guide' ? 'selected' : '' }}>Protocol &amp; Longevity Guide</option>
                        <option value="news" {{ $selectedType === 'news' ? 'selected' : '' }}>Clinical &amp; Health News</option>
                        <option value="review" {{ $selectedType === 'review' ? 'selected' : '' }}>Lab-Tested Product Review</option>
                    </select>
                </div>

                <div>
                    <label for="category_id" class="block text-xs font-medium text-[#5C6F66] mb-1.5">Topic Category <span class="text-red-500">*</span></label>
                    <select name="category_id" id="category_id" required class="w-full px-3.5 py-2.5 bg-[#F7F9F7] border border-[#DFEAE2] rounded-xl text-sm text-[#0E2A1F]">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $post->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-[#DFEAE2] space-y-3">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-[#0E2A1F] border-b border-[#EEF4F0] pb-2.5">
                    Editorial Lead Photograph
                </h3>
                @if($post->featured_image_url)
                    <div class="rounded-xl overflow-hidden border border-[#DFEAE2] aspect-video bg-[#EEF4F0]">
                        <img src="{{ $post->featured_image_url }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
                    </div>
                @endif
                <input type="file" name="featured_image" id="featured_image" accept="image/*"
                       class="block w-full text-xs text-[#5C6F66] file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#EEF4F0] file:text-[#0E2A1F] cursor-pointer">
            </div>

            @include('admin.posts._tags_box', [
                'tags' => $tags,
                'selectedTagIds' => $post->tags->pluck('id')->toArray(),
            ])
        </div>
    </div>
</form>
@endsection
