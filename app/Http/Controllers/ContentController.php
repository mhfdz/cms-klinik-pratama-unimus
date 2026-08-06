<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContentFilterRequest;
use App\Http\Requests\ContentRequest;
use App\Models\Content;
use App\Services\ContentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContentController extends Controller
{
    public function __construct(private readonly ContentService $contentService)
    {
    }

    public function index(ContentFilterRequest $request): View
    {
        return view('contents.index', [
            'contents' => $this->contentService->paginate($request->validated()),
            ...$this->contentService->filterOptions(),
        ]);
    }

    public function create(): View
    {
        return view('contents.create', $this->contentService->formOptions());
    }

    public function store(ContentRequest $request): RedirectResponse
    {
        $content = $this->contentService->create(
            $request->validated(),
            $request->file('thumbnail')
        );

        return to_route('contents.show', $content)
            ->with('success', 'Konten berhasil dibuat.');
    }

    public function show(Content $content): View
    {
        return view('contents.show', compact('content'));
    }

    public function edit(Content $content): View
    {
        return view('contents.edit', [
            'content' => $content,
            ...$this->contentService->formOptions(),
        ]);
    }

    public function update(ContentRequest $request, Content $content): RedirectResponse
    {
        $this->contentService->update(
            $content,
            $request->validated(),
            $request->file('thumbnail')
        );

        return to_route('contents.show', $content)
            ->with('success', 'Perubahan konten berhasil disimpan.');
    }

    public function destroy(Content $content): RedirectResponse
    {
        $this->contentService->delete($content);

        return to_route('contents.index')
            ->with('success', 'Konten berhasil dihapus.');
    }
}
