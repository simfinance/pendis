{{-- Riwayat tahapan workflow berdasarkan workflow_config_steps --}}

<div class="card card-outline card-primary">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-history mr-2"></i>
            Riwayat Proses
        </h3>
    </div>

    <div class="card-body">
        <div class="timeline timeline-inverse">
            @forelse($histories as $history)
                <div>
                    <i class="fas fa-circle bg-success"></i>

                    <div class="timeline-item">
                        <span class="time">
                            <i class="far fa-clock"></i>
                            {{ date('d/m/Y H:i', strtotime($history->created_at)) }}
                        </span>

                        <h3 class="timeline-header">
                            <span style="color: {{ getNamaStatus($history->status_tujuan, 'color') }}; background-color: {{ getNamaStatus($history->status_tujuan, 'color') }}20; padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: 600;">
                                {{ getNamaStatus($history->status_tujuan, 'nama_status') }}
                            </span>
                        </h3>

                        @if(!empty($history->userid))
                            <div class="px-3 pt-2">
                                <small class="text-muted">
                                    <i class="fas fa-user mr-1"></i>
                                    Oleh: <strong>{{ getNamaUser($history->userid) }}</strong>
                                </small>
                            </div>
                        @endif

                        <div class="timeline-body">
                            {{ $history->activity }}

                            @if(!empty($history->catatan))
                                <div class="mt-2">
                                    <strong>Catatan:</strong>
                                    {!! nl2br(e($history->catatan)) !!}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div>
                    <i class="fas fa-info bg-secondary"></i>

                    <div class="timeline-item">
                        <div class="timeline-body text-muted">
                            Belum ada riwayat proses.
                        </div>
                    </div>
                </div>
            @endforelse

            <div>
                <i class="fas fa-clock bg-gray"></i>
            </div>
        </div>
    </div>
</div>
