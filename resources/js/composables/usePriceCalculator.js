import { computed } from 'vue';

export function usePriceCalculator(basePrice, selectedOptions) {
    const computedPrice = computed(() => {
        const base = typeof basePrice === 'object' ? basePrice.value : basePrice;
        const options = typeof selectedOptions === 'object' && 'value' in selectedOptions
            ? selectedOptions.value
            : selectedOptions;

        const modifiers = Object.values(options).reduce((sum, opt) => {
            return sum + (opt ? parseFloat(opt.price_modifier ?? 0) : 0);
        }, 0);

        return Math.round((parseFloat(base) + modifiers) * 100) / 100;
    });

    return { computedPrice };
}
