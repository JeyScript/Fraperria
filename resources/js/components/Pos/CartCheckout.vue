<script setup>
import { computed } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';

const props = defineProps({
    cart: Array,
    products: Array,
});

const emit = defineEmits(['update-qty', 'remove-item', 'sale-completed']);
const page = usePage();

const form = useForm({
    customer_name: '',
    customer_phone: '',
    delivery_type: 'pickup',
    delivery_address: '',
    delivery_fee: 0,
    payment_method: 'cash',
    items: [],
});

const subtotal = computed(() =>
    props.cart.reduce((sum, item) => sum + item.unit_price * item.quantity, 0)
);

const deliveryFee = computed(() =>
    form.delivery_type === 'delivery' ? Math.max(0, Number(form.delivery_fee || 0)) : 0
);

const total = computed(() => subtotal.value + deliveryFee.value);

const submit = () => {
    if (!props.cart.length) return;

    form.items = props.cart.map((i) => ({
        product_id: i.product_id,
        size: i.size,
        toppings: i.toppings.map((t) => ({ id: t.id })),
        quantity: i.quantity,
    }));

    form.post(route('sales.store'), {
        preserveScroll: true,
        onSuccess: () => {
            const flash = page.props.flash || {};
            emit('sale-completed', {
                ticket: flash.saleTicket || null,
                updatedProducts: flash.updatedProducts || null,
            });
            form.reset('customer_name', 'customer_phone', 'delivery_type', 'delivery_address', 'delivery_fee', 'payment_method', 'items');
        },
    });
};
</script>

<template>
    <aside class="bg-white rounded-2xl p-5 shadow-sm border border-orange-100 space-y-4 h-fit">
        <h2 class="text-lg font-bold border-b pb-2">Venta actual</h2>

        <div v-if="!cart.length" class="text-sm text-gray-400 text-center py-6 border border-dashed rounded-xl">
            Agrega bebidas para iniciar la venta.
        </div>

        <div v-else class="space-y-2 max-h-64 overflow-y-auto">
            <div v-for="(item, idx) in cart" :key="item.uid" class="border rounded-xl p-3 bg-orange-50/40 space-y-1">
                <div class="flex justify-between items-start gap-2">
                    <div>
                        <p class="font-bold text-sm">{{ item.product_name }} <span class="capitalize text-pink-600">({{ item.size }})</span></p>
                        <p v-if="item.toppings.length" class="text-xs text-gray-500">Extras: {{ item.toppings.map(t => t.name).join(', ') }}</p>
                    </div>
                    <button type="button" @click="emit('remove-item', idx)" class="text-xs text-red-600 font-semibold">Quitar</button>
                </div>
                <div class="flex justify-between items-center pt-1">
                    <div class="flex items-center gap-2">
                        <button type="button" @click="emit('update-qty', idx, -1)" class="w-7 h-7 border bg-white rounded-lg font-bold">-</button>
                        <span class="text-sm font-bold w-5 text-center">{{ item.quantity }}</span>
                        <button type="button" @click="emit('update-qty', idx, 1)" class="w-7 h-7 border bg-white rounded-lg font-bold">+</button>
                    </div>
                    <span class="font-bold text-sm">${{ (item.unit_price * item.quantity).toFixed(2) }}</span>
                </div>
            </div>
        </div>

        <form @submit.prevent="submit" class="space-y-3 border-t pt-3">
            <input v-model="form.customer_name" type="text" required placeholder="Nombre del cliente *" class="w-full rounded-xl border-gray-300 text-sm" />
            <input v-model="form.customer_phone" type="text" placeholder="Teléfono (opcional)" class="w-full rounded-xl border-gray-300 text-sm" />

            <div class="grid grid-cols-2 gap-2">
                <select v-model="form.delivery_type" class="rounded-xl border-gray-300 text-sm">
                    <option value="pickup">Recoger en local</option>
                    <option value="delivery">A domicilio</option>
                </select>
                <select v-model="form.payment_method" class="rounded-xl border-gray-300 text-sm">
                    <option value="cash">Efectivo</option>
                    <option value="transfer">Transferencia</option>
                    <option value="card">Tarjeta</option>
                </select>
            </div>

            <div v-if="form.delivery_type === 'delivery'" class="space-y-2 bg-orange-50 p-3 rounded-xl border border-orange-200">
                <textarea v-model="form.delivery_address" rows="2" required placeholder="Dirección de envío *" class="w-full rounded-xl border-gray-300 text-sm"></textarea>
                <input v-model.number="form.delivery_fee" type="number" min="0" step="0.50" placeholder="Costo de envío" class="w-full rounded-xl border-gray-300 text-sm" />
            </div>

            <div class="bg-gray-50 p-3 rounded-xl text-sm space-y-1">
                <div class="flex justify-between"><span>Subtotal:</span><span>${{ subtotal.toFixed(2) }}</span></div>
                <div v-if="form.delivery_type === 'delivery'" class="flex justify-between"><span>Envío:</span><span>${{ deliveryFee.toFixed(2) }}</span></div>
                <div class="flex justify-between font-extrabold text-base border-t pt-1"><span>Total:</span><span>${{ total.toFixed(2) }}</span></div>
            </div>

            <button type="submit" :disabled="form.processing || !cart.length" class="w-full bg-emerald-600 hover:bg-emerald-700 disabled:bg-gray-300 text-white py-3 rounded-xl font-bold">
                {{ form.processing ? 'Guardando...' : `Cobrar • $${total.toFixed(2)}` }}
            </button>
        </form>
    </aside>
</template>