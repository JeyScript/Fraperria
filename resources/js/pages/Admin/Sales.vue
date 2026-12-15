<script setup>
import { ref, watch } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import SaleTicket from '@/components/Pos/SaleTicket.vue';

const logout = () => {
    router.post(route('logout'));
};

const props = defineProps({
    sales: Array,
    summary: Object,
    currentPeriod: {
        type: String,
        default: 'all',
    },
    selectedMonth: {
        type: String,
        default: '',
    },
});

const expandedSaleId = ref(null);
const selectedTicket = ref(null);
const monthInput = ref(props.selectedMonth || new Date().toISOString().slice(0, 7));

watch(
    () => props.selectedMonth,
    (val) => {
        if (val) monthInput.value = val;
    }
);

const applyFilters = (newPeriod = props.currentPeriod, newMonth = monthInput.value) => {
    router.get(
        '/admin/sales',
        {
            period: newPeriod,
            month: newMonth,
        },
        {
            preserveState: true,
            preserveScroll: true,
        }
    );
};

const onMonthChange = (e) => {
    monthInput.value = e.target.value;
    applyFilters('month', monthInput.value);
};

const toggleSale = (id) => {
    expandedSaleId.value = expandedSaleId.value === id ? null : id;
};

const formatToppings = (toppings) => {
    if (!toppings) return 'Sin extras';
    const list = Array.isArray(toppings) ? toppings : JSON.parse(toppings);
    if (!list.length) return 'Sin extras';
    return list.map((t) => `${t.name} (+$${Number(t.price || 0).toFixed(2)})`).join(', ');
};
</script>

<template>
    <Head title="Historial de Ventas" />

    <div class="min-h-screen bg-orange-50 text-gray-800">
        <header class="bg-gradient-to-r from-pink-600 to-orange-500 text-white px-6 py-4 shadow print:hidden">
            <div class="max-w-6xl mx-auto flex flex-wrap justify-between items-center gap-3">
                <div>
                    <h1 class="text-xl font-bold">Historial de Ventas</h1>
                    <p class="text-xs text-white/85">
                        {{ $page.props.auth?.user?.name }} · Rol: {{ $page.props.auth?.user?.role }}
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                    <Link
                        :href="route('admin.products.index')"
                        class="bg-white/20 hover:bg-white/30 px-3 py-1.5 rounded-lg text-sm font-semibold transition"
                    >
                        Productos
                    </Link>
                    <Link
                        :href="route('pos.index')"
                        class="bg-white/20 hover:bg-white/30 px-3 py-1.5 rounded-lg text-sm font-semibold transition"
                    >
                        Ir al POS
                    </Link>
                    <button
                        type="button"
                        @click="logout"
                        class="bg-black/20 hover:bg-black/30 px-3 py-1.5 rounded-lg text-sm font-semibold transition"
                    >
                        Cerrar sesión
                    </button>
                </div>
            </div>
        </header>

        <main class="max-w-6xl mx-auto p-4 sm:p-6 space-y-6 print:hidden">
            <!-- Tarjetas de resumen: Día, Semana y Mes -->
            <section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white rounded-2xl p-4 shadow-sm border border-orange-100">
                    <p class="text-xs uppercase font-bold text-gray-500">Hoy</p>
                    <p class="text-2xl font-extrabold text-pink-600 mt-1">
                        ${{ Number(summary?.day?.total || 0).toFixed(2) }}
                    </p>
                    <p class="text-xs text-gray-500 mt-1">{{ summary?.day?.count || 0 }} ventas</p>
                </div>

                <div class="bg-white rounded-2xl p-4 shadow-sm border border-orange-100">
                    <p class="text-xs uppercase font-bold text-gray-500">Esta semana</p>
                    <p class="text-2xl font-extrabold text-orange-600 mt-1">
                        ${{ Number(summary?.week?.total || 0).toFixed(2) }}
                    </p>
                    <p class="text-xs text-gray-500 mt-1">{{ summary?.week?.count || 0 }} ventas</p>
                </div>

                <div class="bg-white rounded-2xl p-4 shadow-sm border border-orange-100">
                    <p class="text-xs uppercase font-bold text-gray-500">Mes {{ monthInput }}</p>
                    <p class="text-2xl font-extrabold text-emerald-700 mt-1">
                        ${{ Number(summary?.month?.total || 0).toFixed(2) }}
                    </p>
                    <p class="text-xs text-gray-500 mt-1">{{ summary?.month?.count || 0 }} ventas</p>
                </div>
            </section>

            <!-- Botones de filtro -->
            <div class="flex flex-wrap gap-2">
                <button
                    type="button"
                    @click="applyFilters('all')"
                    :class="currentPeriod === 'all' ? 'bg-pink-600 text-white' : 'bg-white text-gray-700'"
                    class="px-4 py-2 rounded-full text-sm font-semibold shadow-sm"
                >
                    Todas
                </button>
                <button
                    type="button"
                    @click="applyFilters('day')"
                    :class="currentPeriod === 'day' ? 'bg-pink-600 text-white' : 'bg-white text-gray-700'"
                    class="px-4 py-2 rounded-full text-sm font-semibold shadow-sm"
                >
                    Día
                </button>
                <button
                    type="button"
                    @click="applyFilters('week')"
                    :class="currentPeriod === 'week' ? 'bg-orange-500 text-white' : 'bg-white text-gray-700'"
                    class="px-4 py-2 rounded-full text-sm font-semibold shadow-sm"
                >
                    Semana
                </button>
                <button
                    type="button"
                    @click="applyFilters('month')"
                    :class="currentPeriod === 'month' ? 'bg-emerald-600 text-white' : 'bg-white text-gray-700'"
                    class="px-4 py-2 rounded-full text-sm font-semibold shadow-sm"
                >
                    Mes
                </button>

                <div class="flex items-center gap-2 bg-white px-3 py-1.5 rounded-full shadow-sm border border-orange-100">
                    <label for="filter-month" class="text-xs font-semibold text-gray-600">Elegir mes:</label>
                    <input
                        id="filter-month"
                        type="month"
                        :value="monthInput"
                        @change="onMonthChange"
                        class="text-sm font-semibold text-gray-800 bg-transparent focus:outline-none"
                    >
                </div>
            </div>

            <div v-if="!sales || sales.length === 0" class="bg-white rounded-2xl p-6 text-center text-gray-500 shadow-sm border border-orange-100">
                Aún no hay ventas registradas.
            </div>

            <div
                v-for="sale in sales"
                :key="sale.id"
                class="bg-white rounded-2xl p-4 sm:p-5 shadow-sm border border-orange-100 space-y-3"
            >
                <div class="flex flex-wrap justify-between items-start gap-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-base">Venta #{{ sale.id }}</span>
                            <span class="text-xs uppercase px-2 py-0.5 rounded-full bg-orange-100 text-orange-700 font-semibold">
                                {{ sale.payment_method }}
                            </span>
                            <span class="text-xs uppercase px-2 py-0.5 rounded-full bg-pink-100 text-pink-700 font-semibold">
                                {{ sale.delivery_type }}
                            </span>
                        </div>
                        <p class="text-sm text-gray-700 mt-1">
                            Cliente: <strong>{{ sale.customer_name }}</strong>
                            <span v-if="sale.customer_phone">• Tel: {{ sale.customer_phone }}</span>
                        </p>
                        <p v-if="sale.delivery_type === 'delivery' && sale.delivery_address" class="text-xs text-gray-500">
                            Dirección: {{ sale.delivery_address }}
                        </p>
                    </div>

                    <div class="text-right">
                        <p class="text-xs text-gray-500">
                            Subtotal: ${{ Number(sale.subtotal).toFixed(2) }}
                            <span v-if="Number(sale.delivery_fee) > 0">
                                + Envío: ${{ Number(sale.delivery_fee).toFixed(2) }}
                            </span>
                        </p>
                        <p class="text-lg font-bold text-pink-600">
                            Total: ${{ Number(sale.total).toFixed(2) }}
                        </p>
                        <button
                            type="button"
                            @click="toggleSale(sale.id)"
                            class="mt-1 text-xs font-semibold text-orange-600 underline"
                        >
                            {{ expandedSaleId === sale.id ? 'Ocultar detalle' : `Ver detalle (${sale.items?.length || 0})` }}
                        </button>
                    </div>
                </div>

                <div v-if="expandedSaleId === sale.id" class="border-t border-orange-100 pt-3 overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead>
                            <tr class="text-xs uppercase text-gray-500 border-b">
                                <th class="py-1.5 pr-3">Producto</th>
                                <th class="py-1.5 px-3">Tamaño</th>
                                <th class="py-1.5 px-3">Extras</th>
                                <th class="py-1.5 px-3">Cant.</th>
                                <th class="py-1.5 px-3">P. Unit.</th>
                                <th class="py-1.5 pl-3 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="item in sale.items" :key="item.id" class="border-b last:border-b-0">
                                <td class="py-2 pr-3 font-medium">
                                    {{ item.product?.name || `Producto #${item.product_id}` }}
                                </td>
                                <td class="py-2 px-3 capitalize">{{ item.size }}</td>
                                <td class="py-2 px-3 text-xs text-gray-600">{{ formatToppings(item.toppings) }}</td>
                                <td class="py-2 px-3">{{ item.quantity }}</td>
                                <td class="py-2 px-3">${{ Number(item.unit_price).toFixed(2) }}</td>
                                <td class="py-2 pl-3 text-right font-semibold">${{ Number(item.line_total).toFixed(2) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <button
                    type="button"
                    @click="selectedTicket = sale"
                    class="bg-pink-600 hover:bg-pink-700 text-white px-4 py-2 rounded-xl text-sm font-semibold transition"
                >
                    Ver / Imprimir ticket
                </button>
            </div>
        </main>

        <SaleTicket :ticket="selectedTicket" @close="selectedTicket = null" />
    </div>
</template>