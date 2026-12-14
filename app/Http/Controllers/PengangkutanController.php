<?php

namespace App\Http\Controllers;

use App\Models\Angkut;
use Illuminate\Http\Request;

class PengangkutanController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
    'status' => ['nullable', 'in:dijadwalkan,di jalan,selesai'],
]);

$status = $validated['status'] ?? null;

        $angkut = Angkut::query()
            ->when($status, fn ($q) => $q->where('status', $status))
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
        return view('admin.pengangkutan.show', [
            'angkut' => $pengangkutan,
        ]);
    }

    public function edit(Angkut $pengangkutan)
    {
        return view('admin.pengangkutan.form', [
            'angkut' => $pengangkutan,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Angkut $pengangkutan)
    {
        $pengangkutan->update($this->validated($request));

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

    private function validated(Request $request): array
    {
        return $request->validate([
            'id_pengepul' => ['required', 'integer'],
            'id_kendaraan' => ['required', 'integer'],
            'sopir' => ['required', 'string', 'max:255'],
            'muatan_kg' => ['required', 'numeric', 'min:0.01'],
            'tanggal' => ['required', 'date'],
            'status' => ['required', 'in:dijadwalkan,di jalan,selesai'],
        ]);
    }
}
