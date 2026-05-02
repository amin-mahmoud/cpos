<script setup>
defineProps({
    line: { type: Object, required: true },
});

const emit = defineEmits(['increment', 'decrement', 'remove']);
</script>

<template>
    <div class="flex items-start gap-3 rounded-xl border border-slate-100 bg-white p-3 shadow-sm">
        <!-- Product icon -->
        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-sky-50 text-sky-500">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 3v1.5M9 19.5V21M15 3v1.5M15 19.5V21M3 9h1.5M19.5 9H21M3 15h1.5M19.5 15H21M6.75 4.5h10.5a2.25 2.25 0 0 1 2.25 2.25v10.5a2.25 2.25 0 0 1-2.25 2.25H6.75A2.25 2.25 0 0 1 4.5 17.25V6.75A2.25 2.25 0 0 1 6.75 4.5z" />
            </svg>
        </div>

        <div class="min-w-0 flex-1">
            <p class="truncate text-sm font-semibold text-slate-800">{{ line.product_name }}</p>
            <p class="text-[10px] font-medium text-slate-400">{{ line.product_brand }}</p>
            <ul class="mt-1 flex flex-wrap gap-x-2">
                <li
                    v-for="opt in line.selected_options"
                    :key="opt.id"
                    class="text-[10px] text-slate-500"
                >
                    <span class="text-slate-400">{{ opt.attribute_name }}:</span> {{ opt.label }}
                </li>
            </ul>
            <p class="mt-1.5 text-xs font-bold text-sky-600">
                {{ line.unit_price.toFixed(2) }} جنيه
                <span class="font-normal text-slate-400">× {{ line.quantity }}</span>
            </p>
        </div>

        <!-- Qty controls + remove -->
        <div class="flex shrink-0 flex-col items-end gap-1.5">
            <div class="flex items-center gap-1 rounded-lg border border-slate-200 bg-slate-50 p-0.5">
                <button
                    type="button"
                    class="flex h-6 w-6 items-center justify-center rounded-md text-slate-600 transition hover:bg-white hover:text-slate-900"
                    @click="emit('decrement')"
                >
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14" />
                    </svg>
                </button>
                <span class="w-5 text-center text-xs font-bold tabular-nums text-slate-800">{{ line.quantity }}</span>
                <button
                    type="button"
                    class="flex h-6 w-6 items-center justify-center rounded-md text-slate-600 transition hover:bg-white hover:text-slate-900"
                    @click="emit('increment')"
                >
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                </button>
            </div>
            <button
                type="button"
                class="text-[10px] font-medium text-rose-400 transition hover:text-rose-600"
                @click="emit('remove')"
            >
                حذف
            </button>
        </div>
    </div>
</template>
