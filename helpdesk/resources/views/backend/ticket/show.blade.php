<div class="panel">
    <div class="panel-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-bordered">
                    <tr>
                        <th width="40%">Nomor Ticket</th>
                        <td>{{ $ticket->ticket_number }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>{!! $ticket->status_badge !!}</td>
                    </tr>
                    <tr>
                        <th>Prioritas</th>
                        <td>{!! $ticket->priority_badge !!}</td>
                    </tr>
                    <tr>
                        <th>Pelapor</th>
                        <td>{{ $ticket->user->name ?? '-' }}</td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-bordered">
                    <tr>
                        <th width="40%">Ditugaskan Kepada</th>
                        <td>{{ $ticket->assignedTo->name ?? 'Belum ditugaskan' }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Dibuat</th>
                        <td>{{ $ticket->created_at->format('d M Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Terakhir Update</th>
                        <td>{{ $ticket->updated_at->format('d M Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Diselesaikan</th>
                        <td>{{ $ticket->resolved_at ? $ticket->resolved_at->format('d M Y H:i') : '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>
        <hr>
        <h5 class="mb-3"><strong>{{ $ticket->title }}</strong></h5>
        <div class="mb-3">
            <h6>Riwayat & Respon:</h6>
            <div class="timeline-ticket">
                @forelse($ticket->responses as $response)
                    <div class="timeline-item mb-3 p-3 {{ $response->is_internal ? 'bg-warning-light' : 'bg-light' }}">
                        <div class="d-flex justify-content-between mb-2">
                            <strong>{{ $response->user->name }}</strong>
                            <small class="text-muted">{{ $response->created_at->format('d M Y H:i') }}</small>
                        </div>
                        <p class="mb-0">{!! nl2br(e($response->message)) !!}</p>
                        @if($response->is_internal)
                            <small class="badge badge-warning">Internal Note</small>
                        @endif
                    </div>
                @empty
                    <p class="text-muted">Belum ada respon</p>
                @endforelse
            </div>
        </div>
        @if($ticket->files->count() > 0)
            <hr>
            <h6>Lampiran:</h6>
            <ul>
                @foreach($ticket->files as $file)
                    <li>
                        <a href="{{ url(config('master.app.url.backend').'/file/download/'.$file->id.'/'.$file->name) }}" target="_blank">
                            {{ $file->name }}
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>
<script>
    $('.modal-title').html('<i class="fa fa-eye"></i> Detail Ticket #{{ $ticket->ticket_number }}');
</script>
