<script setup>
import POSLayout from '@/Layouts/POSLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineOptions({ layout: POSLayout });

defineProps({
    orders: { type: Object, required: true },
});

const statusColor = {
    completed: 'bg-emerald-100 text-emerald-700',
    pending:   'bg-amber-100 text-amber-700',
};

const statusLabel = {
    completed: 'مكتمل',
    pending:   'معلّق',
};

const paymentLabel = {
    cash:     'نقدي',
    card:     'بطاقة',
    transfer: 'تحويل',
};

function formatDate(iso) {
    if (!iso) return '—';
    return new Date(iso).toLocaleString('ar-EG-u-nu-latn', {
        year: 'numeric', month: 'short', day: 'numeric',
        hour: '2-digit', minute: '2-digit',
    });
}
</script>

<template>
    <Head title="السجل — الطلبات" />

    <div class="flex min-h-0 flex-1 flex-col bg-slate-100">
        <!-- Page header -->
        <div class="border-b border-slate-200 bg-white px-6 py-4 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-lg font-bold text-slate-800">سجل الطلبات</h1>
                    <p class="text-xs text-slate-400">{{ orders.total }} طلب إجمالاً</p>
                </div>
                <Link
                    :href="route('pos.index')"
                    class="flex items-center gap-2 rounded-xl bg-sky-500 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-600"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    طلب جديد
                </Link>
            </div>
        </div>

        <!-- Table -->
        <div class="min-h-0 flex-1 overflow-y-auto p-6">
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead>
                        <tr class="bg-slate-50 text-center">
                            <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">رقم الطلب</th>
                            <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">الكاشير</th>
                            <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">الأصناف</th>
                            <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">الإجمالي</th>
                            <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">الدفع</th>
                            <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">الحالة</th>
                            <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">التاريخ</th>
                            <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <tr v-if="orders.data.length === 0">
                            <td colspan="8" class="py-16 text-center text-sm text-slate-400">لا يوجد طلبات بعد.</td>
                        </tr>
                        <tr
                            v-for="order in orders.data"
                            :key="order.id"
                            class="transition hover:bg-slate-50"
                        >
                            <td class="px-5 py-3.5 text-center">
                                <span class="font-mono text-xs text-slate-500">{{ order.id.slice(0, 8) }}…</span>
                            </td>
                            <td class="px-5 py-3.5 text-center font-medium text-slate-700">{{ order.cashier.name }}</td>
                            <td class="px-5 py-3.5 text-center text-slate-600">{{ order.items_count }} صنف</td>
                            <td class="px-5 py-3.5 text-center">
                                <span class="font-bold text-slate-900">{{ order.total.toFixed(2) }}</span>
                                <span class="text-xs text-slate-400"> جنيه</span>
                                <span v-if="order.discount > 0" class="ms-1 text-xs text-emerald-600">(-{{ order.discount.toFixed(2) }})</span>
                            </td>
                            <td class="px-5 py-3.5 text-center text-slate-600">{{ paymentLabel[order.payment_method] ?? order.payment_method }}</td>
                            <td class="px-5 py-3.5 text-center">
                                <span
                                    class="rounded-full px-2.5 py-0.5 text-xs font-semibold"
                                    :class="statusColor[order.status] ?? 'bg-slate-100 text-slate-500'"
                                >
                                    {{ statusLabel[order.status] ?? order.status }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-center text-xs text-slate-500">{{ formatDate(order.paid_at) }}</td>
                            <td class="px-5 py-3.5 text-center">
                                <Link
                                    :href="route('orders.receipt', order.id)"
                                    class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-sky-400 hover:text-sky-600"
                                >
                                    عرض
                                </Link>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div v-if="orders.last_page > 1" class="mt-5 flex items-center justify-between gap-2">
                <p class="text-xs text-slate-500">
                    صفحة {{ orders.current_page }} من {{ orders.last_page }}
                </p>
                <div class="flex items-center gap-1">
                    <Link
                        v-if="orders.prev_page_url"
                        :href="orders.prev_page_url"
                        class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-sky-400 hover:text-sky-600"
                        preserve-scroll
                    >
                        ← السابق
                    </Link>
                    <template v-for="link in orders.links" :key="link.label">
                        <Link
                            v-if="link.url && !link.label.includes('Previous') && !link.label.includes('Next')"
                            :href="link.url"
                            class="rounded-lg border px-3 py-1.5 text-xs font-semibold transition"
                            :class="link.active
                                ? 'border-sky-500 bg-sky-500 text-white'
                                : 'border-slate-200 bg-white text-slate-600 hover:border-sky-400 hover:text-sky-600'"
                            preserve-scroll
                        >
                            {{ link.label }}
                        </Link>
                    </template>
                    <Link
                        v-if="orders.next_page_url"
                        :href="orders.next_page_url"
                        class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-sky-400 hover:text-sky-600"
                        preserve-scroll
                    >
                        التالي →
                    </Link>
                </div>
            </div>
        </div>
    </div>
</template>
