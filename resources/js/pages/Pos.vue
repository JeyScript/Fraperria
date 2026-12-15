<script setup>
import { ref, computed, watch } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import DrinkModal from '@/components/Pos/DrinkModal.vue';
import CartCheckout from '@/components/Pos/CartCheckout.vue';
import SaleTicket from '@/components/Pos/SaleTicket.vue';

const logout = () => {
    router.post(route('logout'));
};

const props = defineProps({
    products: Array,
    toppings: Array,
});

const productList = ref([...(props.products || [])]);
const category = ref('all');
const activeProduct = ref(null);
const cart = ref([]);
const ticket = ref(null);

watch(
    () => props.products,
    (newProducts) => {
        productList.value = [...(newProducts || [])];
    },
    { immediate: true }
);

const categoryLabels = {
    frappe: 'Frappé',
    chamoyada: 'Chamoyada',
    tostinacho: 'Tostinacho',
    refresco: 'Refresco',
};

const filteredProducts = computed(() =>
    category.value === 'all'
        ? productList.value
        : productList.value.filter((p) => p.category === category.value)
);

const addToCart = (item) => {
    const product = productList.value.find((p) => p.id === item.product_id);
    if (product && item.quantity > product.stock) {
        alert(`Solo hay ${product.stock} disponibles de ${product.name}.`);
        return;
    }
    cart.value.push(item);
    activeProduct.value = null;
};

const updateQty = (index, delta) => {
    const item = cart.value[index];
    if (!item) return;
    const next = item.quantity + delta;
    if (next <= 0) return cart.value.splice(index, 1);

    const product = productList.value.find((p) => p.id === item.product_id);
    if (product && next > product.stock) {
        alert(`Stock máximo: ${product.stock}`);
        return;
    }
    item.quantity = next;
};

const removeItem = (index) => cart.value.splice(index, 1);

const onSaleCompleted = ({ ticket: newTicket, updatedProducts }) => {
    if (newTicket) ticket.value = newTicket;
    if (updatedProducts) productList.value = updatedProducts;
    cart.value = [];
};
</script>

<template>
    <Head title="Frappería" />

    <div class="min-h-screen bg-orange-50 text-gray-800">
        <header class="bg-gradient-to-r from-pink-600 to-orange-500 text-white px-6 py-4 shadow print:hidden">
            <div class="max-w-6xl mx-auto flex flex-wrap justify-between items-center gap-3">
                <div>
                    <h1 class="text-xl font-bold">Frappes & Chamoyadas</h1>
                    <p v-if="$page.props.auth?.user" class="text-xs text-white/85">
                        {{ $page.props.auth.user.name }}
                    </p>
                </div>

                <div v-if="$page.props.auth?.user" class="flex flex-wrap items-center gap-2 sm:gap-3">
                    <template v-if="$page.props.auth.user.role === 'admin'">
                        <Link
                            :href="route('admin.sales')"
                            class="bg-white/20 hover:bg-white/30 px-3 py-1.5 rounded-lg text-sm font-semibold transition"
                        >
                            Ventas
                        </Link>
                        <Link
                            :href="route('admin.products.index')"
                            class="bg-white/20 hover:bg-white/30 px-3 py-1.5 rounded-lg text-sm font-semibold transition"
                        >
                            Productos
                        </Link>
                    </template>

                    <button
                        type="button"
                        @click="logout"
                        class="bg-black/20 hover:bg-black/30 px-3 py-1.5 rounded-lg text-sm font-semibold transition"
                    >
                        Cerrar sesión
                    </button>
                </div>

                <Link
                    v-else
                    :href="route('login')"
                    class="bg-white/20 px-3 py-1.5 rounded-lg text-sm font-semibold"
                >
                    Iniciar sesión
                </Link>
            </div>
        </header>

        <main class="max-w-6xl mx-auto p-4 sm:p-6 grid grid-cols-1 lg:grid-cols-3 gap-6 print:hidden">
            <section class="lg:col-span-2 space-y-4">
                <div class="flex flex-wrap gap-2">
                    <button type="button" @click="category = 'all'" :class="category === 'all' ? 'bg-pink-600 text-white' : 'bg-white'" class="px-4 py-2 rounded-full text-sm font-semibold shadow-sm">Todos</button>
                    <button type="button" @click="category = 'frappe'" :class="category === 'frappe' ? 'bg-pink-600 text-white' : 'bg-white'" class="px-4 py-2 rounded-full text-sm font-semibold shadow-sm">Frappes</button>
                    <button type="button" @click="category = 'chamoyada'" :class="category === 'chamoyada' ? 'bg-orange-500 text-white' : 'bg-white'" class="px-4 py-2 rounded-full text-sm font-semibold shadow-sm">Chamoyadas</button>
                    <button type="button" @click="category = 'tostinacho'" :class="category === 'tostinacho' ? 'bg-amber-600 text-white' : 'bg-white'" class="px-4 py-2 rounded-full text-sm font-semibold shadow-sm">Tostinachos</button>
                    <button type="button" @click="category = 'refresco'" :class="category === 'refresco' ? 'bg-sky-600 text-white' : 'bg-white'" class="px-4 py-2 rounded-full text-sm font-semibold shadow-sm">Refrescos</button>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div
                        v-for="p in filteredProducts"
                        :key="p.id"
                        class="bg-white rounded-2xl p-4 shadow-sm border border-orange-100 flex flex-col justify-between"
                    >
                        <div>
                            <div class="flex justify-between items-center">
                                <span
                                    class="text-xs font-bold uppercase px-2 py-0.5 rounded-full"
                                    :class="p.category === 'frappe' ? 'bg-pink-100 text-pink-700' : 'bg-orange-100 text-orange-700'"
                                >
                                    {{ categoryLabels[p.category] || p.category }}
                                </span>
                                <span
                                    class="text-xs font-semibold px-2 py-0.5 rounded-full"
                                    :class="p.stock > 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-700'"
                                >
                                    Stock: {{ p.stock }}
                                </span>
                            </div>
                            <h2 class="text-lg font-bold mt-2">{{ p.name }}</h2>
                        </div>

                        <div class="mt-4 pt-3 border-t border-orange-100 flex justify-between items-center">
                            <span class="font-bold">Desde ${{ Number(p.price_chico).toFixed(2) }}</span>
                            <button
                                type="button"
                                :disabled="p.stock <= 0"
                                @click="activeProduct = p"
                                :class="p.stock > 0 ? 'bg-pink-600 hover:bg-pink-700 text-white' : 'bg-gray-200 text-gray-400'"
                                class="px-4 py-2 rounded-xl text-sm font-semibold"
                            >
                                {{ p.stock > 0 ? 'Agregar' : 'Agotado' }}
                            </button>
                        </div>
                    </div>
                </div>
            </section>

            <CartCheckout
                :cart="cart"
                :products="productList"
                @update-qty="updateQty"
                @remove-item="removeItem"
                @sale-completed="onSaleCompleted"
            />
        </main>

        <DrinkModal
            :product="activeProduct"
            :toppings="toppings"
            @close="activeProduct = null"
            @add="addToCart"
        />

        <SaleTicket :ticket="ticket" @close="ticket = null" />
    </div>
</template>