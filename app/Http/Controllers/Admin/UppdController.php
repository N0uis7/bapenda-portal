<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UppdRequest;
use App\Models\Uppd;
use App\Services\ActivityLogger;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class UppdController extends Controller
{
    public function __construct(private readonly ImageUploadService $imageUploader)
    {
    }
    public function index(Request $request): Response
    {
        $query = Uppd::query();
        $search = trim((string) $request->query('q', ''));
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('regency', 'like', "%{$search}%");
            });
        }

        $uppds = $query->orderBy('name')->paginate(15)->withQueryString();
        $uppds->through(fn (Uppd $u) => [
            'id' => $u->id,
            'code' => $u->code,
            'name' => $u->name,
            'regency' => $u->regency,
            'address' => $u->address,
            'phone' => $u->phone,
            'status' => $u->status,
        ]);

        return Inertia::render('Admin/Uppds/Index', [
            'uppds' => $uppds,
            'filters' => ['q' => $search],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Uppds/Form', ['uppd' => null]);
    }

    public function store(UppdRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data = $this->handleMediaUploads($request, $data);

        $uppd = Uppd::create($data);
        ActivityLogger::log('create', 'UPPD', "Menambahkan unit UPPD: {$uppd->name} ({$uppd->code})", $uppd->id);

        return redirect()->route('admin.uppds.index')->with('success', 'Data UPPD berhasil ditambahkan.');
    }

    public function edit(Uppd $uppd): Response
    {
        return Inertia::render('Admin/Uppds/Form', [
            'uppd' => [
                'id' => $uppd->id,
                'code' => $uppd->code,
                'name' => $uppd->name,
                'regency' => $uppd->regency,
                'address' => $uppd->address,
                'phone' => $uppd->phone ?? '',
                'email' => $uppd->email ?? '',
                'operational_hours' => $uppd->operational_hours ?? '',
                'services' => $uppd->services ?? '',
                'status' => $uppd->status,
                'maps_url' => $uppd->maps_url ?? '',
                'maklumat_image_url' => $uppd->maklumat_image_url,
                'layanan_unggulan_image_url' => $uppd->layanan_unggulan_image_url,
                'sarana_prasarana_image_url' => $uppd->sarana_prasarana_image_url,
            ],
        ]);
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
