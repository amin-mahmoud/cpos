<script setup>
import { computed, ref } from 'vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();
const isAdmin = computed(() => page.props.auth?.is_admin ?? false);
const userName = computed(() => page.props.auth?.user?.name ?? 'User');

const now = ref(new Date());
setInterval(() => { now.value = new Date(); }, 1000);

const timeStr = computed(() =>
    now.value.toLocaleTimeString('ar-EG-u-nu-latn', { hour: '2-digit', minute: '2-digit', second: '2-digit' }),
);
const dateStr = computed(() =>
    now.value.toLocaleDateString('ar-EG-u-nu-latn', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }),
);
</script>

<template>
    <div class="flex h-screen flex-col overflow-hidden bg-slate-100 font-sans">
        <!-- Top Bar -->
        <header class="flex h-14 shrink-0 items-center justify-between bg-slate-900 px-5 shadow-lg">
            <!-- Left: Logo + Nav -->
            <div class="flex items-center gap-6">
                <div class="flex items-center gap-2">
                    <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-sky-500 text-white">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <span class="text-sm font-bold tracking-wide text-white">Water POS</span>
                </div>

                <nav class="flex items-center gap-1">
                    <Link
                        :href="route('pos.index')"
                        class="rounded-md px-3 py-1.5 text-xs font-medium transition-colors"
                        :class="route().current('pos.index')
                            ? 'bg-sky-500/20 text-sky-400'
                            : 'text-slate-400 hover:bg-slate-800 hover:text-white'"
                    >
                        البيع
                    </Link>
                    <Link
                        :href="route('orders.index')"
                        class="rounded-md px-3 py-1.5 text-xs font-medium transition-colors"
                        :class="route().current('orders.index')
                            ? 'bg-sky-500/20 text-sky-400'
                            : 'text-slate-400 hover:bg-slate-800 hover:text-white'"
                    >
                        الطلبات
                    </Link>
                    <template v-if="isAdmin">
                        <Link
                            :href="route('admin.products.index')"
                            class="rounded-md px-3 py-1.5 text-xs font-medium transition-colors"
                            :class="(route().current() ?? '').startsWith('admin.products')
                                ? 'bg-sky-500/20 text-sky-400'
                                : 'text-slate-400 hover:bg-slate-800 hover:text-white'"
                        >
                            المنتجات
                        </Link>
                        <Link
                            :href="route('admin.reports.index')"
                            class="rounded-md px-3 py-1.5 text-xs font-medium transition-colors"
                            :class="route().current('admin.reports.index')
                                ? 'bg-sky-500/20 text-sky-400'
                                : 'text-slate-400 hover:bg-slate-800 hover:text-white'"
                        >
                            التقارير
                        </Link>
                    </template>
                </nav>
            </div>

            <!-- Center: Clock -->
            <div class="hidden text-center md:block">
                <p class="text-base font-semibold tabular-nums text-white">{{ timeStr }}</p>
                <p class="text-[10px] text-slate-400">{{ dateStr }}</p>
            </div>

            <!-- Right: User -->
            <div class="flex items-center gap-3">
                <Dropdown align="right" width="48">
                    <template #trigger>
                        <button
                            type="button"
                            class="flex items-center gap-2 rounded-lg bg-slate-800 px-3 py-1.5 text-xs font-medium text-slate-300 transition hover:bg-slate-700 hover:text-white"
                        >
                            <span class="flex h-6 w-6 items-center justify-center rounded-full bg-sky-500 text-white text-xs font-bold">
                                {{ userName.charAt(0).toUpperCase() }}
                            </span>
                            {{ userName }}
                            <svg class="h-3 w-3 text-slate-500" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </template>
                    <template #content>
                        <DropdownLink :href="route('profile.edit')">الملف الشخصي</DropdownLink>
                        <DropdownLink :href="route('logout')" method="post" as="button">تسجيل الخروج</DropdownLink>
                    </template>
                </Dropdown>
            </div>
        </header>

        <!-- Body -->
        <div class="flex min-h-0 flex-1">
            <slot />
        </div>
    </div>
</template>
