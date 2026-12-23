<div class="panel" style="margin-top:16px;max-width:{{ $lebar ?? '780px' }};">
    <div class="data-toolbar">
        <div>
            <h3>Riwayat Perubahan Status</h3>
            <p>Catatan kronologis proses pengajuan hingga pencairan dana</p>
        </div>
    </div>
    <div class="timeline-wrap">
        @forelse($penarikanSaldo->logs as $log)
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <div class="timeline-head">
                        <strong>
                            @if($log->status_lama)
                                {{ $log->labelStatus($log->status_lama) }} → {{ $log->labelStatus($log->status_baru) }}
                            @else
                                {{ $log->labelStatus($log->status_baru) }}
                            @endif
                        </strong>
                        <span>{{ $log->created_at?->format('d M Y, H:i') }} WIB</span>
                    </div>
                    @if($log->catatan)
                        <p>{{ $log->catatan }}</p>
                    @endif
                    <small>Oleh: {{ $log->diubahOleh?->nama ?? 'Sistem' }}</small>
                </div>
            </div>
        @empty
            <p style="margin:0;color:#64748b;font-size:12.5px;">Belum ada catatan perubahan status.</p>
        @endforelse
    </div>
</div>