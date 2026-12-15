<script setup>
import { ref } from 'vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';

defineProps({
    products: Array,
    toppings: Array,
});

const logout = () => {
    router.post(route('logout'));
};

const editingProduct = ref(null);

const createForm = useForm({
    name: '',
    category: 'frappe',
    price_chico: 0,
    price_mediano: 0,
    price_grande: 0,
    stock: 10,
    available: true,
});

const editForm = useForm({
    name: '',
    category: 'frappe',
    price_chico: 0,
    price_mediano: 0,
    price_grande: 0,
    stock: 0,
    available: true,
});

const toppingForm = useForm({
    name: '',
    price: 0,
    stock: 20,
});

const openEditModal = (product) => {
    editingProduct.value = product;
    editForm.name = product.name;
    editForm.category = product.category;
    editForm.price_chico = product.price_chico;
    editForm.price_mediano = product.price_mediano;
    editForm.price_grande = product.price_grande;
    editForm.stock = product.stock;
    editForm.available = Boolean(product.available);
    editForm.clearErrors();
};

const closeEditModal = () => {
    editingProduct.value = null;
    editForm.reset();
    editForm.clearErrors();
};

const createProduct = () => {
    createForm.post(route('admin.products.store'), {
        onSuccess: () => {
            createForm.reset();
            createForm.category = 'frappe';
            createForm.available = true;
        },
    });
};

const updateProduct = () => {
    if (!editingProduct.value) return;
    editForm.put(route('admin.products.update', editingProduct.value.id), {
        onSuccess: () => closeEditModal(),
    });
};

const deleteProduct = (id) => {
    if (!confirm('¿Eliminar este producto?')) return;
    router.delete(route('admin.products.destroy', id));
};

const saveTopping = () => {
    toppingForm.post(route('admin.toppings.store'), {
        onSuccess: () => toppingForm.reset(),
    });
};

const deleteTopping = (id) => {
    if (!confirm('¿Eliminar este extra?')) return;
    router.delete(route('admin.toppings.destroy', id));
};
</script>

<template>
    <Head title="Administrar Menú y Stock" />

    <div class="min-h-screen bg-orange-50 text-gray-800">
        <header class="bg-gradient-to-r from-pink-600 to-orange-500 text-white px-6 py-4 shadow print:hidden">
            <div class="max-w-6xl mx-auto flex flex-wrap justify-between items-center gap-3">
                <div>
                    <h1 class="text-xl font-bold">Administración de Menú y Extras</h1>
                    <p class="text-xs text-white/85">
                        {{ $page.props.auth?.user?.name }} · Rol: {{ $page.props.auth?.user?.role }}
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                    <Link
                        :href="route('admin.sales')"
                        class="bg-white/20 hover:bg-white/30 px-3 py-1.5 rounded-lg text-sm font-semibold transition"
                    >
                        Ventas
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

        <main class="max-w-6xl mx-auto p-4 sm:p-6 grid grid-cols-1 lg:grid-cols-3 gap-6">
            <form @submit.prevent="createProduct" class="bg-white p-5 rounded-2xl shadow-sm border border-orange-100 space-y-3 h-fit">
                <h2 class="font-bold text-lg">Nuevo producto</h2>

                <input v-model="createForm.name" type="text" required placeholder="Nombre (ej. Frappé Moka)" class="w-full rounded-xl border-gray-300 text-sm" />

                <select v-model="createForm.category" class="w-full rounded-xl border-gray-300 text-sm">
                    <option value="frappe">Frappe</option>
                    <option value="chamoyada">Chamoyada</option>
                    <option value="tostinacho">Tostinacho</option>
                    <option value="refresco">Refresco</option>
                </select>

                <div class="grid grid-cols-3 gap-2">
                    <div>
                        <label class="text-xs text-gray-500">Chico</label>
                        <input v-model.number="createForm.price_chico" type="number" step="0.50" min="0" required class="w-full rounded-xl border-gray-300 text-sm" />
                    </div>
                    <div>
                        <label class="text-xs text-gray-500">Mediano</label>
                        <input v-model.number="createForm.price_mediano" type="number" step="0.50" min="0" required class="w-full rounded-xl border-gray-300 text-sm" />
                    </div>
                    <div>
                        <label class="text-xs text-gray-500">Grande</label>
                        <input v-model.number="createForm.price_grande" type="number" step="0.50" min="0" required class="w-full rounded-xl border-gray-300 text-sm" />
                    </div>
                </div>

                <div class="flex items-center justify-between gap-3">
                    <div class="flex-1">
                        <label class="text-xs text-gray-500">Stock inicial</label>
                        <input v-model.number="createForm.stock" type="number" min="0" required class="w-full rounded-xl border-gray-300 text-sm" />
                    </div>
                    <label class="flex items-center gap-2 text-sm pt-4">
                        <input type="checkbox" v-model="createForm.available" class="rounded text-pink-600" />
                        Activo
                    </label>
                </div>

                <div class="flex gap-2 pt-2">
                    <button type="submit" :disabled="createForm.processing" class="flex-1 bg-pink-600 hover:bg-pink-700 text-white py-2.5 rounded-xl text-sm font-bold transition">
                        Agregar producto
                    </button>
                </div>
            </form>

            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white p-5 rounded-2xl shadow-sm border border-orange-100 overflow-x-auto">
                    <h2 class="font-bold text-lg mb-3">Productos</h2>
                    <table class="w-full text-sm text-left">
                        <thead class="border-b text-xs uppercase text-gray-500">
                            <tr>
                                <th class="py-2">Nombre</th>
                                <th class="py-2">Categoría</th>
                                <th class="py-2">Precios (C/M/G)</th>
                                <th class="py-2">Stock</th>
                                <th class="py-2 text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            <tr v-for="p in products" :key="p.id">
                                <td class="py-2 font-semibold">{{ p.name }}</td>
                                <td class="py-2 capitalize">{{ p.category }}</td>
                                <td class="py-2">${{ p.price_chico }} / ${{ p.price_mediano }} / ${{ p.price_grande }}</td>
                                <td class="py-2 font-bold">{{ p.stock }}</td>
                                <td class="py-2 text-right space-x-2">
                                    <button type="button" @click="openEditModal(p)" class="text-yellow-600 font-semibold hover:underline">Editar</button>
                                    <button type="button" @click="deleteProduct(p.id)" class="text-red-600 font-semibold hover:underline">Borrar</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="bg-white p-5 rounded-2xl shadow-sm border border-orange-100 space-y-3">
                    <h2 class="font-bold text-lg">Extras / Toppings</h2>

                    <form @submit.prevent="saveTopping" class="flex flex-wrap gap-2">
                        <input v-model="toppingForm.name" type="text" required placeholder="Nombre del extra" class="flex-1 min-w-40 rounded-xl border-gray-300 text-sm" />
                        <input v-model.number="toppingForm.price" type="number" step="0.50" min="0" required placeholder="Precio" class="w-24 rounded-xl border-gray-300 text-sm" />
                        <input v-model.number="toppingForm.stock" type="number" min="0" required placeholder="Stock" class="w-24 rounded-xl border-gray-300 text-sm" />
                        <button type="submit" :disabled="toppingForm.processing" class="bg-pink-600 hover:bg-pink-700 text-white px-4 py-2 rounded-xl text-sm font-bold transition">
                            + Extra
                        </button>
                    </form>

                    <div class="divide-y text-sm">
                        <div v-for="t in toppings" :key="t.id" class="py-2 flex justify-between items-center">
                            <span><strong>{{ t.name }}</strong> (+${{ Number(t.price).toFixed(2) }}) — Stock: {{ t.stock }}</span>
                            <button type="button" @click="deleteTopping(t.id)" class="text-red-600 text-xs font-semibold hover:underline">Borrar</button>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Modal de edición de producto -->
        <div
            v-if="editingProduct"
            @click.self="closeEditModal"
            class="fixed inset-0 z-50 bg-black/50 flex items-center justify-center p-4"
        >
            <form @submit.prevent="updateProduct" class="bg-white w-full max-w-md p-5 rounded-2xl shadow-xl border border-orange-100 space-y-3">
                <div class="flex items-center justify-between">
                    <h2 class="font-bold text-lg">Editar producto</h2>
                    <button type="button" @click="closeEditModal" class="text-gray-400 hover:text-gray-600 text-lg font-bold leading-none">
                        &times;
                    </button>
                </div>

                <div>
                    <label class="text-xs text-gray-500">Nombre</label>
                    <input v-model="editForm.name" type="text" required class="w-full rounded-xl border-gray-300 text-sm mt-1" />
                </div>

                <div>
                    <label class="text-xs text-gray-500">Categoría</label>
                    <select v-model="editForm.category" class="w-full rounded-xl border-gray-300 text-sm mt-1">
                        <option value="frappe">Frappe</option>
                        <option value="chamoyada">Chamoyada</option>
                        <option value="tostinacho">Tostinacho</option>
                        <option value="refresco">Refresco</option>
                    </select>
                </div>

                <div class="grid grid-cols-3 gap-2">
                    <div>
                        <label class="text-xs text-gray-500">Chico</label>
                        <input v-model.number="editForm.price_chico" type="number" step="0.50" min="0" required class="w-full rounded-xl border-gray-300 text-sm mt-1" />
                    </div>
                    <div>
                        <label class="text-xs text-gray-500">Mediano</label>
                        <input v-model.number="editForm.price_mediano" type="number" step="0.50" min="0" required class="w-full rounded-xl border-gray-300 text-sm mt-1" />
                    </div>
                    <div>
                        <label class="text-xs text-gray-500">Grande</label>
                        <input v-model.number="editForm.price_grande" type="number" step="0.50" min="0" required class="w-full rounded-xl border-gray-300 text-sm mt-1" />
                    </div>
                </div>

                <div class="flex items-center justify-between gap-3">
                    <div class="flex-1">
                        <label class="text-xs text-gray-500">Stock</label>
                        <input v-model.number="editForm.stock" type="number" min="0" required class="w-full rounded-xl border-gray-300 text-sm mt-1" />
                    </div>
                    <label class="flex items-center gap-2 text-sm pt-5">
                        <input type="checkbox" v-model="editForm.available" class="rounded text-pink-600" />
                        Activo
                    </label>
                </div>

                <div class="flex gap-2 pt-2">
                    <button type="submit" :disabled="editForm.processing" class="flex-1 bg-pink-600 hover:bg-pink-700 text-white py-2.5 rounded-xl text-sm font-bold transition">
                        Guardar cambios
                    </button>
                    <button type="button" @click="closeEditModal" class="px-4 py-2.5 rounded-xl border border-gray-300 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                        Cancelar
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>