<x-layouts.app title="Documentation" subtitle="Status dokumentasi sistem utama · diperbarui saat rilis · target 100%">
    <x-slot:headerAction>
        <button class="rc-btn-primary text-xs py-2">+ Tambah dokumen</button>
    </x-slot>

    @php
    $totalSystems = count($systems);
    $updatedCount = 0; // Akan diisi dari DB saat ada rilis terhubung
    @endphp

    {{-- Coverage tiles --}}
    <div class="grid grid-cols-4 gap-4 mb-6">
        <div class="rc-card p-5">
            <p class="text-xs text-[#6B7280] mb-1">Sistem terdaftar</p>
            <p class="text-3xl font-extrabold text-[#0F766E]">{{ $totalSystems }}</p>
            <p class="text-xs text-[#9CA3AF] mt-1">Sistem utama RC3ID</p>
        </div>
        <div class="rc-card p-5">
            <p class="text-xs text-[#6B7280] mb-1">Rilis terhubung</p>
            <p class="text-3xl font-extrabold text-[#0F766E]">{{ $latestReleases->count() }}</p>
            <p class="text-xs text-[#9CA3AF] mt-1">Sudah deploy ke produksi</p>
        </div>
        <div class="rc-card p-5">
            <p class="text-xs text-[#6B7280] mb-1">KPI Dokumentasi</p>
            <p class="text-3xl font-extrabold text-[#9CA3AF]">—</p>
            <p class="text-xs text-[#9CA3AF] mt-1">Tersedia setelah ada rilis</p>
        </div>
        <div class="rc-card p-5">
            <p class="text-xs text-[#6B7280] mb-1">Status</p>
            <p class="text-xl font-extrabold text-[#F59E0B]">Baseline</p>
            <p class="text-xs text-[#9CA3AF] mt-1">Diisi saat rilis pertama</p>
        </div>
    </div>

    {{-- Systems docs table --}}
    <div class="rc-card overflow-hidden mb-5">
        <div class="flex items-center justify-between px-5 py-4 border-b border-[#E5E7EB]">
            <h2 class="text-sm font-bold text-[#0F766E]">Sistem Utama</h2>
            <p class="text-xs text-[#9CA3AF]">Status dokumentasi akan otomatis terupdate saat checklist rilis diisi</p>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-[#F9FAFB] border-b border-[#E5E7EB]">
                <tr class="text-xs font-bold text-[#374151]">
                    <th class="text-left px-4 py-3">Sistem</th>
                    <th class="text-left px-4 py-3">Dokumen yang dibutuhkan</th>
                    <th class="text-left px-4 py-3">Rilis terkait</th>
                    <th class="text-left px-4 py-3">Status</th>
                    <th class="text-left px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E5E7EB]">
                @foreach($systems as $sys)
                @php
                $rel = $latestReleases->get($sys['name'])?->first();
                $hasRelease = $rel && $rel->step_docs_updated;
                @endphp
                <tr class="hover:bg-[#F9FAFB]">
                    <td class="px-4 py-3 text-xs font-semibold text-[#1F2937]">{{ $sys['name'] }}</td>
                    <td class="px-4 py-3 text-xs text-[#374151]">{{ $sys['docs'] }}</td>
                    <td class="px-4 py-3 text-xs text-[#374151]">
                        {{ $rel ? $rel->version . ' · ' . $rel->deployed_at?->format('d M Y') : '—' }}
                    </td>
                    <td class="px-4 py-3">
                        @if($hasRelease)
                            <span class="rc-badge-success text-[9px]">TERKINI ✓</span>
                        @else
                            <span class="rc-badge-neutral text-[9px]">BELUM ADA RILIS</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <button class="text-xs text-[#0F766E] hover:underline">Edit</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="px-5 py-3 bg-[#F9FAFB] border-t border-[#E5E7EB]">
            <p class="text-[10px] text-[#9CA3AF]">Status "TERKINI" otomatis saat checklist rilis → "Update dokumentasi sistem" dicentang</p>
        </div>
    </div>
</x-layouts.app>
