<x-layouts.app title="Tickets Board" subtitle="Semua permintaan & bug masuk sini · pelapor kirim lewat form, staf kelola dari sini">
    <x-slot:headerAction>
        <a href="#" class="rc-btn-primary" x-data @click.prevent="$dispatch('open-modal', 'new-ticket')">+ New ticket</a>
    </x-slot>

    {{-- KPI strip --}}
    <div class="mb-5 bg-[#ECFDF5] border border-[#D1FAE5] rounded-lg px-5 py-2.5 flex items-center gap-6 text-sm">
        <span class="text-[#166534] font-bold">On-time bulan ini: 46 / 50 (92%) ✓ target ≥90%</span>
        <span class="text-[#374151]">Overdue: 2</span>
        <span class="text-[#374151]">Rata-rata waktu selesai: 1.8 hari</span>
        <span class="text-[#374151]">Bug open: 7</span>
    </div>

    {{-- Filter bar --}}
    <div class="mb-5 flex items-center gap-3 flex-wrap">
        <div class="relative">
            <input type="text" placeholder="🔍 Cari tiket…"
                   class="border border-[#E5E7EB] rounded-lg px-4 py-2 text-sm bg-[#F9FAFB] w-56 focus:outline-none focus:border-[#0F766E]">
        </div>
        @foreach (['Sistem ▾','Prioritas ▾','Pelapor ▾'] as $f)
        <button class="border border-[#E5E7EB] bg-white rounded-lg px-4 py-2 text-sm text-[#374151] hover:border-[#0F766E] transition-colors">{{ $f }}</button>
        @endforeach
    </div>

    {{-- Kanban board --}}
    <div class="grid grid-cols-5 gap-4 overflow-x-auto pb-4" style="min-width: 900px">

        @php
        $columns = [
            'backlog'  => ['label'=>'Backlog',       'count'=>5,  'countColor'=>'bg-[#E5E7EB] text-[#374151]'],
            'todo'     => ['label'=>'To Do',          'count'=>3,  'countColor'=>'bg-[#E5E7EB] text-[#374151]'],
            'doing'    => ['label'=>'Doing',          'count'=>2,  'countColor'=>'bg-[#BFDBFE] text-[#1E40AF]'],
            'waiting'  => ['label'=>'Wait Approval',  'count'=>2,  'countColor'=>'bg-[#FEF3C7] text-[#92400E]'],
            'done'     => ['label'=>'Done',           'count'=>46, 'countColor'=>'bg-[#DCFCE7] text-[#166534]'],
        ];

        $cards = [
            'backlog' => [
                ['T-220','Tambah filter tahun di halaman publikasi','SiGaP TB','medium','sigaptb'],
                ['T-218','Perbaiki pagination daftar pelamar ATS','ATS','medium','ats'],
                ['T-215','Update README Career RC3ID','Career RC3ID','low','career'],
            ],
            'todo' => [
                ['T-208','Akses data laporan ATS untuk peneliti','ATS','medium','ats'],
                ['T-205','Tambah field pendidikan di form ATS','ATS','medium','ats'],
            ],
            'doing' => [
                ['T-214','Gambar hero rusak di Career portal','Career RC3ID','high','career'],
                ['T-212','Patch XSS form ATS','ATS','high','ats'],
            ],
            'waiting' => [
                ['T-211','Update plugin CMS SiGaP TB','SiGaP TB','medium','sigaptb'],
            ],
            'done' => [
                ['T-213','SSL perpanjang rc3id.ac.id','rc3id.ac.id','medium','rc3id'],
                ['T-210','Deploy fitur filter dokumen SiGaP TB','SiGaP TB','medium','sigaptb'],
                ['T-207','Backup bulanan database verified','Internal','low','internal'],
            ],
        ];

        $prioColor = ['high'=>'rc-badge-danger','medium'=>'rc-badge-warning','low'=>'rc-badge-neutral'];
        $sysColor  = ['career'=>'bg-[#E0F2FE] text-[#075985]','ats'=>'bg-[#FCE7F3] text-[#831843]','sigaptb'=>'bg-[#ECFDF5] text-[#065F46]','rc3id'=>'bg-[#EFF6FF] text-[#1D4ED8]','internal'=>'bg-[#F3F4F6] text-[#374151]'];
        @endphp

        @foreach ($columns as $key => $col)
        <div class="bg-[#F3F4F6] rounded-xl p-3 flex flex-col gap-2 border border-[#E5E7EB]">
            {{-- Column header --}}
            <div class="flex items-center justify-between mb-1 px-1">
                <span class="text-sm font-bold text-[#374151]">{{ $col['label'] }}</span>
                <span class="text-xs font-bold px-2 py-0.5 rounded-full {{ $col['countColor'] }}">{{ $col['count'] }}</span>
            </div>

            {{-- Cards --}}
            @foreach ($cards[$key] ?? [] as [$code,$title,$system,$prio,$sysKey])
            <div @class([
                'bg-white rounded-lg p-3 border shadow-sm cursor-pointer hover:shadow-md transition-shadow',
                'border-[#0F766E]' => $key === 'doing',
                'border-[#E5E7EB]' => $key !== 'doing',
                'opacity-70' => $key === 'done',
            ])>
                <p class="text-xs font-bold text-[#6B7280] mb-1">#{{ $code }}</p>
                <p class="text-sm font-semibold text-[#1F2937] leading-snug mb-2">{{ $title }}</p>
                <div class="flex flex-wrap items-center gap-1">
                    <span class="{{ $prioColor[$prio] ?? 'rc-badge-neutral' }} rc-badge text-[9px]">{{ strtoupper($prio) }}</span>
                    <span class="rc-badge text-[9px] {{ $sysColor[$sysKey] ?? 'bg-[#F3F4F6] text-[#374151]' }}">{{ $system }}</span>
                </div>
                @if($key==='doing' && $prio==='high')
                <p class="text-[10px] text-[#DC2626] font-bold mt-2">⚠ Segera tangani</p>
                @endif
            </div>
            @endforeach

            {{-- Add card button --}}
            <button class="mt-1 w-full text-xs text-[#9CA3AF] hover:text-[#0F766E] py-2 rounded-lg border border-dashed border-[#E5E7EB] hover:border-[#0F766E] transition-colors">
                + Tambah tiket
            </button>
        </div>
        @endforeach
    </div>

    <p class="text-xs text-[#9CA3AF] mt-4">Status tiket berubah otomatis mengisi metrik KPI — tidak ada form pelaporan terpisah untuk HR</p>
</x-layouts.app>
