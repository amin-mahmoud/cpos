<script setup>
import CartItem from '@/Components/CartItem.vue';
import { useCart } from '@/composables/useCart';
import { router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const { cart, remove, update } = useCart();

const discount = ref(0);
const processing = ref(false);

const estimatedTotal = computed(() => {
    const sub = cart.value.subtotal;
    const d = Math.min(Math.max(0, discount.value), sub);
    return Math.round((sub - d) * 100) / 100;
});

const discountApplied = computed(() =>
    Math.min(Math.max(0, discount.value), cart.value.subtotal),
);

function pay() {
    processing.value = true;
    const minDelay = new Promise(resolve => setTimeout(resolve, 1200));
    router.post(
        route('orders.store'),
        { payment_method: 'cash', discount: discount.value },
        {
            preserveScroll: true,
            onFinish: () => { minDelay.then(() => { processing.value = false; }); },
        },
    );
}
</script>

<template>
    <!-- Full-screen processing overlay -->
    <Teleport to="body">
        <Transition enter-active-class="transition duration-150" enter-from-class="opacity-0" leave-active-class="transition duration-150" leave-to-class="opacity-0">
            <div v-if="processing" class="fixed inset-0 z-50 flex flex-col items-center justify-center gap-4 bg-slate-900/70 backdrop-blur-sm">
                <svg class="h-12 w-12 animate-spin text-emerald-400" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
                </svg>
                <p class="text-lg font-semibold text-white">جاري معالجة الطلب…</p>
            </div>
        </Transition>
    </Teleport>

    <aside class="flex h-full w-[360px] shrink-0 flex-col border-s border-slate-200 bg-slate-50 shadow-xl">

        <!-- Header -->
        <div class="flex items-center justify-between border-b border-slate-200 bg-white px-5 py-4">
            <div class="flex items-center gap-2">
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-100">
                    <svg class="h-4 w-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-sm font-bold text-slate-800">الطلب الحالي</h2>
                    <p class="text-[10px] text-slate-400">{{ cart.lines.length }} عنصر</p>
                </div>
            </div>
        </div>

        <!-- Items List -->
        <div class="min-h-0 flex-1 overflow-y-auto space-y-2 p-4">
            <div v-if="cart.lines.length === 0" class="flex flex-col items-center justify-center py-16 text-center">
                <div class="mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-200">
                    <svg class="h-7 w-7 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                    </svg>
                </div>
                <p class="text-sm font-medium text-slate-500">الكارت فارغ</p>
                <p class="mt-1 text-xs text-slate-400">اختر منتجاً من القائمة</p>
            </div>

            <CartItem
                v-for="line in cart.lines"
                :key="line.key"
                :line="line"
                @increment="update(line.key, line.quantity + 1)"
                @decrement="line.quantity <= 1 ? remove(line.key) : update(line.key, line.quantity - 1)"
                @remove="remove(line.key)"
            />
        </div>

        <!-- Footer: Totals + Checkout -->
        <div class="border-t border-slate-200 bg-white p-4 space-y-3">
            <!-- Subtotal -->
            <div class="flex items-center justify-between text-sm">
                <span class="text-slate-500">الإجمالي الفرعي</span>
                <span class="font-semibold text-slate-700">{{ cart.subtotal.toFixed(2) }} جنيه</span>
            </div>

            <!-- Discount input -->
            <div class="flex items-center gap-2 rounded-lg bg-amber-50 border border-amber-200 px-3 py-2">
                <svg class="h-4 w-4 shrink-0 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 14.25l6-6m4.5-3.493V21.75l-3.75-1.5-3.75 1.5-3.75-1.5-3.75 1.5V4.757c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0c1.1.128 1.907 1.077 1.907 2.185z" />
                </svg>
                <label for="discount" class="text-xs font-medium text-amber-700 shrink-0">خصم</label>
                <input
                    id="discount"
                    v-model.number="discount"
                    type="number"
                    min="0"
                    step="0.01"
                    class="min-w-0 flex-1 bg-transparent text-sm font-semibold text-amber-800 placeholder-amber-400 outline-none"
                    placeholder="0.00"
                />
                <span class="shrink-0 text-xs text-amber-600">جنيه</span>
            </div>

            <!-- Discount row (only if discount applied) -->
            <div v-if="discountApplied > 0" class="flex items-center justify-between text-sm">
                <span class="text-emerald-600 font-medium">الخصم المطبّق</span>
                <span class="font-semibold text-emerald-600">- {{ discountApplied.toFixed(2) }} جنيه</span>
            </div>

            <!-- Separator -->
            <div class="border-t border-dashed border-slate-200 pt-2">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-semibold text-slate-700">الإجمالي</span>
                    <span class="text-xl font-extrabold text-slate-900">{{ estimatedTotal.toFixed(2) }} <span class="text-sm font-semibold text-slate-500">جنيه</span></span>
                </div>
            </div>

            <!-- Pay Button -->
            <button
                type="button"
                class="relative w-full overflow-hidden rounded-xl py-3.5 text-sm font-bold text-white shadow-lg transition-all duration-200 active:scale-[.98] disabled:cursor-not-allowed disabled:opacity-50"
                :class="cart.lines.length > 0 && !processing
                    ? 'bg-gradient-to-r from-emerald-500 to-green-600 hover:from-emerald-600 hover:to-green-700 shadow-emerald-200'
                    : 'bg-slate-300'"
                :disabled="processing || cart.lines.length === 0"
                @click="pay"
            >
                <span v-if="processing" class="flex items-center justify-center gap-2">
                    <svg class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
                    </svg>
                    جاري المعالجة…
                </span>
                <span v-else class="flex items-center justify-center gap-2">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 21z" />
                    </svg>
                    إتمام الدفع — {{ estimatedTotal.toFixed(2) }} جنيه
                </span>
            </button>
        </div>
    </aside>
</template>
