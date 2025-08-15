<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import { ref, watch, reactive } from 'vue';

const props = defineProps({
    productos: Array,
    bodegas: Array,
    filters: Object
});

// --- LÓGICA DE FILTROS ---
const filters = reactive({
    search: props.filters.search || '',
    status: props.filters.status || 'todos',
});

watch(filters, (newFilters) => {
    router.get('/dashboard', newFilters, {
        preserveState: true,
        replace: true,
    });
}, { deep: true });
// --- FIN LÓGICA DE FILTROS ---


const isModalOpen = ref(false);
const isEditing = ref(false);

const form = useForm({
    id: null,
    nombre: '',
    codigo: '',
    existencia: 0,
    id_bodega: '',
    descripcion: '',
    estado: 'pendiente',
});

const openModal = (product = null) => {
    if (product) {
        isEditing.value = true;
        form.id = product.id;
        form.nombre = product.nombre;
        form.existencia = product.existencia;
        form.descripcion = product.descripcion;
        form.estado = product.estado;
    } else {
        isEditing.value = false;
        form.reset();
    }
    isModalOpen.value = true;
};

const closeModal = () => {
    isModalOpen.value = false;
};

const submit = () => {
    if (isEditing.value) {
        form.put(`/productos/${form.id}`, {
            onSuccess: () => closeModal(),
        });
    } else {
        form.post('/productos', {
            onSuccess: () => closeModal(),
        });
    }
};

const deleteProduct = (id) => {
    if (confirm('¿Estás seguro de que deseas eliminar este producto?')) {
        router.delete(`/productos/${id}`);
    }
};
</script>

<template>
    <Head title="Gestión de Productos" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Gestión de productos</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        
                        <div class="mb-4 p-4 bg-gray-100 rounded-lg flex items-center gap-4">
                            <div class="flex-1">
                                <label for="search" class="block text-sm font-medium text-gray-700">Nombre del producto:</label>
                                <input type="text" id="search" v-model="filters.search" placeholder="Buscar..." class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            </div>
                            <div class="flex items-center gap-4 pt-5">
                                <label><input type="radio" v-model="filters.status" value="todos"> Mostrar todos</label>
                                <label><input type="radio" v-model="filters.status" value="activo"> Activos</label>
                                <label><input type="radio" v-model="filters.status" value="inactivo"> Inactivos</label>
                                <label><input type="radio" v-model="filters.status" value="pendiente"> Pendiente</label>
                            </div>
                        </div>

                        <div class="flex justify-end mb-4">
                            <button @click="openModal()" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                Crear Nuevo Producto
                            </button>
                        </div>

                        <table class="min-w-full divide-y divide-gray-200">
                           <thead class="bg-blue-500">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase">Nombre</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase">Código</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase">Existencia</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase">Bodega</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase">Descripción</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase">Estado</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase">Editar</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase">Eliminar</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-if="productos.length === 0">
                                    <td colspan="8" class="text-center py-4">No hay productos que coincidan con la búsqueda.</td>
                                </tr>
                                <tr v-else v-for="producto in productos" :key="producto.id">
                                    <td class="px-6 py-4 whitespace-nowrap">{{ producto.nombre }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ producto.codigo }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ producto.existencia }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ producto.bodega ? producto.bodega.nombre : 'N/A' }}</td>
                                    <td class="px-6 py-4">{{ producto.descripcion }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full"
                                              :class="{
                                                'bg-green-100 text-green-800': producto.estado === 'activo',
                                                'bg-red-100 text-red-800': producto.estado === 'inactivo',
                                                'bg-yellow-100 text-yellow-800': producto.estado === 'pendiente'
                                              }">
                                          {{ producto.estado }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <button @click="openModal(producto)" class="text-indigo-600 hover:text-indigo-900">✏️</button>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <button @click="deleteProduct(producto.id)" class="text-red-600 hover:text-red-900">🗑️</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="isModalOpen" class="fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg shadow-xl p-6 w-full max-w-md">
                <h3 class="text-lg font-bold mb-4">{{ isEditing ? 'Editar Producto' : 'Crear Nuevo Producto' }}</h3>
                <form @submit.prevent="submit">
                    <div>
                        <label>Nombre:</label>
                        <input type="text" v-model="form.nombre" class="w-full border rounded p-2" required>
                    </div>
                    <div v-if="!isEditing" class="mt-4">
                        <label>Código:</label>
                        <input type="text" v-model="form.codigo" class="w-full border rounded p-2" required>
                    </div>
                    <div class="mt-4">
                        <label>Existencia:</label>
                        <input type="number" v-model="form.existencia" class="w-full border rounded p-2" required>
                    </div>
                    <div v-if="!isEditing" class="mt-4">
                        <label>Bodega:</label>
                        <select v-model="form.id_bodega" class="w-full border rounded p-2" required>
                            <option value="" disabled>Seleccione una bodega</option>
                            <option v-for="bodega in bodegas" :key="bodega.id" :value="bodega.id">{{ bodega.nombre }}</option>
                        </select>
                    </div>
                    <div class="mt-4">
                        <label>Descripción:</label>
                        <textarea v-model="form.descripcion" class="w-full border rounded p-2" required></textarea>
                    </div>
                    <div v-if="isEditing" class="mt-4">
                        <label>Estado:</label>
                        <select v-model="form.estado" class="w-full border rounded p-2" required>
                            <option value="activo">Activo</option>
                            <option value="inactivo">Inactivo</option>
                            <option value="pendiente">Pendiente</option>
                        </select>
                    </div>

                    <div class="mt-6 flex justify-end">
                        <button type="button" @click="closeModal" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded mr-2">
                            Cancelar
                        </button>
                        <button type="submit" :disabled="form.processing" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Guardar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>