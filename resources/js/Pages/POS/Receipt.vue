<script setup>
import POSLayout from '@/Layouts/POSLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { onMounted, onUnmounted } from 'vue';

defineOptions({ layout: POSLayout });

defineProps({
    order: { type: Object, required: true },
});

const statusLabel = { completed: 'مكتمل', pending: 'معلّق' };
const statusColor = { completed: 'bg-emerald-100 text-emerald-700', pending: 'bg-amber-100 text-amber-700' };
const paymentLabel = { cash: 'نقدي', card: 'بطاقة', transfer: 'تحويل' };

function formatDate(iso) {
    if (!iso) return '—';
    return new Date(iso).toLocaleString('ar-EG-u-nu-latn', {
        year: 'numeric', month: 'long', day: 'numeric',
        hour: '2-digit', minute: '2-digit',
    });
}

function print() {
    window.print();
}

function goBack() {
    router.visit(route('pos.index'));
}

function onAfterPrint() {
    goBack();
}

onMounted(() => {
    if (new URLSearchParams(window.location.search).get('print') === '1') {
        window.addEventListener('afterprint', onAfterPrint);
        setTimeout(() => window.print(), 300);
    }
});

onUnmounted(() => {
    window.removeEventListener('afterprint', onAfterPrint);
});

</script>

<template>
    <Head title="إيصال الطلب" />

    <div class="flex min-h-0 flex-1 flex-col overflow-y-auto bg-slate-100 p-6">
        <div class="mx-auto w-full max-w-xl rounded-2xl bg-white p-6 shadow print:shadow-none print:rounded-none print:p-0 print:max-w-full">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-slate-500">رقم الطلب</p>
                        <p class="font-mono text-sm text-slate-700">{{ order.id }}</p>
                    </div>
                    <span
                        class="rounded-full px-3 py-1 text-xs font-semibold"
                        :class="statusColor[order.status] ?? 'bg-slate-100 text-slate-500'"
                    >
                        {{ statusLabel[order.status] ?? order.status }}
                    </span>
                </div>

                <div class="mt-4 text-sm text-slate-500">
                    <span>كاشير: {{ order.cashier.name }}</span>
                    <span class="mx-2">·</span>
                    <span>{{ paymentLabel[order.payment_method] ?? order.payment_method }}</span>
                    <span class="mx-2">·</span>
                    <span>{{ formatDate(order.paid_at) }}</span>
                </div>

                <ul class="mt-6 divide-y divide-slate-100">
                    <li v-for="(item, i) in order.items" :key="i" class="py-3">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="font-medium text-slate-900">
                                    {{ item.product.brand }} — {{ item.product.name }}
                                </p>
                                <ul class="mt-1 space-y-0.5">
                                    <li
                                        v-for="opt in item.options"
                                        :key="opt.label"
                                        class="text-xs text-slate-500"
                                    >
                                        {{ opt.attribute_name }}: {{ opt.label }}
                                        <span v-if="opt.price_modifier > 0">(+{{ opt.price_modifier }})</span>
                                    </li>
                                </ul>
                                <p class="mt-1 text-sm text-slate-500">× {{ item.quantity }}</p>
                            </div>
                            <p class="font-semibold text-slate-900">{{ item.line_total.toFixed(2) }} جنيه</p>
                        </div>
                    </li>
                </ul>

                <div class="mt-6 space-y-1 border-t border-slate-100 pt-4 text-sm">
                    <div class="flex justify-between text-slate-600">
                        <span>الإجمالي الفرعي</span>
                        <span>{{ order.subtotal.toFixed(2) }} جنيه</span>
                    </div>
                    <div v-if="order.discount > 0" class="flex justify-between text-slate-600">
                        <span>الخصم</span>
                        <span>- {{ order.discount.toFixed(2) }} جنيه</span>
                    </div>
                    <div class="flex justify-between text-base font-bold text-slate-900">
                        <span>الإجمالي</span>
                        <span>{{ order.total.toFixed(2) }} جنيه</span>
                    </div>
                </div>

                <!-- Actions — hidden when printing -->
                <div class="mt-6 flex gap-3 print:hidden">
                    <button
                        type="button"
                        class="flex-1 rounded-xl border border-slate-200 py-3 text-sm font-semibold text-slate-600 hover:border-sky-400 hover:text-sky-600 transition"
                        @click="print"
                    >
                        طباعة مجدداً
                    </button>
                    <button
                        type="button"
                        class="flex-1 rounded-xl bg-sky-600 py-3 text-sm font-semibold text-white hover:bg-sky-700 transition"
                        @click="goBack"
                    >
                        بيع جديد
                    </button>
                </div>
            </div>
    </div>
</template>

<style>
@media print {
    /* Hide the POS layout navbar when printing */
    nav, header, aside { display: none !important; }
    body { background: white !important; }
}
</style>
