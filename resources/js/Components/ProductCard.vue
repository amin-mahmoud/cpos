<script setup>
const props = defineProps({
    product: { type: Object, required: true },
});

const emit = defineEmits(['select', 'quick-add']);
</script>

<template>
    <div
        class="group relative flex w-full flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:border-sky-400 hover:shadow-md active:translate-y-0"
    >
        <!-- Color accent strip -->
        <div class="h-1.5 w-full bg-gradient-to-r from-sky-400 to-blue-500 transition-all group-hover:from-sky-500 group-hover:to-blue-600" />

        <div class="flex flex-1 flex-col p-4">
            <!-- Brand badge -->
            <span class="mb-2 inline-flex w-fit rounded-full bg-slate-100 px-2.5 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-slate-500 group-hover:bg-sky-50 group-hover:text-sky-600 transition-colors">
                {{ product.brand }}
            </span>

            <!-- Name -->
            <span class="text-base font-bold leading-snug text-slate-800">{{ product.name }}</span>

            <!-- Description -->
            <span v-if="product.description" class="mt-1 line-clamp-1 text-xs text-slate-400">
                {{ product.description }}
            </span>

            <div class="mt-auto pt-4">
                <div class="flex items-end justify-between mb-3">
                    <div>
                        <p class="text-[10px] font-medium uppercase tracking-wide text-slate-400">يبدأ من</p>
                        <p class="text-xl font-extrabold text-slate-900">
                            {{ product.base_price.toFixed(2) }}
                            <span class="text-sm font-semibold text-slate-500">جنيه</span>
                        </p>
                    </div>
                </div>

                <!-- Action buttons -->
                <div class="flex gap-2">
                    <button
                        type="button"
                        class="flex flex-1 items-center justify-center gap-1.5 rounded-xl bg-sky-500 px-3 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-sky-600 active:scale-95"
                        @click="emit('quick-add', props.product)"
                    >
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                        إضافة
                    </button>
                    <button
                        type="button"
                        class="flex items-center justify-center gap-1 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-600 transition hover:border-sky-400 hover:bg-sky-50 hover:text-sky-600 active:scale-95"
                        @click="emit('select', props.product)"
                    >
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        تخصيص
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
