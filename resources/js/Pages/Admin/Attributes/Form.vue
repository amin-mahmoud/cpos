<script setup>
import POSLayout from '@/Layouts/POSLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';

defineOptions({ layout: POSLayout });

const props = defineProps({
    product: { type: Object, required: true },
    attributes: { type: Array, required: true },
});

const form = useForm({
    name: '',
    is_required: true,
    options: [{ label: '', price_modifier: 0 }],
});

function addOption() {
    form.options.push({ label: '', price_modifier: 0 });
}

function removeOption(index) {
    form.options.splice(index, 1);
}

function submit() {
    form.post(route('admin.products.attributes.store', props.product.id), {
        onSuccess: () => form.reset(),
    });
}

function destroyAttribute(attributeId) {
    if (confirm('حذف هذه الخاصية؟')) {
        router.delete(route('admin.products.attributes.destroy', [props.product.id, attributeId]));
    }
}
</script>

<template>
    <Head title="الخصائص" />

    <div class="flex min-h-0 flex-1 flex-col bg-slate-100">
        <!-- Page header -->
        <div class="border-b border-slate-200 bg-white px-6 py-4 shadow-sm">
            <div class="flex items-center gap-3">
                <Link
                    :href="route('admin.products.index')"
                    class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-sky-400 hover:text-sky-600"
                >
                    ← رجوع
                </Link>
                <h1 class="text-lg font-bold text-slate-800">خصائص: {{ product.name }}</h1>
            </div>
        </div>

        <div class="min-h-0 flex-1 overflow-y-auto p-6">
            <div class="mx-auto max-w-2xl space-y-6">

                <!-- Existing attributes -->
                <div v-if="attributes.length > 0" class="space-y-3">
                    <h2 class="text-sm font-semibold text-slate-600">الخصائص الحالية</h2>
                    <div
                        v-for="attr in attributes"
                        :key="attr.id"
                        class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm"
                    >
                        <div class="flex items-center justify-between">
                            <p class="font-semibold text-slate-800">{{ attr.name }}</p>
                            <button
                                type="button"
                                class="rounded-lg border border-slate-200 px-3 py-1 text-xs font-semibold text-rose-500 transition hover:border-rose-400 hover:bg-rose-50"
                                @click="destroyAttribute(attr.id)"
                            >
                                حذف
                            </button>
                        </div>
                        <ul class="mt-3 flex flex-wrap gap-2">
                            <li
                                v-for="opt in attr.options"
                                :key="opt.id"
                                class="rounded-full bg-slate-100 px-3 py-1 text-xs text-slate-700"
                            >
                                {{ opt.label }}
                                <span v-if="opt.price_modifier > 0" class="text-emerald-600">(+{{ opt.price_modifier }})</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Add new attribute -->
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="mb-4 text-sm font-semibold text-slate-600">إضافة خاصية جديدة</h2>
                    <form class="space-y-4" @submit.prevent="submit">
                        <div>
                            <InputLabel for="attr-name" value="اسم الخاصية" />
                            <TextInput id="attr-name" v-model="form.name" class="mt-1 block w-full" required />
                            <InputError class="mt-2" :message="form.errors.name" />
                        </div>

                        <div class="flex items-center gap-2">
                            <input id="is_required" v-model="form.is_required" type="checkbox" class="rounded border-slate-300 text-sky-500" />
                            <InputLabel for="is_required" value="مطلوب" />
                        </div>

                        <div class="space-y-2">
                            <p class="text-sm font-medium text-slate-700">الخيارات</p>
                            <div
                                v-for="(opt, index) in form.options"
                                :key="index"
                                class="flex items-center gap-3"
                            >
                                <TextInput
                                    v-model="opt.label"
                                    placeholder="اسم الخيار"
                                    class="flex-1"
                                    required
                                />
                                <input
                                    v-model.number="opt.price_modifier"
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    placeholder="السعر الإضافي"
                                    class="w-32 rounded-xl border-slate-200 shadow-sm focus:border-sky-400 focus:ring-sky-400"
                                />
                                <button
                                    v-if="form.options.length > 1"
                                    type="button"
                                    class="text-sm text-rose-500 hover:underline"
                                    @click="removeOption(index)"
                                >
                                    حذف
                                </button>
                            </div>
                            <InputError :message="form.errors['options']" />
                        </div>

                        <button
                            type="button"
                            class="text-sm text-sky-600 hover:underline"
                            @click="addOption"
                        >
                            + إضافة خيار
                        </button>

                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="w-full rounded-xl bg-sky-500 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-600 disabled:opacity-50"
                        >
                            {{ form.processing ? 'جاري الحفظ…' : 'حفظ الخاصية' }}
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</template>
