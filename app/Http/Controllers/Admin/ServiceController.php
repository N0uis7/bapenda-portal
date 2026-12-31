<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ServiceController extends Controller
{
    public function index(): Response
    {
        $services = Service::orderBy('sort_order')->paginate(15);
        return Inertia::render('Admin/Services/Index', compact('services'));
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Services/Form', ['service' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'icon' => ['required', 'string', 'max:80'],
            'short_description' => ['required', 'string', 'max:500'],
            'detail_content' => ['nullable', 'string', 'max:10000'],
            'category' => ['required', 'in:samsat,pajak_daerah'],
            'sort_order' => ['required', 'integer', 'min:1'],
        ]);

        $data['slug'] = $this->generateUniqueSlug($data['name']);
        $data['is_active'] = $request->boolean('is_active');

        $service = Service::create($data);
        ActivityLogger::log('create', 'Layanan', "Menambahkan layanan publik: {$service->name}", $service->id);

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Service $service): Response
    {
        return Inertia::render('Admin/Services/Form', ['service' => $service]);
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'icon' => ['required', 'string', 'max:80'],
            'short_description' => ['required', 'string', 'max:500'],
            'detail_content' => ['nullable', 'string', 'max:10000'],
            'category' => ['required', 'in:samsat,pajak_daerah'],
            'sort_order' => ['required', 'integer', 'min:1'],
        ]);

        if ($service->name !== $data['name']) {
            $data['slug'] = $this->generateUniqueSlug($data['name'], $service->id);
        }
        $data['is_active'] = $request->boolean('is_active');
        $service->update($data);

        ActivityLogger::log('update', 'Layanan', "Memperbarui layanan publik: {$service->name}", $service->id);

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $name = $service->name;
        $id = $service->id;
        $service->delete();

        ActivityLogger::log('delete', 'Layanan', "Menghapus layanan publik: {$name}", $id);

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil dihapus.');
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'layanan';
        $slug = $base;
        $i = 1;

        while (Service::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
