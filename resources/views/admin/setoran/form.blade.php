@extends('layouts.admin')
@section('title', $isEdit ? 'Koreksi Setoran' : 'Catat Setoran')
@section('breadcrumb', 'Setoran Sampah / ' . ($isEdit ? 'Koreksi' : 'Tambah'))

@php
    // Baris item: data lama dari validasi gagal, data setoran (edit), atau satu baris kosong.
    $rows = old('items', $items ?: [['jenis_sampah_id' => '', 'berat' => '']]);
    // Harga untuk estimasi: harga terbaru, kecuali jenis yang sudah tercatat memakai harga saat transaksi.
    $hargaMap = $jenisList->mapWithKeys(fn ($j) => [$j->id => (float) $j->harga_per_kg])->all();
    // Bonus promo untuk jenis yang sudah tercatat juga memakai nilai saat transaksi.
    $bonusTerkunci = [];
    if ($isEdit) {
        foreach ($setoran->detail as $d) {
            $hargaMap[$d->jenis_sampah_id] = (float) $d->harga_per_kg;
            $bonusTerkunci[$d->jenis_sampah_id] = (float) $d->bonus_per_kg;
        }
    }
@endphp

@section('content')
<div class="page-heading">
    <div>
        <div class="eyebrow">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v12"/><path d="m16 11-4 4-4-4"/><path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/></svg>
            P-15 · TRANSAKSI
        </div>
        <h1>{{ $isEdit ? 'Koreksi Setoran #' . $setoran->id : 'Catat Setoran Baru' }}</h1>
        <p>{{ $isEdit ? 'Ubah berat atau jenis sampah. Total rupiah dan saldo nasabah akan dihitung ulang otomatis.' : 'Pilih nasabah, lalu isi jenis dan berat sampah hasil timbangan. Saldo dan poin nasabah bertambah sesuai total rupiah. Bonus promo dihitung otomatis.' }}</p>
    </div>
    <a class="btn btn-outline" href="{{ $isEdit ? route('admin.setoran.show', $setoran) : route('admin.setoran.index') }}">← Kembali</a>
</div>

<div class="panel" style="padding: 28px; max-width: 920px;">
    <form method="POST" action="{{ $isEdit ? route('admin.setoran.update', $setoran) : route('admin.setoran.store') }}">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <div class="form-grid">
            <label class="form-field">
                <span class="field-title">Nasabah <span class="req" aria-hidden="true">*</span>
                @if($isEdit)</span>
                <input type="text" value="{{ $setoran->nasabah?->nama }}" disabled>
                @else
                    <select name="nasabah_id" required @error('nasabah_id') aria-invalid="true" aria-describedby="err-nasabah_id" @enderror>
                        <option value="">— Pilih Nasabah —</option>
                        @foreach($nasabahList as $n)
                            <option value="{{ $n->id }}" @selected(old('nasabah_id') == $n->id)>
                                {{ $n->nama }}{{ $n->rw ? ' · RW ' . $n->rw : '' }} (saldo Rp&nbsp;{{ number_format($n->saldo, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                @endif
                @error('nasabah_id')
                    <small class="field-error" id="err-nasabah_id" role="alert">{{ $message }}</small>
                @enderror
            </label>

            <label class="form-field">
                <span class="field-title">Tanggal Setoran <span class="req" aria-hidden="true">*</span></span>
                <input type="date" name="tanggal" value="{{ old('tanggal', $setoran->tanggal?->format('Y-m-d')) }}" max="{{ now()->format('Y-m-d') }}" required @error('tanggal') aria-invalid="true" aria-describedby="err-tanggal" @enderror>
                @error('tanggal')
                    <small class="field-error" id="err-tanggal" role="alert">{{ $message }}</small>
                @enderror
            </label>
        </div>

        <h3 style="margin: 22px 0 10px; font-size: 14px;">Rincian Sampah</h3>
        @error('items')
                    <small class="field-error" id="err-items" role="alert">{{ $message }}</small>
                @enderror

        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>JENIS SAMPAH</th>
                        <th style="width: 160px;">BERAT / JUMLAH</th>
                        <th style="width: 170px;">SUBTOTAL</th>
                        <th style="width: 60px;"></th>
                    </tr>
                </thead>
                <tbody id="setoranItems">
                    @foreach($rows as $i => $row)
                        <tr class="setoran-row">
                            <td>
                                <select name="items[{{ $i }}][jenis_sampah_id]" class="data-search item-jenis" style="width: 100%;" required>
                                    <option value="">— Pilih Jenis —</option>
                                    @foreach($jenisList as $j)
                                        <option value="{{ $j->id }}" @selected(($row['jenis_sampah_id'] ?? '') == $j->id)>
                                            {{ $j->nama_jenis }} ({{ $j->kategori }}) · Rp&nbsp;{{ number_format($hargaMap[$j->id], 0, ',', '.') }}/{{ $j->satuan }}
                                        </option>
                                    @endforeach
                                </select>
                                @error("items.$i.jenis_sampah_id")
                                    <small style="color:#ef4444; font-size:12px;">{{ $message }}</small>
                                @enderror
                            </td>
                            <td>
                                <input type="number" name="items[{{ $i }}][berat]" class="data-search item-berat" style="width: 100%;" step="0.01" min="0.01" value="{{ $row['berat'] ?? '' }}" required>
                                @error("items.$i.berat")
                                    <small style="color:#ef4444; font-size:12px;">{{ $message }}</small>
                                @enderror
                            </td>
                            <td><span class="item-subtotal">Rp 0</span><br><small class="item-bonus" style="color:#166534;"></small></td>
                            <td>
                                <button type="button" class="act-btn delete item-hapus" title="Hapus baris">✕</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td><button type="button" class="btn btn-outline" id="tambahItem">＋ Tambah Jenis</button></td>
                        <td><strong id="totalBerat">0 kg</strong></td>
                        <td><strong id="totalRupiah" style="color:#166534;">Rp 0</strong></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="form-grid" style="margin-top: 18px;">
            <label class="form-field full">
                <span class="field-title">Catatan</span>
                <textarea name="catatan" rows="2" placeholder="Opsional" @error('catatan') aria-invalid="true" aria-describedby="err-catatan" @enderror>{{ old('catatan', $setoran->catatan) }}</textarea>
                @error('catatan')
                    <small class="field-error" id="err-catatan" role="alert">{{ $message }}</small>
                @enderror
            </label>
        </div>

        <div class="modal-actions">
            <a class="btn btn-outline" href="{{ $isEdit ? route('admin.setoran.show', $setoran) : route('admin.setoran.index') }}">Batal</a>
            <button class="btn btn-primary" type="submit">{{ $isEdit ? 'Simpan Koreksi' : 'Simpan Setoran' }}</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
// P-15: tambah/hapus baris jenis sampah dan estimasi total rupiah di form setoran.
(function () {
    const harga = @json($hargaMap);
    const bonusTerkunci = @json((object) $bonusTerkunci);
    const promo = @json($promoList);
    const tanggal = document.querySelector('input[name="tanggal"]');
    const body = document.getElementById('setoranItems');
    const rp = (v) => 'Rp ' + Math.round(v).toLocaleString('id-ID');
    let index = body.querySelectorAll('.setoran-row').length;

    // Sama dengan perhitungan di server: promo yang berlaku pada tanggal setoran, bonus terbesar.
    function bonus(j) {
        if (j in bonusTerkunci) return bonusTerkunci[j];
        const t = tanggal.value;
        return promo.filter((p) => String(p.jenis) === String(j) && p.mulai <= t && t <= p.selesai)
            .reduce((max, p) => Math.max(max, p.tipe === 'persen' ? Math.round((harga[j] || 0) * p.nilai) / 100 : p.nilai), 0);
    }

    function hitung() {
        let berat = 0, total = 0;
        body.querySelectorAll('.setoran-row').forEach(function (row) {
            const j = row.querySelector('.item-jenis').value;
            const b = parseFloat(row.querySelector('.item-berat').value) || 0;
            const bns = j ? bonus(j) : 0;
            const sub = Math.round(b * ((harga[j] || 0) + bns) * 100) / 100;
            row.querySelector('.item-bonus').textContent = bns > 0 ? 'Promo +' + rp(bns) + ' per satuan' : '';
            row.querySelector('.item-subtotal').textContent = rp(sub);
            berat += b;
            total += sub;
        });
        document.getElementById('totalBerat').textContent = berat.toLocaleString('id-ID', { maximumFractionDigits: 2 }) + ' kg';
        document.getElementById('totalRupiah').textContent = rp(total);
    }

    document.getElementById('tambahItem').addEventListener('click', function () {
        const baru = body.querySelector('.setoran-row').cloneNode(true);
        baru.querySelectorAll('small:not(.item-bonus)').forEach((el) => el.remove());
        baru.querySelector('.item-jenis').name = 'items[' + index + '][jenis_sampah_id]';
        baru.querySelector('.item-jenis').value = '';
        baru.querySelector('.item-berat').name = 'items[' + index + '][berat]';
        baru.querySelector('.item-berat').value = '';
        index++;
        body.appendChild(baru);
        hitung();
    });

    body.addEventListener('click', function (e) {
        const btn = e.target.closest('.item-hapus');
        if (!btn) return;
        if (body.querySelectorAll('.setoran-row').length > 1) {
            btn.closest('.setoran-row').remove();
            hitung();
        }
    });

    body.addEventListener('input', hitung);
    body.addEventListener('change', hitung);
    tanggal.addEventListener('change', hitung);
    hitung();
})();
</script>
@endpush
