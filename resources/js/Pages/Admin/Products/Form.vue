<script setup>
import POSLayout from '@/Layouts/POSLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';

defineOptions({ layout: POSLayout });

const props = defineProps({
    product: { type: Object, default: null },
});

const editing = computed(() => props.product !== null);

const form = useForm({
    name: props.product?.name ?? '',
    brand: props.product?.brand ?? '',
    description: props.product?.description ?? '',
    base_price: props.product?.base_price ?? '',
    is_active: props.product?.is_active ?? true,
});

function submit() {
    if (editing.value && props.product) {
        form.patch(route('admin.products.update', props.product.id));
    } else {
        form.post(route('admin.products.store'));
    }
}
</script>

<template>
    <Head :title="editing ? 'تعديل المنتج' : 'منتج جديد'" />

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
                <h1 class="text-lg font-bold text-slate-800">{{ editing ? 'تعديل المنتج' : 'منتج جديد' }}</h1>
            </div>
        </div>

        <div class="min-h-0 flex-1 overflow-y-auto p-6">
            <div class="mx-auto max-w-xl rounded-2xl bg-white p-6 shadow-sm">
                <form class="space-y-5" @submit.prevent="submit">
                    <div>
                        <InputLabel for="name" value="الاسم" />
                        <TextInput id="name" v-model="form.name" class="mt-1 block w-full" required />
                        <InputError class="mt-2" :message="form.errors.name" />
                    </div>
                    <div>
                        <InputLabel for="brand" value="البراند" />
                        <TextInput id="brand" v-model="form.brand" class="mt-1 block w-full" required />
                        <InputError class="mt-2" :message="form.errors.brand" />
                    </div>
                    <div>
                        <InputLabel for="base_price" value="السعر الأساسي (جنيه)" />
                        <TextInput
                            id="base_price"
                            v-model="form.base_price"
                            type="number"
                            step="0.01"
                            min="0"
                            class="mt-1 block w-full"
                            required
                        />
                        <InputError class="mt-2" :message="form.errors.base_price" />
                    </div>
                    <div>
                        <InputLabel for="description" value="الوصف" />
                        <textarea
                            id="description"
                            v-model="form.description"
                            rows="3"
                            class="mt-1 block w-full rounded-xl border-slate-200 shadow-sm focus:border-sky-400 focus:ring-sky-400"
                        />
                        <InputError class="mt-2" :message="form.errors.description" />
                    </div>
                    <div class="flex items-center gap-2">
                        <input id="is_active" v-model="form.is_active" type="checkbox" class="rounded border-slate-300 text-sky-500" />
                        <InputLabel for="is_active" value="نشط" />
                    </div>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="w-full rounded-xl bg-sky-500 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-600 disabled:opacity-50"
                    >
                        {{ form.processing ? 'جاري الحفظ…' : 'حفظ' }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</template>
