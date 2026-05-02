<script setup>
import POSLayout from '@/Layouts/POSLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: POSLayout });

defineProps({
    rows: { type: Array, required: true },
});
</script>

<template>
    <Head title="تقارير المبيعات" />

    <div class="flex min-h-0 flex-1 flex-col bg-slate-100">
        <div class="border-b border-slate-200 bg-white px-6 py-4 shadow-sm">
            <h1 class="text-lg font-bold text-slate-800">تقارير المبيعات اليومية</h1>
        </div>

        <div class="min-h-0 flex-1 overflow-y-auto p-6">
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead>
                        <tr class="bg-slate-50 text-center">
                            <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">التاريخ</th>
                            <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">الطلبات</th>
                            <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">الإيرادات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <tr v-if="rows.length === 0">
                            <td colspan="3" class="py-16 text-center text-sm text-slate-400">لا يوجد مبيعات بعد.</td>
                        </tr>
                        <tr v-for="r in rows" :key="r.date" class="transition hover:bg-slate-50">
                            <td class="px-5 py-3.5 text-center font-medium text-slate-700">{{ r.date }}</td>
                            <td class="px-5 py-3.5 text-center text-slate-600">{{ r.orders_count }}</td>
                            <td class="px-5 py-3.5 text-center">
                                <span class="font-bold text-slate-900">{{ r.revenue.toFixed(2) }}</span>
                                <span class="text-xs text-slate-400"> جنيه</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>
