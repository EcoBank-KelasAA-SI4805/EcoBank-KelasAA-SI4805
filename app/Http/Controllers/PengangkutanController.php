<?php

namespace App\Http\Controllers;

use App\Models\Angkut;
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
            'id_pengepul' => ['required', 'integer', 'min:1'],
            'id_kendaraan' => ['required', 'integer', 'min:1'],
            'sopir' => ['required', 'string', 'max:255'],
            'muatan_kg' => ['required', 'numeric', 'gt:0', 'max:99999999.99'],
            'tanggal' => ['required', 'date'],
            'status' => ['required', Rule::in(Angkut::STATUSES)],
        ]);
    }
}
