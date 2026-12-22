<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UppdRequest;
use App\Models\Uppd;
use App\Services\ActivityLogger;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UppdController extends Controller
{
    public function __construct(private readonly ImageUploadService $imageUploader)
    {
    }
    public function index(Request $request): View
    {
        $query = Uppd::query();
        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('regency', 'like', "%{$search}%");
            });
        }

        $uppds = $query->orderBy('name')->paginate(15)->withQueryString();
        return view('admin.uppds.index', compact('uppds'));
    }

    public function create(): View
    {
        return view('admin.uppds.form', ['uppd' => new Uppd(['status' => 'aktif'])]);
    }

    public function store(UppdRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data = $this->handleMediaUploads($request, $data);

        $uppd = Uppd::create($data);
        ActivityLogger::log('create', 'UPPD', "Menambahkan unit UPPD: {$uppd->name} ({$uppd->code})", $uppd->id);

        return redirect()->route('admin.uppds.index')->with('success', 'Data UPPD berhasil ditambahkan.');
    }

    public function edit(Uppd $uppd): View
    {
        return view('admin.uppds.form', compact('uppd'));
    }

    public function update(UppdRequest $request, Uppd $uppd): RedirectResponse
    {
        $data = $request->validated();
        $data = $this->handleMediaUploads($request, $data, $uppd);

        $uppd->update($data);
        ActivityLogger::log('update', 'UPPD', "Memperbarui data UPPD: {$uppd->name} ({$uppd->code})", $uppd->id);

        return redirect()->route('admin.uppds.index')->with('success', 'Data UPPD berhasil diperbarui.');
    }

    public function destroy(Uppd $uppd): RedirectResponse
    {
        $name = $uppd->name;
        $id = $uppd->id;
        $this->imageUploader->delete($uppd->maklumat_image);
        $this->imageUploader->delete($uppd->layanan_unggulan_image);
        $this->imageUploader->delete($uppd->sarana_prasarana_image);
        $uppd->delete();

        ActivityLogger::log('delete', 'UPPD', "Menghapus unit UPPD: {$name}", $id);

        return redirect()->route('admin.uppds.index')->with('success', 'Data UPPD berhasil dihapus.');
    }

    private function handleMediaUploads(UppdRequest $request, array $data, ?Uppd $existing = null): array
    {
        $fields = [
            'maklumat_image' => ['dir' => 'uppds/maklumat', 'preset' => 'uppd_poster'],
            'layanan_unggulan_image' => ['dir' => 'uppds/unggulan', 'preset' => 'uppd_poster'],
            'sarana_prasarana_image' => ['dir' => 'uppds/sarana', 'preset' => 'uppd_facility'],
        ];

        foreach ($fields as $field => $meta) {
            if ($request->hasFile($field)) {
                $data[$field] = $this->imageUploader->store(
                    $request->file($field),
                    $meta['dir'],
                    $meta['preset'],
                    $existing?->{$field}
                );
            } else {
                unset($data[$field]);
            }
        }

        return $data;
    }
}
