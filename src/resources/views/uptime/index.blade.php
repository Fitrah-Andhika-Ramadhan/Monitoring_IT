<x-layouts.app title="Operasional Web" subtitle="Uptime, SSL, kerentanan, backup — semua dari satu layar">
    <div x-data="{ tab: 'uptime' }" class="flex flex-col gap-5">

        <div class="flex gap-2">
            @foreach([['uptime','Uptime dan SSL'],['security','Antrean Keamanan'],['backup','Backup dan Restore']] as [$key,$label])
            <button @click="tab='{{ $key }}'"
                    :class="tab==='{{ $key }}' ? 'bg-[#0F766E] text-white' : 'bg-white text-[#374151] border border-[#E5E7EB] hover:border-[#0F766E]'"
                    class="px-5 py-2 rounded-lg text-sm font-semibold transition-colors">{{ $label }}</button>
            @endforeach
        </div>

        {{-- Tab Uptime --}}
        <div x-show="tab==='uptime'" x-cloak>
            <div class="bg-[#ECFDF5] border border-[#D1FAE5] rounded-lg px-5 py-2.5 flex items-center justify-between mb-5">
                <span class="text-sm font-bold text-[#166534]">{{ $systemStats->count() }} sistem dipantau · {{ $incidents->where('status','open')->count() }} alert aktif</span>
                <button class="rc-btn-primary text-xs py-1.5">+ Tambah sistem</button>
            </div>

            <div class="grid grid-cols-3 gap-4 mb-5">
                @forelse($systemStats as $stat)
                <div class="rc-card p-5">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="w-3 h-3 rounded-full {{ $stat['open'] ? 'bg-[#F59E0B]' : 'bg-[#16A34A]' }}"></span>
                        <span class="text-sm font-bold text-[#1F2937]">{{ $stat['system'] }}</span>
                        <span class="ml-auto {{ $stat['open'] ? 'rc-badge-warning' : 'rc-badge-success' }} text-[9px]">{{ $stat['open'] ? 'MASALAH' : 'OK' }}</span>
                    </div>
                    <p class="text-3xl font-extrabold text-[#0F766E] mb-1">{{ $stat['uptime'] }}%</p>
                    <p class="text-xs text-[#9CA3AF]">Target ≥99% · {{ $stat['incidents'] }} insiden bulan ini</p>
                    @if($stat['open'])
                    <p class="text-xs text-[#92400E] mt-2 font-semibold">⚠ {{ $stat['open']->description }}</p>
                    @endif
                </div>
                @empty
                <div class="col-span-3 text-center py-10 text-[#9CA3AF]">
                    <p class="text-3xl mb-2">📡</p>
                    <p class="text-sm font-semibold">Belum ada insiden tercatat</p>
                    <p class="text-xs mt-1">Insiden masuk otomatis via webhook dari monitor uptime</p>
                </div>
                @endforelse
            </div>

            <h3 class="text-sm font-bold text-[#0F766E] mb-3">Riwayat Insiden</h3>
            @if($incidents->isEmpty())
            <div class="rc-card text-center py-10 text-[#9CA3AF]">
                <p class="text-sm font-semibold">Belum ada insiden</p>
            </div>
            @else
            <div class="rc-card overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-[#F9FAFB] border-b border-[#E5E7EB]">
                        <tr class="text-xs font-bold text-[#374151]">
                            <th class="text-left px-4 py-3">Waktu</th>
                            <th class="text-left px-4 py-3">Sistem</th>
                            <th class="text-left px-4 py-3">Deskripsi</th>
                            <th class="text-left px-4 py-3">Durasi</th>
                            <th class="text-left px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E5E7EB]">
                        @foreach($incidents as $inc)
                        <tr class="hover:bg-[#F9FAFB]">
                            <td class="px-4 py-3 text-xs">{{ $inc->occurred_at->format('d M Y H:i') }}</td>
                            <td class="px-4 py-3 text-xs">{{ $inc->system }}</td>
                            <td class="px-4 py-3 text-xs">{{ $inc->description }}</td>
                            <td class="px-4 py-3 text-xs">{{ $inc->duration_minutes ? $inc->duration_minutes.' menit' : 'ongoing' }}</td>
                            <td class="px-4 py-3">
                                @if($inc->status==='open') <span class="rc-badge-warning text-[9px]">OPEN</span>
                                @else <span class="rc-badge-success text-[9px]">CLOSED</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>

        {{-- Tab Security --}}
        <div x-show="tab==='security'" x-cloak>
            @if($vulns->isEmpty())
            <div class="rc-card text-center py-16 text-[#9CA3AF]">
                <p class="text-4xl mb-3">🔒</p>
                <p class="text-sm font-semibold text-[#374151]">Tidak ada kerentanan open</p>
                <p class="text-xs mt-1">Lihat detail di menu Security Queue</p>
            </div>
            @else
            <div class="rc-card overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-[#F9FAFB] border-b border-[#E5E7EB]">
                        <tr class="text-xs font-bold text-[#374151]">
                            <th class="text-left px-4 py-3">Temuan</th>
                            <th class="text-left px-4 py-3">Sistem</th>
                            <th class="text-left px-4 py-3">Tingkat</th>
                            <th class="text-left px-4 py-3">Umur</th>
                            <th class="text-left px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E5E7EB]">
                        @foreach($vulns as $v)
                        <tr class="hover:bg-[#F9FAFB]">
                            <td class="px-4 py-3 text-xs font-semibold">{{ $v->title }}</td>
                            <td class="px-4 py-3 text-xs">{{ $v->system }}</td>
                            <td class="px-4 py-3">
                                @if($v->severity==='critical') <span class="rc-badge-danger text-[9px]">KRITIS</span>
                                @elseif($v->severity==='high') <span class="rc-badge-warning text-[9px]">TINGGI</span>
                                @else <span class="rc-badge-neutral text-[9px]">{{ strtoupper($v->severity) }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-xs {{ $v->is_overdue ? 'text-[#DC2626] font-bold' : '' }}">{{ $v->age_days }} hari</td>
                            <td class="px-4 py-3"><span class="rc-badge-warning text-[9px]">{{ strtoupper($v->status) }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>

        {{-- Tab Backup --}}
        <div x-show="tab==='backup'" x-cloak>
            <div class="rc-card text-center py-16 text-[#9CA3AF]">
                <p class="text-3xl mb-2">💾</p>
                <p class="text-sm font-semibold text-[#374151]">Kelola backup di menu Backups</p>
                <a href="{{ route('backups') }}" class="inline-block mt-3 rc-btn-primary text-xs py-2 px-4">Buka Backups →</a>
            </div>
        </div>

    </div>
</x-layouts.app>
