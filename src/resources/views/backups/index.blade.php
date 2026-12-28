<x-layouts.app title="Backups" subtitle="Jadwal backup, uji pemulihan triwulanan, dan verifikasi integritas data">
    <x-slot:headerAction>
        <button class="rc-btn-primary text-xs py-2">▶ Jalankan uji restore</button>
    </x-slot>

    {{-- Summary tiles --}}
    <div class="grid grid-cols-4 gap-4 mb-6">
        <div class="rc-card p-5">
            <p class="text-xs text-[#6B7280] mb-1">Total uji restore</p>
            <p class="text-3xl font-extrabold text-[#0F766E]">{{ $tests->count() }}</p>
            <p class="text-xs text-[#9CA3AF] mt-1">Sejak mulai tracking</p>
        </div>
        <div class="rc-card p-5">
            <p class="text-xs text-[#6B7280] mb-1">Restore terakhir</p>
            <p class="text-xl font-extrabold {{ $lastTest ? 'text-[#166534]' : 'text-[#9CA3AF]' }}">
                {{ $lastTest ? $lastTest->tested_at->format('d M Y') : '—' }}
            </p>
            <p class="text-xs text-[#9CA3AF] mt-1">{{ $lastTest ? $lastTest->duration_formatted : 'Belum ada' }}</p>
        </div>
        <div class="rc-card p-5">
            <p class="text-xs text-[#6B7280] mb-1">Triwulan ini</p>
            <p class="text-xl font-extrabold {{ $thisQ ? 'text-[#166534]' : 'text-[#DC2626]' }}">
                {{ $thisQ ? 'Lulus ✓' : 'Belum' }}
            </p>
            <p class="text-xs {{ $thisQ ? 'text-[#166634]' : 'text-[#DC2626]' }} mt-1">{{ $thisQ ? 'Target 1×/triwulan terpenuhi' : 'Segera jalankan restore test' }}</p>
        </div>
        <div class="rc-card p-5">
            <p class="text-xs text-[#6B7280] mb-1">KPI Backup</p>
            <p class="text-xl font-extrabold {{ $thisQ ? 'text-[#166634]' : 'text-[#DC2626]' }}">{{ $thisQ ? '✓ OK' : 'ACTION' }}</p>
            <p class="text-xs text-[#9CA3AF] mt-1">Target 1× per triwulan</p>
        </div>
    </div>

    {{-- Restore test history --}}
    <div class="rc-card overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-[#E5E7EB]">
            <div>
                <h2 class="text-sm font-bold text-[#0F766E]">Riwayat Uji Pemulihan</h2>
                <p class="text-xs text-[#6B7280] mt-0.5">Wajib 1× per triwulan · hasil otomatis masuk KPI backup</p>
            </div>
        </div>

        @if($tests->isEmpty())
        <div class="text-center py-16 text-[#9CA3AF]">
            <p class="text-4xl mb-3">💾</p>
            <p class="text-sm font-semibold text-[#374151]">Belum ada uji restore tercatat</p>
            <p class="text-xs mt-1">Klik "Jalankan uji restore" untuk mulai, atau catat restore yang sudah dilakukan</p>
            <button class="rc-btn-primary text-xs py-2 px-4 mt-4">▶ Catat hasil restore</button>
        </div>
        @else
        <table class="w-full text-sm">
            <thead class="bg-[#F9FAFB] border-b border-[#E5E7EB]">
                <tr class="text-xs font-bold text-[#374151]">
                    <th class="text-left px-4 py-3">Tanggal</th>
                    <th class="text-left px-4 py-3">Sistem</th>
                    <th class="text-left px-4 py-3">Hasil</th>
                    <th class="text-left px-4 py-3">Durasi</th>
                    <th class="text-left px-4 py-3">Dikerjakan</th>
                    <th class="text-left px-4 py-3">Catatan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E5E7EB]">
                @foreach($tests as $t)
                <tr class="hover:bg-[#F9FAFB]">
                    <td class="px-4 py-3 text-xs text-[#374151]">{{ $t->tested_at->format('d M Y') }}</td>
                    <td class="px-4 py-3 text-xs text-[#374151]">{{ $t->system }}</td>
                    <td class="px-4 py-3">
                        <span class="{{ $t->result==='pass' ? 'rc-badge-success' : 'rc-badge-danger' }} text-[9px]">
                            {{ $t->result==='pass' ? 'LULUS ✓' : 'GAGAL' }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-xs text-[#374151]">{{ $t->duration_formatted }}</td>
                    <td class="px-4 py-3 text-xs text-[#374151]">{{ $t->tested_by }}</td>
                    <td class="px-4 py-3 text-xs text-[#9CA3AF]">{{ $t->notes ?? '—' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif

        <div class="px-5 py-3 bg-[#F9FAFB] border-t border-[#E5E7EB]">
            <p class="text-[10px] text-[#9CA3AF]">Kolom "Hasil" otomatis mengisi KPI backup di Reports — tidak ada form HR terpisah</p>
        </div>
    </div>
</x-layouts.app>
