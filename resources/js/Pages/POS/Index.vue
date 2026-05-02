<script setup>
import CartSidebar from '@/Components/CartSidebar.vue';
import ProductCard from '@/Components/ProductCard.vue';
import VariantBuilder from '@/Components/VariantBuilder.vue';
import POSLayout from '@/Layouts/POSLayout.vue';
import { useCart } from '@/composables/useCart';
import { Head } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

defineOptions({ layout: POSLayout });

const props = defineProps({
    products: { type: Array, required: true },
});

const { add } = useCart();
const selectedProduct = ref(null);
const search = ref('');

const filteredProducts = computed(() =>
    props.products.filter(p =>
        p.name.toLowerCase().includes(search.value.toLowerCase()) ||
        p.brand.toLowerCase().includes(search.value.toLowerCase()),
    ),
);

function onVariantChosen({ productId, selectedOptionIds }) {
    add(productId, selectedOptionIds, 1);
    selectedProduct.value = null;
}
</script>

<template>
    <Head title="POS — البيع" />

    <!-- Products Panel -->
    <div class="flex min-h-0 flex-1 flex-col bg-slate-100">
        <!-- Search Bar -->
        <div class="border-b border-slate-200 bg-white px-5 py-3 shadow-sm">
            <div class="relative max-w-sm">
                <svg class="pointer-events-none absolute start-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z" />
                </svg>
                <input
                    v-model="search"
                    type="text"
                    placeholder="بحث عن منتج..."
                    class="w-full rounded-lg border border-slate-200 bg-slate-50 py-2 ps-9 pe-4 text-sm text-slate-700 placeholder-slate-400 outline-none transition focus:border-sky-400 focus:bg-white focus:ring-2 focus:ring-sky-400/20"
                />
            </div>
        </div>

        <!-- Products Grid -->
        <div class="min-h-0 flex-1 overflow-y-auto p-5">
            <p v-if="filteredProducts.length === 0" class="py-16 text-center text-sm text-slate-400">
                لا يوجد منتجات مطابقة.
            </p>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                <ProductCard
                    v-for="p in filteredProducts"
                    :key="p.id"
                    :product="p"
                    @select="selectedProduct = $event"
                    @quick-add="add($event.id, [], 1)"
                />
            </div>
        </div>
    </div>

    <!-- Cart Panel -->
    <CartSidebar />

    <!-- Variant Builder Modal -->
    <VariantBuilder
        :product="selectedProduct"
        @close="selectedProduct = null"
        @selected="onVariantChosen"
    />
</template>
