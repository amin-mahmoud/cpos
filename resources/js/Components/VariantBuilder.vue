<script setup>
import { usePriceCalculator } from '@/composables/usePriceCalculator';
import { computed, ref, watch } from 'vue';

const props = defineProps({
    product: { type: Object, default: null },
});

const emit = defineEmits(['close', 'selected']);

const selections = ref({});

watch(() => props.product, () => {
    selections.value = {};
});

const { computedPrice } = usePriceCalculator(
    computed(() => props.product?.base_price ?? 0),
    computed(() => selections.value),
);

const allRequired = computed(() => {
    if (!props.product) return false;
    return props.product.attributes
        .filter(a => a.is_required)
        .every(a => selections.value[a.id]);
});

function selectOption(attributeId, option) {
    selections.value = { ...selections.value, [attributeId]: option };
}

function confirm() {
    const selectedOptionIds = Object.values(selections.value)
        .filter(Boolean)
        .map(o => o.id);

    emit('selected', {
        productId: props.product.id,
        selectedOptionIds,
        unitPrice: computedPrice.value,
    });
}
</script>

<template>
    <Transition
        enter-active-class="transition duration-200 ease-out"
        enter-from-class="opacity-0"
        enter-to-class="opacity-100"
        leave-active-class="transition duration-150 ease-in"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
    >
        <div
            v-if="product"
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4 backdrop-blur-sm"
            role="dialog"
            aria-modal="true"
            @click.self="emit('close')"
        >
            <Transition
                enter-active-class="transition duration-200 ease-out"
                enter-from-class="opacity-0 scale-95"
                enter-to-class="opacity-100 scale-100"
            >
                <div
                    v-if="product"
                    class="flex max-h-[90vh] w-full max-w-lg flex-col overflow-hidden rounded-3xl bg-white shadow-2xl"
                    @click.stop
                >
                    <!-- Modal Header -->
                    <div class="bg-gradient-to-br from-slate-800 to-slate-900 px-6 py-5">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <span class="inline-flex rounded-full bg-white/10 px-2.5 py-0.5 text-[10px] font-semibold uppercase tracking-widest text-slate-300">
                                    {{ product.brand }}
                                </span>
                                <h2 class="mt-1.5 text-xl font-bold text-white">{{ product.name }}</h2>
                                <p v-if="product.description" class="mt-0.5 text-xs text-slate-400 line-clamp-1">{{ product.description }}</p>
                            </div>
                            <button
                                type="button"
                                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-white/10 text-slate-400 transition hover:bg-white/20 hover:text-white"
                                @click="emit('close')"
                            >
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <!-- Live price display -->
                        <div class="mt-4 flex items-end justify-between rounded-2xl bg-white/10 px-4 py-3">
                            <div>
                                <p class="text-[10px] font-medium uppercase tracking-wider text-slate-400">السعر الإجمالي</p>
                                <p class="text-3xl font-extrabold tabular-nums text-white">
                                    {{ computedPrice.toFixed(2) }}
                                    <span class="text-base font-semibold text-slate-300">جنيه</span>
                                </p>
                            </div>
                            <div class="text-right text-xs text-slate-400">
                                <p>أساسي: {{ product.base_price.toFixed(2) }}</p>
                                <p>إضافات: +{{ (computedPrice - product.base_price).toFixed(2) }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Attributes -->
                    <div class="min-h-0 flex-1 overflow-y-auto p-6 space-y-5">
                        <div v-for="attr in product.attributes" :key="attr.id">
                            <div class="mb-3 flex items-center gap-2">
                                <p class="text-sm font-bold text-slate-700">{{ attr.name }}</p>
                                <span v-if="attr.is_required" class="rounded-full bg-rose-50 px-2 py-0.5 text-[10px] font-semibold text-rose-500">مطلوب</span>
                                <span v-if="selections[attr.id]" class="ml-auto text-xs font-medium text-emerald-600">✓ {{ selections[attr.id].label }}</span>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <button
                                    v-for="opt in attr.options"
                                    :key="opt.id"
                                    type="button"
                                    class="group relative rounded-xl border px-4 py-2.5 text-sm font-medium transition-all duration-150"
                                    :class="
                                        selections[attr.id]?.id === opt.id
                                            ? 'border-sky-500 bg-sky-500 text-white shadow-md shadow-sky-200'
                                            : 'border-slate-200 bg-white text-slate-700 hover:border-sky-300 hover:bg-sky-50'
                                    "
                                    @click="selectOption(attr.id, opt)"
                                >
                                    {{ opt.label }}
                                    <span
                                        v-if="opt.price_modifier > 0"
                                        class="ms-1 text-[11px]"
                                        :class="selections[attr.id]?.id === opt.id ? 'text-sky-100' : 'text-slate-400'"
                                    >
                                        +{{ opt.price_modifier }}
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="border-t border-slate-100 bg-slate-50 px-6 py-4 flex items-center justify-between gap-4">
                        <button
                            type="button"
                            class="rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-100"
                            @click="emit('close')"
                        >
                            إلغاء
                        </button>
                        <button
                            type="button"
                            class="flex flex-1 items-center justify-center gap-2 rounded-xl py-2.5 text-sm font-bold text-white shadow-lg transition-all duration-150 active:scale-[.98] disabled:cursor-not-allowed disabled:opacity-50"
                            :class="allRequired
                                ? 'bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-600 hover:to-blue-700 shadow-sky-200'
                                : 'bg-slate-300'"
                            :disabled="!allRequired"
                            @click="confirm"
                        >
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                            </svg>
                            إضافة للطلب — {{ computedPrice.toFixed(2) }} جنيه
                        </button>
                    </div>
                </div>
            </Transition>
        </div>
    </Transition>
</template>
