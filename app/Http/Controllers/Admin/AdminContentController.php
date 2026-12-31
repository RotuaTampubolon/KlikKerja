<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentType;
use App\Http\Controllers\Controller;
use App\Http\Requests\ContentRequest;
use App\Models\Content;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminContentController extends Controller
{
    public function index(Request $request): View
    {
        $jenis = is_string($request->query('type')) ? ContentType::tryFrom($request->query('type')) : null;

        $contents = Content::query()
            ->when($jenis, fn ($q) => $q->where('type', $jenis->value))
            ->orderBy('type')
            ->orderBy('sort_order')
            ->paginate(15)
            ->withQueryString();

        return view('admin.konten.index', [
            'contents' => $contents,
            'types' => ContentType::cases(),
        ]);
    }

    public function create(): View
    {
        return view('admin.konten.form', [
           'content' => new Content(['is_published' => true]),
            'types' => ContentType::cases(),
        ]);
    }

    public function store(ContentRequest $request): RedirectResponse
    {
        $content = Content::create($request->validated());
        AuditLogger::log($request->user('admin'), 'content.created', $content);

        return redirect()->route('admin.contents.index')->with('status', 'Konten ditambahkan.');
    }

    public function edit(Content $content): View
    {
        return view('admin.konten.form', [
            'content' => $content,
            'types' => ContentType::cases(),
        ]);
    }

    public function update(ContentRequest $request, Content $content): RedirectResponse
    {
        $content->update($request->validated());
        AuditLogger::log($request->user('admin'), 'content.updated', $content);

        return redirect()->route('admin.contents.index')->with('status', 'Konten diperbarui.');
    }

    public function destroy(Request $request, Content $content): RedirectResponse
    {
        AuditLogger::log($request->user('admin'), 'content.deleted', $content, ['title' => $content->title]);
        $content->delete();

        return redirect()->route('admin.contents.index')->with('status', 'Konten dihapus.');
    }
}