<script setup>
import POSLayout from '@/Layouts/POSLayout.vue';
import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue';
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: POSLayout });

defineProps({
    mustVerifyEmail: Boolean,
    status: String,
});
</script>

<template>
    <Head title="الملف الشخصي" />

    <div class="flex min-h-0 flex-1 flex-col overflow-y-auto bg-slate-100 p-6">
        <div class="mx-auto w-full max-w-2xl space-y-6">
            <h1 class="text-lg font-bold text-slate-800">الملف الشخصي</h1>

            <div class="rounded-2xl bg-white p-6 shadow-sm">
                <UpdateProfileInformationForm
                    :must-verify-email="mustVerifyEmail"
                    :status="status"
                />
            </div>

            <div class="rounded-2xl bg-white p-6 shadow-sm">
                <UpdatePasswordForm />
            </div>

        </div>
    </div>
</template>
