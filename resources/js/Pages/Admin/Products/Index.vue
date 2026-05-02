<script setup>
import POSLayout from '@/Layouts/POSLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';

defineOptions({ layout: POSLayout });

defineProps({
    products: { type: Array, required: true },
});

function destroy(id) {
    if (confirm('أرشفة هذا المنتج؟')) {
        router.delete(route('admin.products.destroy', id));
    }
}
</script>

<template>
    <Head title="المنتجات" />

    <div class="flex min-h-0 flex-1 flex-col bg-slate-100">
        <!-- Page header -->
        <div class="border-b border-slate-200 bg-white px-6 py-4 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-lg font-bold text-slate-800">المنتجات</h1>
                    <p class="text-xs text-slate-400">{{ products.length }} منتج</p>
                </div>
                <Link
                    :href="route('admin.products.create')"
                    class="rounded-xl bg-sky-500 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-600"
                >
                    + منتج جديد
                </Link>
            </div>
        </div>

        <!-- Table -->
        <div class="min-h-0 flex-1 overflow-y-auto p-6">
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead>
                        <tr class="bg-slate-50 text-center">
                            <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">الاسم</th>
                            <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">البراند</th>
                            <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">السعر الأساسي</th>
                            <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">نشط</th>
                            <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">الخصائص</th>
                            <th class="px-5 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <tr v-if="products.length === 0">
                            <td colspan="6" class="py-16 text-center text-sm text-slate-400">لا يوجد منتجات بعد.</td>
                        </tr>
                        <tr v-for="p in products" :key="p.id" class="transition hover:bg-slate-50">
                            <td class="px-5 py-3.5 text-center font-medium text-slate-800">{{ p.name }}</td>
                            <td class="px-5 py-3.5 text-center text-slate-600">{{ p.brand }}</td>
                            <td class="px-5 py-3.5 text-center">
                                <span class="font-bold text-slate-900">{{ p.base_price.toFixed(2) }}</span>
                                <span class="text-xs text-slate-400"> جنيه</span>
                            </td>
                            <td class="px-5 py-3.5 text-center">
                                <span
                                    class="rounded-full px-2.5 py-0.5 text-xs font-semibold"
                                    :class="p.is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500'"
                                >
                                    {{ p.is_active ? 'نشط' : 'غير نشط' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-center text-slate-600">{{ p.attributes_count }}</td>
                            <td class="px-5 py-3.5 text-center">
                                <div class="flex items-center justify-center gap-3">
                                    <Link
                                        :href="route('admin.products.attributes.index', p.id)"
                                        class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-sky-400 hover:text-sky-600"
                                    >
                                        الخصائص
                                    </Link>
                                    <Link
                                        :href="route('admin.products.edit', p.id)"
                                        class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-sky-400 hover:text-sky-600"
                                    >
                                        تعديل
                                    </Link>
                                    <button
                                        type="button"
                                        class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-rose-500 transition hover:border-rose-400 hover:bg-rose-50"
                                        @click="destroy(p.id)"
                                    >
                                        حذف
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>
