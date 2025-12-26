<script setup>
import { ref, computed, watch, onMounted } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import Modal from '@/Components/Modal.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import DangerButton from '@/Components/DangerButton.vue';
import { ShoppingCartIcon, PlusIcon, MinusIcon, TrashIcon, MagnifyingGlassIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    products: Array,
    categories: Array,
    filters: Object,
});

const search = ref(props.filters?.search || '');
const selectedCategory = ref(props.filters?.category || '');

watch([search, selectedCategory], ([newSearch, newCategory]) => {
    router.get(route('shop.index'), {
        search: newSearch,
        category: newCategory,
    }, {
        preserveState: true,
        replace: true,
        preserveScroll: true,
    });
});

const cart = ref([]);
const isCartOpen = ref(false);

const form = useForm({
    items: [],
});

onMounted(() => {
    const savedCart = localStorage.getItem('shop_cart');
    if (savedCart) {
        cart.value = JSON.parse(savedCart);
    }
});

watch(cart, (newCart) => {
    localStorage.setItem('shop_cart', JSON.stringify(newCart));
}, { deep: true });

const addToCart = (product) => {
    const existingItem = cart.value.find(item => item.id === product.id);
    if (existingItem) {
        if (existingItem.quantity < product.stock) {
            existingItem.quantity++;
        } else {
            alert('Not enough stock!');
        }
    } else {
        cart.value.push({ ...product, quantity: 1 });
    }
};

const removeFromCart = (productId) => {
    cart.value = cart.value.filter(item => item.id !== productId);
};

const updateQuantity = (productId, delta) => {
    const item = cart.value.find(i => i.id === productId);
    if (item) {
        const product = props.products.find(p => p.id === productId);
        // If product is not in current view (pagination?), fallback to item's own data or validation fails backend
        // For now, assuming products are available or we trust local cart for basic UI limit
        // Better: Find product in props.products. If not found, use item.stock (if we stored it)
        
        const maxStock = product ? product.stock : 999; 
        const newQuantity = item.quantity + delta;
        
        if (newQuantity > 0 && newQuantity <= maxStock) {
            item.quantity = newQuantity;
        }
    }
};

const cartTotal = computed(() => {
    return cart.value.reduce((total, item) => total + (item.price * item.quantity), 0);
});

const cartCount = computed(() => {
    return cart.value.reduce((count, item) => count + item.quantity, 0);
});

const formatCurrency = (value) => {
    return new Intl.NumberFormat('en-GB', {
        style: 'currency',
        currency: 'GBP',
    }).format(value);
};

const checkout = () => {
    if (cart.value.length === 0) return;

    form.items = cart.value.map(item => ({
        id: item.id,
        quantity: item.quantity
    }));

    form.post(route('shop.checkout'), {
        onSuccess: () => {
            cart.value = [];
            isCartOpen.value = false;
        },
        onError: () => {
            // Errors are handled by inertia automatically showing them or we can show a toast
            // If backend throws stock error, it will come back here
        }
    });
};
</script>

<template>
    <Head title="Shop" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                    Shop
                </h2>
                <PrimaryButton @click="isCartOpen = true" class="relative">
                    <ShoppingCartIcon class="w-5 h-5 mr-2" />
                    Cart
                    <span v-if="cartCount > 0" class="ml-2 bg-white text-indigo-600 rounded-full px-2 py-0.5 text-xs font-bold">
                        {{ cartCount }}
                    </span>
                </PrimaryButton>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div v-if="$page.props.flash.success" class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded dark:bg-green-900 dark:text-green-300 dark:border-green-700">
                    {{ $page.props.flash.success }}
                </div>
                <div v-if="$page.props.errors.error" class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded dark:bg-red-900 dark:text-red-300 dark:border-red-700">
                    {{ $page.props.errors.error }}
                </div>

                <!-- Filters -->
                <div class="mb-6 flex flex-col sm:flex-row gap-4 bg-white dark:bg-gray-800 p-4 rounded-lg shadow-sm">
                    <!-- Search -->
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <MagnifyingGlassIcon class="h-5 w-5 text-gray-400" />
                        </div>
                        <input 
                            v-model="search"
                            type="text"
                            placeholder="Search products..."
                            class="pl-10 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                        />
                    </div>

                    <!-- Category Filter -->
                    <div class="w-full sm:w-64">
                        <select
                            v-model="selectedCategory"
                            class="block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                        >
                            <option value="">All Categories</option>
                            <option v-for="category in categories" :key="category" :value="category">
                                {{ category }}
                            </option>
                        </select>
                    </div>
                </div>

                <!-- Product Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    <div v-for="product in products" :key="product.id" class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg flex flex-col">
                        <!-- Product Image -->
                        <div class="h-48 w-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center overflow-hidden">
                            <img v-if="product.image" :src="'/storage/' + product.image" :alt="product.name" class="w-full h-full object-cover" />
                            <span v-else class="text-4xl text-gray-400 dark:text-gray-500">📦</span>
                        </div>
                        
                        <div class="p-6 flex-grow flex flex-col">
                            <div class="flex justify-between items-start mb-2">
                                <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">{{ product.name }}</h3>
                                <span class="bg-indigo-100 text-indigo-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-indigo-900 dark:text-indigo-300">
                                    {{ product.category }}
                                </span>
                            </div>
                            
                            <p class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-4">
                                {{ formatCurrency(product.price) }}
                            </p>
                            
                            <div class="mt-auto flex items-center justify-between">
                                <span class="text-sm text-gray-500 dark:text-gray-400">
                                    {{ product.stock }} in stock
                                </span>
                                <PrimaryButton @click="addToCart(product)" :disabled="product.stock <= 0">
                                    {{ product.stock > 0 ? 'Add to Cart' : 'Out of Stock' }}
                                </PrimaryButton>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div v-if="products.length === 0" class="text-center py-12 text-gray-500 dark:text-gray-400">
                    No products available at the moment.
                </div>
            </div>
        </div>

        <!-- Cart Modal -->
        <Modal :show="isCartOpen" @close="isCartOpen = false">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                        Your Cart
                    </h2>
                    <button @click="isCartOpen = false" class="text-gray-400 hover:text-gray-500">
                        <span class="sr-only">Close</span>
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div v-if="cart.length > 0" class="space-y-4 max-h-[60vh] overflow-y-auto pr-2">
                    <div v-for="item in cart" :key="item.id" class="flex items-center justify-between py-4 border-b border-gray-200 dark:border-gray-700">
                        <div class="flex items-center flex-1">
                            <img v-if="item.image" :src="'/storage/' + item.image" class="h-12 w-12 rounded object-cover mr-4" />
                            <div v-else class="h-12 w-12 rounded bg-gray-200 dark:bg-gray-600 flex items-center justify-center text-lg mr-4">📦</div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ item.name }}</h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ formatCurrency(item.price) }}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center space-x-3">
                            <div class="flex items-center border border-gray-300 dark:border-gray-600 rounded-md">
                                <button @click="updateQuantity(item.id, -1)" class="p-1 hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-600 dark:text-gray-400">
                                    <MinusIcon class="w-4 h-4" />
                                </button>
                                <span class="px-2 text-sm text-gray-900 dark:text-gray-100">{{ item.quantity }}</span>
                                <button @click="updateQuantity(item.id, 1)" class="p-1 hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-600 dark:text-gray-400">
                                    <PlusIcon class="w-4 h-4" />
                                </button>
                            </div>
                            
                            <button @click="removeFromCart(item.id)" class="text-red-500 hover:text-red-700">
                                <TrashIcon class="w-5 h-5" />
                            </button>
                        </div>
                    </div>
                </div>
                
                <div v-else class="py-12 text-center text-gray-500 dark:text-gray-400">
                    Your cart is empty.
                </div>

                <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <div class="flex justify-between items-center mb-6">
                        <span class="text-lg font-medium text-gray-900 dark:text-gray-100">Total</span>
                        <span class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ formatCurrency(cartTotal) }}</span>
                    </div>
                    
                    <div class="flex justify-end space-x-3">
                        <SecondaryButton @click="isCartOpen = false">
                            Continue Shopping
                        </SecondaryButton>
                        <PrimaryButton @click="checkout" :disabled="cart.length === 0 || form.processing" :class="{ 'opacity-25': form.processing }">
                            Checkout
                        </PrimaryButton>
                    </div>
                </div>
            </div>
        </Modal>
    </AuthenticatedLayout>
</template>
