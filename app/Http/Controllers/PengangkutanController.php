<?php

namespace App\Http\Controllers;

use App\Models\Angkut;
use App\Models\KendaraanPengangkut;
use App\Models\Pengepul;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PengangkutanController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'status' => ['nullable', Rule::in(Angkut::STATUSES)],
        ]);

        $status = $validated['status'] ?? null;

        $angkut = Angkut::with(['pengepul', 'kendaraan'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderByDesc('tanggal')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pengangkutan.index', compact('angkut', 'status'));
    }

    public function create()
    {
        return $this->form(new Angkut(), false);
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
        return view('admin.pengangkutan.show', [
            'angkut' => $pengangkutan,
        ]);
    }

    public function edit(Angkut $pengangkutan)
    {
        return $this->form($pengangkutan, true);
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

    private function form(Angkut $angkut, bool $isEdit)
    {
        return view('admin.pengangkutan.form', [
            'angkut' => $angkut,
            'isEdit' => $isEdit,
            'daftarPengepul' => Pengepul::orderBy('nama')->get(),
            // Kendaraan yang sedang servis hanya tampil jika sudah dipakai data ini.
            'daftarKendaraan' => KendaraanPengangkut::where('status', 'tersedia')
                ->when($angkut->id_kendaraan, fn ($q, $id) => $q->orWhere('id', $id))
                ->orderBy('nama')
                ->get(),
        ]);
    }

    private function validated(Request $request, ?Angkut $angkut = null): array
    {
        return $request->validate([
            'id_pengepul' => ['required', 'integer', Rule::exists('pengepul', 'id')],
            'id_kendaraan' => [
                'required',
                'integer',
                Rule::exists('kendaraan_pengangkut', 'id')->where(
                    fn ($q) => $q->where(fn ($w) => $w->where('status', 'tersedia')
                        ->orWhere('id', $angkut?->id_kendaraan))
                ),
            ],
            'sopir' => ['required', 'string', 'max:255'],
            'muatan_kg' => ['required', 'numeric', 'gt:0', 'max:99999999.99'],
            'tanggal' => ['required', 'date'],
            'status' => ['required', Rule::in(Angkut::STATUSES)],
        ]);
    }
}
