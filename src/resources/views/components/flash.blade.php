@if(session('success'))
<div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3500)"
     class="fixed bottom-5 right-5 z-50 bg-[#ECFDF5] border border-[#16A34A] text-[#166534] text-sm font-semibold px-5 py-3 rounded-xl shadow-lg flex items-center gap-3">
    <span>✓</span> {{ session('success') }}
    <button @click="show=false" class="ml-2 text-[#9CA3AF]">×</button>
</div>
@endif
@if(session('error'))
<div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
     class="fixed bottom-5 right-5 z-50 bg-[#FEF2F2] border border-[#DC2626] text-[#991B1B] text-sm font-semibold px-5 py-3 rounded-xl shadow-lg flex items-center gap-3">
    <span>⚠</span> {{ session('error') }}
    <button @click="show=false" class="ml-2 text-[#9CA3AF]">×</button>
</div>
@endif
