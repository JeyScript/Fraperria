<script setup>
import {ref, computed, watch} from 'vue';
const props = defineProps({
    product: Object,
    toppings: Array, 
});

const emit = defineEmits(['close', 'add']);

const size = ref('mediano');
const selectedToppings = ref([]);
const quantity = ref(1);

watch(() => props.product, (newProduct) => {
    if(newProduct) {
        size.value = 'mediano';
        selectedToppings.value = [];
        quantity.value = 1;
    }
});

    const unitPrice = computed(() => {
        if (!props.product) return 0;
        const base = Number(props.product[`price_${size.value}`] || 0);
        const extras = selectedToppings.value.reduce((sum, t) => sum + Number(t.price || 0), 0);
        return base + extras;
    });

    const lineTotal = computed(() => unitPrice.value * Number(quantity.value || 1));

    const confirmAdd = () => {
        emit('add', {
            uid: `${Date.now()}-${Math.random().toString(36).slice(2,6)}`,
            product_id: props.product.id,
            product_name: props.product.name,
            size: size.value,
            toppings: selectedToppings.value.map((t) => ({id: t.id, name: t.name, price:Number(t.price) })),
            unit_price: unitPrice.value,
            quantity: Number(quantity.value || 1),
        });
    };
</script>

<template>
    <div v-if="product" class="fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50">
        <div class="bg-white w-full max-w-md rounded-2xl p-5 shadow-xl space-y-4">
            <div class="flex justify-between items-center border-b pb-3">
                <div>
                    <h3 class="text-lg font-bold">{{ product.name }}</h3>
                    <p class="text-xs text-gray-500">Stock:{{ product.stock }}</p>
                </div>
                <button type="button" @click="emit('close')" class="text-2xl text-gray-400">&times;</button>
            </div>

            <div class="grid grid-cols-3 gap-2">
                <button v-for="s in ['chico', 'mediano', 'grande']" :key="s" type="button" @click="size = s"
                :class="size === s ? 'border-pink-600 bg-pink-50 text-pink-700' : 'border-gray-200'"
                class="border-2 rounded-xl py-2 text-center capitalize text-sm font-semibold">
                    {{ s }}
                    <span class="block text-xs font-normal">${{ Number(product[`price_${s}`]).toFixed(2) }}</span>
                </button>
            </div>

            <div class="space-y-1.5 max-h-36 overflow-y-auto">
                <p class="text-xs font-bold uppercase text-gray-600">Extras</p>
                <label v-for="t in toppings" :key="t.id" class="flex items-center justify-between border rounded-xl px-3 py-2 text-sm cursor-pointer">
                    <span class="flex items-center gap-2">
                        <input type="checkbox" :value="t" v-model="selectedToppings" class="rounded text-pink-600"/>
                        {{ t.name }}
                    </span>
                    <span>+${{ Number(t.price).toFixed(2) }}</span>
                </label>
            </div>

            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase text-gray-600">Cantidad</span>
                <div class="flex items-center gap-2">
                    <button type="button" @click="quantity = Math.max(1, quantity - 1)" class="w-8 h-8 border rounded-lg font-bold">-</button>
                    <span class="font-bold w-6 text-center">{{ quantity }}</span>
                    <button type="button" @click="quantity = Math.min(product.stock, quantity + 1)" class="w-8 h-8 border rounded-lg font-bold">+</button>
                </div>
            </div>

            <button type="button" @click="confirmAdd" class="w-full bg-pink-600 text-white py3 rounded-xl font-bold">
                Agregar • ${{ lineTotal.toFixed(2) }}
            </button>
        </div>
    </div>
</template>