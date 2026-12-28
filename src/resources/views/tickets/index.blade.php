<x-layouts.app title="Tickets Board" subtitle="Semua permintaan & bug · pelapor kirim lewat form, staf kelola dari sini">
    <x-slot:headerAction>
        <button @click="$dispatch('open-modal-new-ticket')" class="rc-btn-primary">+ New ticket</button>
    </x-slot>

    {{-- KPI strip --}}
    <div class="mb-5 bg-[#ECFDF5] border border-[#D1FAE5] rounded-lg px-5 py-2.5 flex items-center gap-6 text-sm">
        <span class="text-[#166534] font-bold">On-time bulan ini: {{ $onTimeTix }}/{{ $doneTix }} ({{ $onTimePct }}%) {{ $onTimePct >= 90 ? '✓' : '⚠' }}</span>
        @if($overdue > 0)<span class="text-[#DC2626] font-semibold">Overdue: {{ $overdue }}</span>@endif
    </div>

    {{-- Kanban --}}
    <div class="grid grid-cols-4 gap-4">
        @foreach([
            ['backlog','Backlog','bg-[#E5E7EB] text-[#374151]'],
            ['todo','To Do','bg-[#E5E7EB] text-[#374151]'],
            ['doing','Doing','bg-[#BFDBFE] text-[#1E40AF]'],
            ['done','Done ✓','bg-[#DCFCE7] text-[#166534]'],
        ] as [$key,$label,$cc])
        <div class="bg-[#F3F4F6] rounded-xl p-3 flex flex-col gap-2 border border-[#E5E7EB] min-h-48">
            <div class="flex items-center justify-between mb-1">
                <span class="text-sm font-bold text-[#374151]">{{ $label }}</span>
                <span class="text-xs font-bold px-2 py-0.5 rounded-full {{ $cc }}">{{ $columns[$key]->count() }}</span>
            </div>

            @forelse($columns[$key] as $ticket)
            <div x-data="{ open: false }" @class([
                'bg-white rounded-lg p-3 border shadow-sm',
                'border-[#0F766E]' => $key==='doing',
                'border-[#E5E7EB]' => $key!=='doing',
                'opacity-70'       => $key==='done',
            ])>
                <div class="flex items-start justify-between gap-2 mb-2">
                    <div>
                        <p class="text-[10px] font-bold text-[#6B7280]">#{{ $ticket->code }}</p>
                        <p class="text-xs font-semibold text-[#1F2937] leading-snug">{{ Str::limit($ticket->title,55) }}</p>
                        <p class="text-[10px] text-[#9CA3AF] mt-0.5">{{ $ticket->system }} {{ $ticket->due_date ? '· '.$ticket->due_date->format('d M') : '' }}</p>
                    </div>
                    <button @click="open=!open" class="text-[#9CA3AF] hover:text-[#374151] text-xs flex-shrink-0">⋯</button>
                </div>
                <div class="flex flex-wrap gap-1">
                    <x-priority-badge :priority="$ticket->priority" />
                    @if($ticket->is_overdue)<span class="rc-badge rc-badge-danger text-[9px]">OVERDUE</span>@endif
                </div>

                {{-- Quick actions dropdown --}}
                <div x-show="open" @click.away="open=false" class="mt-2 bg-[#F9FAFB] border border-[#E5E7EB] rounded-lg p-2 space-y-1">
                    @foreach(['todo'=>'To Do','doing'=>'Doing','done'=>'Selesai','backlog'=>'Backlog'] as $s=>$sl)
                    @if($s !== $key)
                    <form method="POST" action="{{ route('tickets.move',$ticket) }}">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="{{ $s }}">
                        <button class="w-full text-left text-xs text-[#374151] hover:text-[#0F766E] py-1 px-2 rounded hover:bg-white">→ {{ $sl }}</button>
                    </form>
                    @endif
                    @endforeach
                    <hr class="border-[#E5E7EB]">
                    <form method="POST" action="{{ route('tickets.destroy',$ticket) }}">
                        @csrf @method('DELETE')
                        <button onclick="return confirm('Hapus tiket ini?')" class="w-full text-left text-xs text-[#DC2626] hover:bg-white py-1 px-2 rounded">🗑 Hapus</button>
                    </form>
                </div>
            </div>
            @empty
            <div class="text-center py-6 text-[#9CA3AF] text-xs">Kosong</div>
            @endforelse
        </div>
        @endforeach
    </div>

    {{-- Modal: New Ticket --}}
    <x-modal name="new-ticket" title="Buat Tiket Baru">
        <form method="POST" action="{{ route('tickets.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-[#374151] mb-1">Judul *</label>
                <input name="title" required maxlength="200"
                    class="w-full border border-[#D1D5DB] rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#0F766E]"
                    placeholder="Deskripsi singkat masalah/fitur">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-[#374151] mb-1">Sistem *</label>
                    <select name="system" required class="w-full border border-[#D1D5DB] rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#0F766E]">
                        <option value="">Pilih sistem</option>
                        @foreach(['Career RC3ID','ATS','SiGaP TB','rc3id.unpad.ac.id','Aplikasi Internal'] as $s)
                        <option value="{{ $s }}">{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#374151] mb-1">Jenis *</label>
                    <select name="type" required class="w-full border border-[#D1D5DB] rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#0F766E]">
                        <option value="bug">Bug / Error</option>
                        <option value="feature">Fitur baru</option>
                        <option value="content">Update konten</option>
                        <option value="access">Akses / izin</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-[#374151] mb-1">Prioritas *</label>
                    <select name="priority" required class="w-full border border-[#D1D5DB] rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#0F766E]">
                        <option value="medium" selected>Sedang</option>
                        <option value="high">Tinggi</option>
                        <option value="low">Rendah</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#374151] mb-1">Kategori tugas *</label>
                    <select name="task_category" required class="w-full border border-[#D1D5DB] rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#0F766E]">
                        @foreach(App\Models\WorkLog::$categoryLabels as $n => $l)
                        <option value="{{ $n }}">{{ $n }}. {{ $l }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-[#374151] mb-1">Pelapor</label>
                    <input name="requester" class="w-full border border-[#D1D5DB] rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#0F766E]" placeholder="Nama pelapor">
                </div>
                <div>
                    <label class="block text-xs font-bold text-[#374151] mb-1">Tenggat</label>
                    <input name="due_date" type="date" class="w-full border border-[#D1D5DB] rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#0F766E]">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-[#374151] mb-1">Deskripsi</label>
                <textarea name="description" rows="3" class="w-full border border-[#D1D5DB] rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#0F766E]" placeholder="Detail masalah atau permintaan"></textarea>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="rc-btn-primary flex-1">Buat Tiket</button>
                <button type="button" @click="$dispatch('close-modal-new-ticket')" class="rc-btn-outline flex-1">Batal</button>
            </div>
        </form>
    </x-modal>
</x-layouts.app>
