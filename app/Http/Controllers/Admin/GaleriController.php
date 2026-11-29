<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * PB-10: admin mengelola foto galeri. Batas unggah memakai usulan awal PRD
 * pertanyaan terbuka nomor 6: JPG atau PNG, maksimal 5 MB.
 */
class GaleriController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Galeri::query()->latest()->get());
    }

    public function store(Request $request): JsonResponse
    {
        $data = $this->validasi($request, $this->aturan(fotoWajib: true), $this->nama());

        $parsedDetails = $this->parseDetails($data['details'] ?? null);

        $galeri = Galeri::create([
            'judul' => $data['judul'],
            'kategori' => $data['kategori'],
            'deskripsi' => $data['deskripsi'] ?? null,
            'details' => $parsedDetails,
            'layanan_id' => $data['layanan_id'] ?? null,
            'berkas_foto' => $request->file('foto')->store('galeri', 'public'),
            'berkas_foto_samping' => $request->hasFile('foto_samping') ? $request->file('foto_samping')->store('galeri', 'public') : null,
            'berkas_foto_belakang' => $request->hasFile('foto_belakang') ? $request->file('foto_belakang')->store('galeri', 'public') : null,
        ]);

        return response()->json($galeri, 201);
    }

    public function update(Request $request, Galeri $galeri): JsonResponse
    {
        $data = $this->validasi($request, $this->aturan(fotoWajib: false), $this->nama());

        $parsedDetails = $this->parseDetails($data['details'] ?? null);

        $galeri->fill([
            'judul' => $data['judul'],
            'kategori' => $data['kategori'],
            'deskripsi' => $data['deskripsi'] ?? null,
            'details' => $parsedDetails,
            'layanan_id' => $data['layanan_id'] ?? null,
        ]);

        if ($request->hasFile('foto')) {
            if ($galeri->berkas_foto) {
                Storage::disk('public')->delete($galeri->berkas_foto);
            }
            $galeri->berkas_foto = $request->file('foto')->store('galeri', 'public');
        }

        if ($request->hasFile('foto_samping')) {
            if ($galeri->berkas_foto_samping) {
                Storage::disk('public')->delete($galeri->berkas_foto_samping);
            }
            $galeri->berkas_foto_samping = $request->file('foto_samping')->store('galeri', 'public');
        }

        if ($request->hasFile('foto_belakang')) {
            if ($galeri->berkas_foto_belakang) {
                Storage::disk('public')->delete($galeri->berkas_foto_belakang);
            }
            $galeri->berkas_foto_belakang = $request->file('foto_belakang')->store('galeri', 'public');
        }

        $galeri->save();

        return response()->json($galeri);
    }

    public function destroy(Galeri $galeri): JsonResponse
    {
        if ($galeri->berkas_foto) {
            Storage::disk('public')->delete($galeri->berkas_foto);
        }
        if ($galeri->berkas_foto_samping) {
            Storage::disk('public')->delete($galeri->berkas_foto_samping);
        }
        if ($galeri->berkas_foto_belakang) {
            Storage::disk('public')->delete($galeri->berkas_foto_belakang);
        }
        $galeri->delete();

        return response()->json(['pesan' => 'Foto dihapus.']);
    }

    /**
     * Parse input details ke array string.
     *
     * @param  mixed  $raw
     * @return array<int, string>|null
     */
    private function parseDetails(mixed $raw): ?array
    {
        if (empty($raw)) {
            return null;
        }

        if (is_array($raw)) {
            return array_values(array_filter(array_map('trim', $raw)));
        }

        $items = preg_split('/[\r\n,]+/', (string) $raw);
        $filtered = array_values(array_filter(array_map('trim', $items ?: [])));

        return !empty($filtered) ? $filtered : null;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    private function aturan(bool $fotoWajib): array
    {
        return [
            'judul' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'string', 'max:60'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'details' => ['nullable'],
            'layanan_id' => ['nullable', 'integer', 'exists:layanan,id'],
            'foto' => [$fotoWajib ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
            'foto_samping' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
            'foto_belakang' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
        ];
    }

    /**
     * @return array<string, string>
     */
    private function nama(): array
    {
        return [
            'judul' => 'Judul',
            'kategori' => 'Kategori',
            'deskripsi' => 'Deskripsi',
            'details' => 'Detail & Spesifikasi',
            'layanan_id' => 'Layanan',
            'foto' => 'Foto Tampak Depan',
            'foto_samping' => 'Foto Tampak Samping',
            'foto_belakang' => 'Foto Tampak Belakang',
        ];
    }
}
