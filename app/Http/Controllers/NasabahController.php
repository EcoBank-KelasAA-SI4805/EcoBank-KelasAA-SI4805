<?php

namespace App\Http\Controllers;

use App\Models\Nasabah;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class NasabahController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->string('q')->trim()->toString();
        $nasabah = Nasabah::query()
            ->where('role', 'Nasabah')
            ->when($q, fn ($query) => $query->where(function ($sub) use ($q) {
                $sub->where('nama', 'like', "%{$q}%")
                    ->orWhere('nik', 'like', "%{$q}%")
                    ->orWhere('no_hp', 'like', "%{$q}%");
            }))->latest('id')->paginate(10)->withQueryString();

        return view('admin.nasabah.index', compact('nasabah', 'q'));
    }

    public function create()
    {
        return view('admin.nasabah.form', ['nasabah' => new Nasabah(), 'isEdit' => false]);
    }

    private function validateNasabah(Request $request, ?int $ignoreId = null): array
    {
        $nikRule = $ignoreId
            ? Rule::unique('nasabah', 'nik')->ignore($ignoreId)
            : 'unique:nasabah,nik';

        return $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'nik' => ['required', 'digits:16', $nikRule],
            'alamat' => ['required', 'string', 'max:500'],
            'no_hp' => ['required', 'string', 'max:20'],
            'rw' => ['required', 'string', 'max:10'],
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateNasabah($request);
        $data['role'] = 'Nasabah';
        $data['status'] = 'Aktif';
        $data['saldo'] = 0;

        Nasabah::create($data);

        return redirect()->route('admin.nasabah.index')->with('success', 'Data nasabah berhasil ditambahkan.');
    }

    public function show(Nasabah $nasabah)
    {
        return view('admin.nasabah.show', compact('nasabah'));
    }

    public function edit(Nasabah $nasabah)
    {
        return view('admin.nasabah.form', ['nasabah' => $nasabah, 'isEdit' => true]);
    }

    public function update(Request $request, Nasabah $nasabah)
    {
        $nasabah->update($this->validateNasabah($request, $nasabah->id));

        return redirect()->route('admin.nasabah.show', $nasabah)->with('success', 'Data nasabah berhasil diperbarui.');
    }

    public function destroy(Nasabah $nasabah)
    {
        if ($nasabah->punyaSaldoAtauRiwayat()) {
            return back()->with('error', 'Nasabah tidak dapat dihapus karena masih memiliki saldo atau riwayat transaksi.');
        }

        $nasabah->delete();

        return redirect()->route('admin.nasabah.index')->with('success', 'Data nasabah berhasil dihapus.');
    }
}
