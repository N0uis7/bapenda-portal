<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProfilePage;
use App\Services\ActivityLogger;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProfilePageController extends Controller
{
    private const SLUG_ORDER = [
        'struktur-organisasi',
        'tupoksi',
        'kepala-bapenda',
        'sekretariat',
        'bidang-pppd',
        'bidang-ppd',
        'bidang-ipsipd',
    ];

    public function __construct(private readonly ImageUploadService $imageUploader)
    {
    }

    public function index(): Response
    {
        $orderMap = array_flip(self::SLUG_ORDER);

        $pages = ProfilePage::all()
            ->sortBy(fn (ProfilePage $p) => $orderMap[$p->slug] ?? 99)
            ->values()
            ->map(fn (ProfilePage $p) => [
                'id' => $p->id,
                'slug' => $p->slug,
                'title' => $p->title,
                'subtitle' => $p->subtitle ?? '',
                'featured_image_url' => $p->featured_image_url,
                'public_url' => $this->publicUrlFor($p->slug),
                'updated_at_label' => $p->updated_at?->format('d/m/Y H:i') ?? '-',
            ]);

        return Inertia::render('Admin/ProfilePages/Index', [
            'pages' => $pages,
        ]);
    }

    public function edit(ProfilePage $profilePage): Response
    {
        $data = $profilePage->data ?? [];

        if ($this->isUnitSlug($profilePage->slug)) {
            $subUnits = array_map(function (array $sub): array {
                return [
                    'name' => (string) ($sub['name'] ?? ''),
                    'role' => (string) ($sub['role'] ?? ''),
                    'photo_url' => ProfilePage::resolvePhotoUrl($sub['photo'] ?? null),
                    'tugas_pokok' => (string) ($sub['tugas_pokok'] ?? ''),
                    'uraian_tugas_text' => implode("\n", $sub['uraian_tugas'] ?? []),
                ];
            }, $data['sub_units'] ?? []);

            $head = $data['head'] ?? [];
            $data['head'] = [
                'name' => (string) ($head['name'] ?? ''),
                'role' => (string) ($head['role'] ?? ''),
                'tugas_pokok' => (string) ($head['tugas_pokok'] ?? ''),
                'uraian_tugas_text' => implode("\n", $head['uraian_tugas'] ?? []),
                'fungsi_text' => implode("\n", $head['fungsi'] ?? []),
            ];
            $data['sub_units'] = $subUnits;
        } elseif ($profilePage->slug === 'tupoksi') {
            $data = [
                'tugas_pokok' => (string) ($data['tugas_pokok'] ?? ''),
                'uraian_tugas_text' => implode("\n", $data['uraian_tugas'] ?? []),
                'fungsi_text' => implode("\n", $data['fungsi'] ?? []),
            ];
        } elseif ($profilePage->slug === 'kepala-bapenda') {
            $data = [
                'name' => (string) ($data['name'] ?? ''),
                'position' => (string) ($data['position'] ?? ''),
                'tenure' => (string) ($data['tenure'] ?? ''),
                'nip' => (string) ($data['nip'] ?? ''),
                'rank' => (string) ($data['rank'] ?? ''),
                'bio' => (string) ($data['bio'] ?? ''),
                'tugas_pokok' => (string) ($data['tugas_pokok'] ?? ''),
                'uraian_tugas_text' => implode("\n", $data['uraian_tugas'] ?? []),
                'fungsi_text' => implode("\n", $data['fungsi'] ?? []),
            ];
        } elseif ($profilePage->slug === 'struktur-organisasi') {
            $data['units'] = array_map(function (array $unit): array {
                return [
                    'id' => (string) ($unit['id'] ?? ''),
                    'num' => (string) ($unit['num'] ?? ''),
                    'badge' => (string) ($unit['badge'] ?? ''),
                    'title' => (string) ($unit['title'] ?? ''),
                    'official' => (string) ($unit['official'] ?? ''),
                    'tugas_pokok' => (string) ($unit['tugas_pokok'] ?? ''),
                    'uraian_text' => implode("\n", $unit['uraian'] ?? []),
                    'fungsi_text' => implode("\n", $unit['fungsi'] ?? []),
                    'route_name' => $unit['route_name'] ?? null,
                    'route_label' => $unit['route_label'] ?? null,
                ];
            }, $data['units'] ?? []);
        }

        return Inertia::render('Admin/ProfilePages/Form', [
            'profilePage' => [
                'id' => $profilePage->id,
                'slug' => $profilePage->slug,
                'title' => $profilePage->title,
                'subtitle' => $profilePage->subtitle ?? '',
                'featured_image_url' => $profilePage->featured_image_url,
                'public_url' => $this->publicUrlFor($profilePage->slug),
                'data' => $data,
            ],
        ]);
    }

    public function update(Request $request, ProfilePage $profilePage): RedirectResponse
    {
        $imageRules = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120', 'dimensions:min_width=100,min_height=100,max_width=6000,max_height=6000'];

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:500'],
            'featured_image' => $imageRules,
            'sub_unit_photos' => ['nullable', 'array'],
            'sub_unit_photos.*' => $imageRules,
        ]);

        $updateData = [
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
        ];

        $newFeaturedImagePath = null;
        if ($request->hasFile('featured_image')) {
            $oldPath = $this->storagePathIfDeletable($profilePage->featured_image);
            $newFeaturedImagePath = $this->imageUploader->store(
                $request->file('featured_image'),
                'profil',
                $profilePage->slug === 'struktur-organisasi' ? 'banner' : 'gallery',
                $oldPath
            );
            $updateData['featured_image'] = $newFeaturedImagePath;
        } else {
            unset($updateData['featured_image']);
        }

        $existingData = $profilePage->data ?? [];

        if ($profilePage->slug === 'tupoksi') {
            $input = $request->validate([
                'data.tugas_pokok' => ['required', 'string', 'max:5000'],
                'data.uraian_tugas_text' => ['nullable', 'string', 'max:10000'],
                'data.fungsi_text' => ['nullable', 'string', 'max:10000'],
            ])['data'];

            $updateData['data'] = [
                'tugas_pokok' => trim((string) $input['tugas_pokok']),
                'uraian_tugas' => $this->splitLines((string) ($input['uraian_tugas_text'] ?? '')),
                'fungsi' => $this->splitLines((string) ($input['fungsi_text'] ?? '')),
            ];
        } elseif ($profilePage->slug === 'kepala-bapenda') {
            $input = $request->validate([
                'data.name' => ['required', 'string', 'max:255'],
                'data.position' => ['required', 'string', 'max:255'],
                'data.tenure' => ['nullable', 'string', 'max:120'],
                'data.nip' => ['nullable', 'string', 'max:60'],
                'data.rank' => ['nullable', 'string', 'max:120'],
                'data.bio' => ['required', 'string', 'max:10000'],
                'data.tugas_pokok' => ['required', 'string', 'max:5000'],
                'data.uraian_tugas_text' => ['nullable', 'string', 'max:10000'],
                'data.fungsi_text' => ['nullable', 'string', 'max:10000'],
            ])['data'];

            $updateData['data'] = [
                'name' => trim((string) $input['name']),
                'position' => trim((string) $input['position']),
                'tenure' => trim((string) ($input['tenure'] ?? '')),
                'nip' => trim((string) ($input['nip'] ?? '')),
                'rank' => trim((string) ($input['rank'] ?? '')),
                'bio' => trim((string) $input['bio']),
                'tugas_pokok' => trim((string) $input['tugas_pokok']),
                'uraian_tugas' => $this->splitLines((string) ($input['uraian_tugas_text'] ?? '')),
                'fungsi' => $this->splitLines((string) ($input['fungsi_text'] ?? '')),
            ];
        } elseif ($this->isUnitSlug($profilePage->slug)) {
            $input = $request->validate([
                'data.head.name' => ['required', 'string', 'max:255'],
                'data.head.role' => ['required', 'string', 'max:255'],
                'data.head.tugas_pokok' => ['nullable', 'string', 'max:5000'],
                'data.head.uraian_tugas_text' => ['nullable', 'string', 'max:10000'],
                'data.head.fungsi_text' => ['nullable', 'string', 'max:10000'],
                'data.sub_units' => ['nullable', 'array'],
                'data.sub_units.*.name' => ['required', 'string', 'max:255'],
                'data.sub_units.*.role' => ['required', 'string', 'max:255'],
                'data.sub_units.*.tugas_pokok' => ['nullable', 'string', 'max:5000'],
                'data.sub_units.*.uraian_tugas_text' => ['nullable', 'string', 'max:10000'],
            ])['data'];

            $headInput = $input['head'];
            $existingHead = $existingData['head'] ?? [];
            $existingSubUnits = $existingData['sub_units'] ?? [];
            $newSubUnits = [];

            foreach ($input['sub_units'] ?? [] as $idx => $sub) {
                $photoPath = $existingSubUnits[$idx]['photo'] ?? null;
                if ($request->hasFile("sub_unit_photos.{$idx}")) {
                    $oldSubPath = $this->storagePathIfDeletable($photoPath);
                    $photoPath = $this->imageUploader->store(
                        $request->file("sub_unit_photos.{$idx}"),
                        'profil',
                        'gallery',
                        $oldSubPath
                    );
                }

                $newSubUnits[] = [
                    'name' => trim((string) $sub['name']),
                    'role' => trim((string) $sub['role']),
                    'photo' => $photoPath,
                    'tugas_pokok' => trim((string) ($sub['tugas_pokok'] ?? '')),
                    'uraian_tugas' => $this->splitLines((string) ($sub['uraian_tugas_text'] ?? '')),
                ];
            }

            $updateData['data'] = [
                'breadcrumb' => $existingData['breadcrumb'] ?? $profilePage->title,
                'head' => [
                    'name' => trim((string) $headInput['name']),
                    'role' => trim((string) $headInput['role']),
                    'photo' => $newFeaturedImagePath ?? ($existingHead['photo'] ?? $profilePage->featured_image),
                    'tugas_pokok' => trim((string) ($headInput['tugas_pokok'] ?? '')),
                    'uraian_tugas' => $this->splitLines((string) ($headInput['uraian_tugas_text'] ?? '')),
                    'fungsi' => $this->splitLines((string) ($headInput['fungsi_text'] ?? '')),
                ],
                'sub_units' => $newSubUnits,
            ];
        } elseif ($profilePage->slug === 'struktur-organisasi') {
            $input = $request->validate([
                'data.units' => ['nullable', 'array'],
                'data.units.*.title' => ['required', 'string', 'max:255'],
                'data.units.*.official' => ['nullable', 'string', 'max:255'],
                'data.units.*.tugas_pokok' => ['nullable', 'string', 'max:5000'],
                'data.units.*.uraian_text' => ['nullable', 'string', 'max:10000'],
                'data.units.*.fungsi_text' => ['nullable', 'string', 'max:10000'],
            ])['data'];

            $existingUnits = $existingData['units'] ?? [];
            $updatedUnits = [];

            foreach ($input['units'] ?? [] as $idx => $unit) {
                $base = $existingUnits[$idx] ?? [];
                $updatedUnits[] = [
                    'id' => $base['id'] ?? ('unit-' . ($idx + 1)),
                    'num' => $base['num'] ?? str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT),
                    'badge' => $base['badge'] ?? 'UNIT',
                    'title' => trim((string) $unit['title']),
                    'official' => trim((string) ($unit['official'] ?? '')),
                    'tugas_pokok' => trim((string) ($unit['tugas_pokok'] ?? '')),
                    'uraian' => $this->splitLines((string) ($unit['uraian_text'] ?? '')),
                    'fungsi' => $this->splitLines((string) ($unit['fungsi_text'] ?? '')),
                    'route_name' => $base['route_name'] ?? null,
                    'route_label' => $base['route_label'] ?? null,
                ];
            }

            $updateData['data'] = [
                'units' => $updatedUnits,
            ];
        }

        $profilePage->update($updateData);
        ActivityLogger::log('update', 'Profil Bapenda', "Memperbarui halaman profil: {$profilePage->title}", $profilePage->id);

        return redirect()->route('admin.profil.index')->with('success', "Halaman profil \"{$profilePage->title}\" berhasil diperbarui.");
    }

    private function isUnitSlug(string $slug): bool
    {
        return in_array($slug, ['sekretariat', 'bidang-pppd', 'bidang-ppd', 'bidang-ipsipd'], true);
    }

    private function splitLines(string $raw): array
    {
        $items = [];
        foreach (preg_split('/\r\n|\r|\n/', $raw) ?: [] as $line) {
            $trimmed = trim($line);
            if ($trimmed !== '') {
                $items[] = $trimmed;
            }
        }

        return $items;
    }

    private function storagePathIfDeletable(?string $path): ?string
    {
        if (! $path || str_starts_with($path, 'images/') || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return null;
        }

        return $path;
    }

    private function publicUrlFor(string $slug): string
    {
        return url('/profil/' . $slug);
    }
}
