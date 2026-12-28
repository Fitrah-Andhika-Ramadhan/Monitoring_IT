@props(['name', 'title' => ''])

<div x-data="{ open: false }"
     x-on:open-modal-{{ $name }}.window="open = true"
     x-on:close-modal-{{ $name }}.window="open = false"
     x-show="open"
     x-cloak
     class="fixed inset-0 z-50 flex items-center justify-center p-4">
    <!-- Backdrop -->
    <div class="absolute inset-0 bg-black/40" @click="open = false"></div>
    <!-- Panel -->
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto"
         @click.stop x-transition>
        <div class="flex items-center justify-between px-6 py-4 border-b border-[#E5E7EB]">
            <h2 class="text-sm font-bold text-[#1F2937]">{{ $title }}</h2>
            <button @click="open = false" class="text-[#9CA3AF] hover:text-[#374151] text-xl leading-none">×</button>
        </div>
        <div class="px-6 py-5">{{ $slot }}</div>
    </div>
</div>
