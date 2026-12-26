<?php

namespace App\Http\Controllers;

use App\Models\Angkut;
use App\Models\Pengepul;
use App\Models\KendaraanPengangkut;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PengangkutanController extends Controller
{
   public function index(Request $request)
{
    $validated = $request->validate([
        'status' => ['nullable', Rule::in(Angkut::STATUSES)],
    ]);

    $status = $validated['status'] ?? null;

    $angkut = Angkut::query()
        ->with(['pengepul', 'kendaraan'])
        ->when($status, function ($query, $status) {
            $query->where('status', $status);
        })
        ->orderByDesc('tanggal')
        ->paginate(10)
        ->withQueryString();

    return view('admin.pengangkutan.index', compact('angkut', 'status'));
}

   public function create()
{
    return view('admin.pengangkutan.form', [
        'angkut' => new Angkut(),
        'isEdit' => false,
        'pengepul' => Pengepul::orderBy('nama')->get(),
        'kendaraan' => KendaraanPengangkut::orderByRaw("
    CASE
        WHEN nama LIKE 'Truk%' THEN 1
        WHEN nama LIKE 'Pickup%' THEN 2
        ELSE 3
    END
")->orderBy('nama')->get(),
    ]);
}
    public function store(Request $request)
    {
        Angkut::create($this->validated($request));

        return redirect()
            ->route('admin.pengangkutan.index')
            ->with('success', 'Data pengangkutan berhasil ditambahkan.');
    }

   public function show(Angkut $pengangkutan)
{
    $pengangkutan->load(['pengepul', 'kendaraan']);

    return view('admin.pengangkutan.show', [
        'angkut' => $pengangkutan,
    ]);
}

    public function edit(Angkut $pengangkutan)
{
    return view('admin.pengangkutan.form', [
        'angkut' => $pengangkutan,
        'isEdit' => true,
        'pengepul' => Pengepul::orderBy('nama')->get(),
        'kendaraan' => KendaraanPengangkut::orderByRaw("
    CASE
        WHEN nama LIKE 'Truk%' THEN 1
        WHEN nama LIKE 'Pickup%' THEN 2
        ELSE 3
    END
")->orderBy('nama')->get(),
    ]);
}

    public function update(Request $request, Angkut $pengangkutan)
    {
        $pengangkutan->update($this->validated($request, $pengangkutan));

        return redirect()
            ->route('admin.pengangkutan.show', $pengangkutan)
            ->with('success', 'Data pengangkutan berhasil diperbarui.');
    }

    public function destroy(Angkut $pengangkutan)
    {
        $pengangkutan->delete();

        return redirect()
            ->route('admin.pengangkutan.index')
            ->with('success', 'Data pengangkutan berhasil dihapus.');
    }

    private function validated(Request $request, ?Angkut $angkut = null): array
    {
        // Kendaraan berstatus servis tidak boleh dipilih, kecuali tetap memakai
        // kendaraan yang sudah tercatat pada data pengangkutan yang sedang diedit.
        $kendaraanLama = $angkut?->id_kendaraan;

        $data = $request->validate([
            'id_pengepul' => ['required', 'integer', 'exists:pengepul,id'],
            'id_kendaraan' => [
                'required',
                'integer',
                Rule::exists('kendaraan_pengangkut', 'id')->where(function ($query) use ($kendaraanLama) {
                    $query->where(function ($q) use ($kendaraanLama) {
                        $q->where('status', 'tersedia');
                        if ($kendaraanLama) {
                            $q->orWhere('id', $kendaraanLama);
                        }
                    });
                }),
            ],
            'sopir' => ['required', 'string', 'max:255'],
            'muatan_kg' => ['required', 'numeric', 'gt:0', 'max:99999999.99'],
            'tanggal' => ['required', 'date'],
            'status' => ['required', Rule::in(Angkut::STATUSES)],
        ], [
            'id_kendaraan.exists' => 'Kendaraan tidak terdaftar atau sedang servis.',
        ]);

        // Kendaraan yang kapasitasnya belum diisi tidak dibatasi.
        $kapasitas = KendaraanPengangkut::whereKey($data['id_kendaraan'])->value('kapasitas_kg');

        if ($kapasitas !== null && (float) $data['muatan_kg'] > (float) $kapasitas) {
            throw ValidationException::withMessages([
                'muatan_kg' => 'Muatan melebihi kapasitas kendaraan (' . number_format((float) $kapasitas, 0, ',', '.') . ' kg).',
            ]);
        }

        return $data;
    }
}
