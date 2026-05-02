import { router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

export function useCart() {
    const page = usePage();

    const cart = computed(
        () => page.props.cart ?? { lines: [], subtotal: 0 },
    );

    function add(productId, selectedOptionIds, quantity = 1) {
        router.post(
            route('cart.add'),
            { product_id: productId, selected_option_ids: selectedOptionIds, quantity },
            { preserveScroll: true },
        );
    }

    function remove(key) {
        router.post(route('cart.remove'), { key }, { preserveScroll: true });
    }

    function update(key, quantity) {
        router.post(route('cart.update'), { key, quantity }, { preserveScroll: true });
    }

    return { cart, add, remove, update };
}
