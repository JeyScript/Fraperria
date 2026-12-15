<script setup>
defineProps({ ticket: Object });
defineEmits(['close']);

const paymentLabels = {
    cash: 'Efectivo',
    transfer: 'Transferencia',
    card: 'Tarjeta',
};

const printTicket = () => {
    window.print();
};

const parseToppings = (toppings) => {
    if (!toppings) return [];
    if (Array.isArray(toppings)) return toppings;
    try {
        return JSON.parse(toppings);
    } catch {
        return [];
    }

};
const formatDate = (dateString) => {
    if (!dateString) return '';
    const date = new Date(dateString);
    return date.toLocaleString('es-MX', {
        dateStyle: 'short',
        timeStyle: 'short',
    });
    };
</script>

<template>
    <div v-if="ticket" class="fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50 print:static print:bg-white print:p-0 print:block">
        <div class="bg-white w-[80mm] max-w-full rounded-2xl p-4 shadow-xl space-y-2.5 print:font-mono text-xs print:w-[80mm] print:rounded-none print:shadow-none print:p-2">
            <div class="text-center border-b pb-2">
                <h3 class="text-xl font-extrabold">Ticket #{{ ticket.id }}</h3>
                <p class="text-xs text-gray-500">Frappes &amp; Chamoyadas</p>
            </div>

            <div class="text-xs text-gray-600 space-y-0.5 border-b border-dashed pb-2 mb-2">
                 <p v-if="ticket.created_at">
                    <strong>Fecha:</strong> {{ formatDate(ticket.created_at) }}
                </p>
                <p>
                    <strong>Vendedor:</strong> {{ ticket.user?.name || 'Mostrador / Sin sesión' }}
                </p>
            </div>

            <div class="text-xs space-y-1">
                <p><strong>Cliente:</strong> {{ ticket.customer_name }}</p>
                <p v-if="ticket.customer_phone"><strong>Tel:</strong> {{ ticket.customer_phone }}</p>
                <p><strong>Entrega:</strong> {{ ticket.delivery_type === 'delivery' ? 'A domicilio' : 'En local' }}</p>
                <p v-if="ticket.delivery_type === 'delivery'" class="bg-orange-50 p-2 rounded-lg border border-orange-200">
                    <strong>Dirección:</strong> {{ ticket.delivery_address }}
                </p>
                <p><strong>Pago:</strong> {{ paymentLabels[ticket.payment_method] || ticket.payment_method }}</p>
            </div>

            <div class="border-t border-b py-2 space-y-1.5 text-xs">
                <div v-for="item in ticket.items" :key="item.id" class="flex justify-between gap-2">
                    <div>
                        <p class="font-semibold">
                            {{ item.quantity }} x {{ item.product?.name }}
                            <span class="capitalize">({{ item.size }})</span>
                        </p>
                        <p v-if="parseToppings(item.toppings).length" class="text-xs text-gray-500">
                            + {{ parseToppings(item.toppings).map(t => t.name).join(', ') }}
                        </p>
                    </div>
                    <span class="font-semibold">${{ Number(item.line_total).toFixed(2) }}</span>
                </div>
            </div>

            <div class="text-xs space-y-1">
                <div class="flex justify-between">
                    <span>Subtotal:</span>
                    <span>${{ Number(ticket.subtotal).toFixed(2) }}</span>
                </div>
                <div v-if="ticket.delivery_type === 'delivery'" class="flex justify-between">
                    <span>Envío:</span>
                    <span>${{ Number(ticket.delivery_fee).toFixed(2) }}</span>
                </div>
                <div class="flex justify-between font-extrabold text-sm border-t pt-1">
                    <span>Total:</span>
                    <span>${{ Number(ticket.total).toFixed(2) }}</span>
                </div>
            </div>


            <div class="flex gap-2 print:hidden">
                <button type="button" @click="printTicket" class="flex-1 bg-gray-900 text-white py-2.5 rounded-xl text-sm font-bold">
                    Imprimir
                </button>
                <button type="button" @click="$emit('close')" class="flex-1 bg-pink-600 text-white py-2.5 rounded-xl text-sm font-bold">
                    Nueva venta
                </button>
            </div>
        </div>
    </div>
</template>
<style>
@media print {
    @page {
        size: 80mm auto;
        margin: 0;
    }

    body {
        margin: 0;
        padding: 0;
        background: #fff !important;
    }
}
</style>