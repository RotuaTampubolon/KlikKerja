<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContentType;
use App\Http\Controllers\Controller;
use App\Http\Requests\ContentRequest;
use App\Models\Content;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminContentController extends Controller
{
    public function index(Request $request): View
    {
        $contents = Content::query()
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->string('type')))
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
        Content::create($request->validated());

        // TODO setelah AuditLogger (Anggota 2) tersedia: catat pembuatan konten.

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

        return redirect()->route('admin.contents.index')->with('status', 'Konten diperbarui.');
    }

    public function destroy(Content $content): RedirectResponse
    {
        $content->delete();

        return redirect()->route('admin.contents.index')->with('status', 'Konten dihapus.');
    }
}