<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InfoPage;
use App\Services\ActivityLogger;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class InfoPageController extends Controller
{
    public function __construct(private readonly ImageUploadService $imageUploader)
    {
    }

    public function index(Request $request): Response
    {
        $section = in_array($request->query('section'), ['data', 'ppid'], true)
            ? $request->query('section')
            : null;

        $query = InfoPage::query()->orderBy('section')->orderBy('sort_order');
        if ($section) {
            $query->where('section', $section);
        }

        $pages = $query->paginate(20)->withQueryString();
        $pages->through(fn (InfoPage $p) => [
            'id' => $p->id,
            'section' => $p->section,
            'slug' => $p->slug,
            'title' => $p->title,
            'subtitle' => $p->subtitle,
            'icon' => $p->icon,
            'sort_order' => $p->sort_order,
            'is_active' => (bool) $p->is_active,
            'documents_count' => count($p->documents ?? []),
        ]);

        return Inertia::render('Admin/InfoPages/Index', compact('pages', 'section'));
    }

    public function create(Request $request): Response
    {
        $section = in_array($request->query('section'), ['data', 'ppid'], true)
            ? $request->query('section')
            : 'data';

        return Inertia::render('Admin/InfoPages/Form', [
            'infoPage' => null,
            'defaultSection' => $section,
            'contentText' => '',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatePayload($request);
        $data['is_active'] = $request->boolean('is_active');
        $data['content_blocks'] = $this->parseContentText($request->input('content_text', ''));
        $data['documents'] = $this->parseDocuments($request);

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $this->imageUploader->store($request->file('featured_image'), 'info-pages', 'uppd_poster');
        }

        $page = InfoPage::create($data);
        ActivityLogger::log('create', 'Data & PPID', "Menambahkan halaman {$page->section}: {$page->title}", $page->id);

        return redirect()->route('admin.info_pages.index', ['section' => $page->section])->with('success', 'Halaman informasi berhasil ditambahkan.');
    }

    public function edit(InfoPage $infoPage): Response
    {
        $lines = [];
        foreach ($infoPage->content_blocks ?? [] as $block) {
            $tag = strtolower((string) ($block['tag'] ?? 'p'));
            $text = (string) ($block['isi'] ?? '');
            if ($text === '') {
                continue;
            }
            if (in_array($tag, ['h1', 'h2', 'h3', 'h4'], true)) {
                $lines[] = '## ' . $text;
            } elseif ($tag === 'li') {
                $lines[] = '- ' . $text;
            } else {
                $lines[] = $text;
            }
        }

        return Inertia::render('Admin/InfoPages/Form', [
            'infoPage' => [
                'id' => $infoPage->id,
                'section' => $infoPage->section,
                'slug' => $infoPage->slug,
                'title' => $infoPage->title,
                'subtitle' => $infoPage->subtitle ?? '',
                'icon' => $infoPage->icon,
                'sort_order' => $infoPage->sort_order,
                'is_active' => (bool) $infoPage->is_active,
                'documents' => $infoPage->documents ?? [],
                'featured_image_url' => $infoPage->featured_image_url,
            ],
            'defaultSection' => $infoPage->section,
            'contentText' => implode("\n", $lines),
        ]);
    }

    public function update(Request $request, InfoPage $infoPage): RedirectResponse
    {
        $data = $this->validatePayload($request, $infoPage->id);
        $data['is_active'] = $request->boolean('is_active');

        $editableTags = ['h1', 'h2', 'h3', 'h4', 'li', 'p'];
        $preservedBlocks = array_values(array_filter(
            $infoPage->content_blocks ?? [],
            fn ($block) => ! in_array(strtolower((string) ($block['tag'] ?? 'p')), $editableTags, true)
        ));
        $data['content_blocks'] = array_merge(
            $this->parseContentText($request->input('content_text', '')),
            $preservedBlocks
        );
        $data['documents'] = $this->parseDocuments($request);

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $this->imageUploader->store(
                $request->file('featured_image'),
                'info-pages',
                'uppd_poster',
                $infoPage->featured_image
            );
        } else {
            unset($data['featured_image']);
        }

        $infoPage->update($data);
        ActivityLogger::log('update', 'Data & PPID', "Memperbarui halaman {$infoPage->section}: {$infoPage->title}", $infoPage->id);

        return redirect()->route('admin.info_pages.index', ['section' => $infoPage->section])->with('success', 'Halaman informasi berhasil diperbarui.');
    }

    public function destroy(InfoPage $infoPage): RedirectResponse
    {
        $section = $infoPage->section;
        $title = $infoPage->title;
        $id = $infoPage->id;
        $this->imageUploader->delete($infoPage->featured_image);
        $infoPage->delete();

        ActivityLogger::log('delete', 'Data & PPID', "Menghapus halaman {$section}: {$title}", $id);

        return redirect()->route('admin.info_pages.index', ['section' => $section])->with('success', 'Halaman informasi berhasil dihapus.');
    }

    private function validatePayload(Request $request, ?int $ignoreId = null): array
    {
        $section = $request->input('section', 'data');
        $normalizedSlug = Str::slug((string) ($request->input('slug') ?: $request->input('title')));
        $request->merge(['slug' => $normalizedSlug]);

        return $request->validate([
            'section' => ['required', 'in:data,ppid'],
            'slug' => [
                'required',
                'string',
                'max:120',
                Rule::unique('info_pages', 'slug')->where(fn ($q) => $q->where('section', $section))->ignore($ignoreId),
            ],
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:500'],
            'icon' => ['required', 'string', 'max:80'],
            'sort_order' => ['required', 'integer', 'min:1'],
            'featured_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120', 'dimensions:min_width=100,min_height=100,max_width=6000,max_height=6000'],
            'doc_urls' => ['nullable', 'array'],
            'doc_urls.*' => ['nullable', 'string', 'max:2000', 'regex:#^(https?://|/(?!\/))#i'],
        ]);
    }

    private function parseContentText(string $raw): array
    {
        $blocks = [];
        foreach (preg_split('/\r\n|\r|\n/', $raw) ?: [] as $line) {
            $trimmed = trim($line);
            if ($trimmed === '') {
                continue;
            }
            if (str_starts_with($trimmed, '## ')) {
                $blocks[] = ['tag' => 'h2', 'isi' => trim(substr($trimmed, 3))];
            } elseif (str_starts_with($trimmed, '- ')) {
                $blocks[] = ['tag' => 'li', 'isi' => trim(substr($trimmed, 2))];
            } else {
                $blocks[] = ['tag' => 'p', 'isi' => $trimmed];
            }
        }

        return $blocks;
    }

    private function parseDocuments(Request $request): array
    {
        $titles = $request->input('doc_titles', []);
        $urls = $request->input('doc_urls', []);
        $docs = [];

        foreach ($titles as $idx => $title) {
            $t = trim((string) $title);
            $u = trim((string) ($urls[$idx] ?? ''));
            if ($t === '' || $u === '' || ! preg_match('#^(https?://|/(?!\/))#i', $u)) {
                continue;
            }
            $docs[] = ['title' => $t, 'url' => $u];
        }

        return $docs;
    }
}
