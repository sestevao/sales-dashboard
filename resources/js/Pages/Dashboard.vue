<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { 
    CurrencyPoundIcon, 
    ShoppingBagIcon, 
    ArrowTrendingUpIcon,
    PencilIcon,
    TrashIcon,
    ArrowDownTrayIcon,
    MapIcon,
    UserGroupIcon,
    TagIcon
} from '@heroicons/vue/24/outline';
import Modal from '@/Components/Modal.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import DangerButton from '@/Components/DangerButton.vue';
import InputError from '@/Components/InputError.vue';
import SalesMap from '@/Components/SalesMap.vue';

// Chart.js imports
import {
  Chart as ChartJS,
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement,
  BarElement,
  Title,
  Tooltip,
  Legend,
  ArcElement
} from 'chart.js';
import { Line, Bar } from 'vue-chartjs';

ChartJS.register(
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement,
  BarElement,
  Title,
  Tooltip,
  Legend,
  ArcElement
);

const props = defineProps({
    stats: Object,
    salesByRegion: Array,
    recentSales: Array,
    salesTrend: Array,
    visitorInsights: Object,
    revenueData: Object,
    customerSatisfaction: Object,
    targetVsReality: Object,
    topProducts: Array,
    volumeVsService: Object,
});

// Chart Data Configurations

// Visitor Insights Chart
const visitorInsightsData = computed(() => ({
    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
    datasets: [
        {
            label: 'Loyal Customers',
            backgroundColor: '#a700ff',
            borderColor: '#a700ff',
            data: props.visitorInsights?.loyal_customers || [],
            tension: 0.4
        },
        {
            label: 'New Customers',
            backgroundColor: '#ef4444',
            borderColor: '#ef4444',
            data: props.visitorInsights?.new_customers || [],
            tension: 0.4
        },
        {
            label: 'Unique Customers',
            backgroundColor: '#3b82f6',
            borderColor: '#3b82f6',
            data: props.visitorInsights?.unique_customers || [],
            tension: 0.4
        }
    ]
}));

// Total Revenue Chart
const revenueChartData = computed(() => ({
    labels: props.revenueData?.days || [],
    datasets: [
        {
            label: 'Online Sales',
            backgroundColor: '#0ea5e9',
            data: props.revenueData?.online || [],
            borderRadius: 4
        },
        {
            label: 'Offline Sales',
            backgroundColor: '#eab308',
            data: props.revenueData?.offline || [],
            borderRadius: 4
        }
    ]
}));

// Customer Satisfaction Chart
const satisfactionChartData = computed(() => ({
    labels: ['Last Month', 'This Month'],
    datasets: [
        {
            label: 'Satisfaction',
            backgroundColor: ['#9ca3af', '#3b82f6'],
            data: [
                props.customerSatisfaction?.last_month[1] || 0, 
                props.customerSatisfaction?.current_month[1] || 0
            ],
            borderRadius: 4,
            barThickness: 20
        }
    ]
}));

// Target vs Reality Chart
const targetRealityData = computed(() => ({
    labels: props.targetVsReality?.months || [],
    datasets: [
        {
            label: 'Reality Sales',
            backgroundColor: '#22c55e',
            data: props.targetVsReality?.reality || [],
            borderRadius: 4,
            barThickness: 10
        },
        {
            label: 'Target Sales',
            backgroundColor: '#fbbf24',
            data: props.targetVsReality?.target || [],
            borderRadius: 4,
            barThickness: 10
        }
    ]
}));

// Volume vs Service Level
const volumeServiceData = computed(() => ({
    labels: ['1', '2', '3', '4', '5', '6'],
    datasets: [
        {
            label: 'Volume',
            backgroundColor: '#3b82f6',
            data: props.volumeVsService?.volume || [],
            stack: 'Stack 0',
            borderRadius: 4
        },
        {
            label: 'Services',
            backgroundColor: '#94a3b8',
            data: props.volumeVsService?.services || [],
            stack: 'Stack 0',
            borderRadius: 4
        }
    ]
}));

const chartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            position: 'bottom',
            labels: {
                usePointStyle: true,
            }
        }
    },
    scales: {
        y: {
            beginAtZero: true,
            grid: {
                display: true,
                borderDash: [2, 2],
                color: '#e5e7eb'
            }
        },
        x: {
            grid: {
                display: false
            }
        }
    }
};

const showModal = ref(false);
const editingSale = ref(null);

const form = useForm({
    product_name: '',
    amount: '',
    region: '',
    category: '',
    status: '',
    sale_date: '',
});

const regions = [
    'London', 'South East', 'South West', 'West Midlands', 
    'North West', 'North East', 'Yorkshire and the Humber', 
    'East Midlands', 'East of England', 'Scotland', 'Wales', 'Northern Ireland'
];

const categories = ['Electronics', 'Clothing', 'Home & Garden', 'Sports', 'Toys'];
const statuses = ['Completed', 'Pending', 'Cancelled', 'Refunded'];

const openModal = (sale = null) => {
    editingSale.value = sale;
    if (sale) {
        form.product_name = sale.product_name;
        form.amount = sale.amount;
        form.region = sale.region;
        form.category = sale.category;
        form.status = sale.status;
        form.sale_date = sale.sale_date;
    } else {
        form.reset();
        form.sale_date = new Date().toISOString().split('T')[0];
    }
    showModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
    form.reset();
    editingSale.value = null;
};

const submit = () => {
    if (editingSale.value) {
        form.put(route('sales.update', editingSale.value.id), {
            onSuccess: () => closeModal(),
        });
    } else {
        form.post(route('sales.store'), {
            onSuccess: () => closeModal(),
        });
    }
};

const deleteSale = (sale) => {
    if (confirm('Are you sure you want to delete this sale?')) {
        form.delete(route('sales.destroy', sale.id));
    }
};

const formatCurrency = (value) => {
    return new Intl.NumberFormat('en-GB', {
        style: 'currency',
        currency: 'GBP',
    }).format(value);
};

const exportSales = () => {
    // Basic CSV export simulation
    const headers = ['Product', 'Amount', 'Region', 'Status', 'Date'];
    const rows = props.recentSales.map(s => [s.product_name, s.amount, s.region, s.status, s.sale_date]);
    
    let csvContent = "data:text/csv;charset=utf-8," 
        + headers.join(",") + "\n" 
        + rows.map(e => e.join(",")).join("\n");
        
    const encodedUri = encodeURI(csvContent);
    const link = document.createElement("a");
    link.setAttribute("href", encodedUri);
    link.setAttribute("download", "sales_report.csv");
    document.body.appendChild(link);
    link.click();
};
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                    UK Sales Dashboard
                </h2>
                <PrimaryButton @click="openModal()">
                    Add New Sale
                </PrimaryButton>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                
                <!-- Stats Cards -->
                <!-- Today's Overview -->
                <div class="mb-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Today's Sales Summary</h3>
                        <button @click="exportSales" class="flex items-center px-3 py-2 text-sm font-medium text-white bg-indigo-600 rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            <ArrowDownTrayIcon class="w-4 h-4 mr-2" />
                            Export
                        </button>
                    </div>
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                        <!-- Today's Sales -->
                        <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800">
                            <div class="p-6">
                                <div class="flex items-center">
                                    <div class="p-3 bg-indigo-100 rounded-full dark:bg-indigo-900">
                                        <CurrencyPoundIcon class="w-8 h-8 text-indigo-600 dark:text-indigo-300" />
                                    </div>
                                    <div class="ml-4">
                                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Sales</p>
                                        <p class="text-lg font-bold text-gray-900 dark:text-gray-100">{{ formatCurrency(stats.todaySales) }}</p>
                                        <p class="text-xs" :class="stats.salesGrowth >= 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400'">
                                            {{ stats.salesGrowth > 0 ? '+' : '' }}{{ stats.salesGrowth.toFixed(1) }}% from yesterday
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Today's Orders -->
                        <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800">
                            <div class="p-6">
                                <div class="flex items-center">
                                    <div class="p-3 bg-orange-100 rounded-full dark:bg-orange-900">
                                        <ShoppingBagIcon class="w-8 h-8 text-orange-600 dark:text-orange-300" />
                                    </div>
                                    <div class="ml-4">
                                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Orders</p>
                                        <p class="text-lg font-bold text-gray-900 dark:text-gray-100">{{ stats.todayOrders }}</p>
                                        <p class="text-xs" :class="stats.ordersGrowth >= 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400'">
                                            {{ stats.ordersGrowth > 0 ? '+' : '' }}{{ stats.ordersGrowth.toFixed(1) }}% from yesterday
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Product Sold -->
                        <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800">
                            <div class="p-6">
                                <div class="flex items-center">
                                    <div class="p-3 bg-teal-100 rounded-full dark:bg-teal-900">
                                        <TagIcon class="w-8 h-8 text-teal-600 dark:text-teal-300" />
                                    </div>
                                    <div class="ml-4">
                                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Product Sold</p>
                                        <p class="text-lg font-bold text-gray-900 dark:text-gray-100">{{ stats.todayProductsSold }}</p>
                                        <p class="text-xs" :class="stats.productsGrowth >= 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400'">
                                            {{ stats.productsGrowth > 0 ? '+' : '' }}{{ stats.productsGrowth.toFixed(1) }}% from yesterday
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- New Customers -->
                        <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800">
                            <div class="p-6">
                                <div class="flex items-center">
                                    <div class="p-3 bg-purple-100 rounded-full dark:bg-purple-900">
                                        <UserGroupIcon class="w-8 h-8 text-purple-600 dark:text-purple-300" />
                                    </div>
                                    <div class="ml-4">
                                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">New Customers</p>
                                        <p class="text-lg font-bold text-gray-900 dark:text-gray-100">{{ stats.todayNewCustomers }}</p>
                                        <p class="text-xs" :class="stats.customersGrowth >= 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400'">
                                            {{ stats.customersGrowth > 0 ? '+' : '' }}{{ stats.customersGrowth.toFixed(1) }}% from yesterday
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Global Overview -->
                <div class="mb-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Global Overview</h3>
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800">
                            <div class="p-6">
                                <div class="flex items-center">
                                    <div class="p-3 bg-green-100 rounded-full dark:bg-green-900">
                                        <ShoppingBagIcon class="w-8 h-8 text-green-600 dark:text-green-300" />
                                    </div>
                                    <div class="ml-4">
                                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Orders</p>
                                        <p class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ stats.totalOrders }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800">
                            <div class="p-6">
                                <div class="flex items-center">
                                    <div class="p-3 bg-yellow-100 rounded-full dark:bg-yellow-900">
                                        <ArrowTrendingUpIcon class="w-8 h-8 text-yellow-600 dark:text-yellow-300" />
                                    </div>
                                    <div class="ml-4">
                                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Avg. Order Value</p>
                                        <p class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ formatCurrency(stats.averageOrderValue) }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800">
                            <div class="p-6">
                                <div class="flex items-center">
                                    <div class="p-3 bg-blue-100 rounded-full dark:bg-blue-900">
                                        <CurrencyPoundIcon class="w-8 h-8 text-blue-600 dark:text-blue-300" />
                                    </div>
                                    <div class="ml-4">
                                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Sales</p>
                                        <p class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ formatCurrency(stats.totalSales) }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- New Charts Grid -->
                <div class="grid grid-cols-1 gap-6 mb-6 lg:grid-cols-2">
                    <!-- Visitor Insights -->
                    <div v-if="$page.props.auth.user.settings?.dashboard?.show_visitors ?? true" class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Visitor Insights</h3>
                        <div class="h-64">
                            <Line :data="visitorInsightsData" :options="chartOptions" />
                        </div>
                    </div>

                    <!-- Total Revenue -->
                    <div v-if="$page.props.auth.user.settings?.dashboard?.show_revenue ?? true" class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Total Revenue</h3>
                        <div class="h-64">
                            <Bar :data="revenueChartData" :options="chartOptions" />
                        </div>
                    </div>
                    
                    <!-- Customer Satisfaction -->
                     <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Customer Satisfaction</h3>
                        <div class="h-64">
                            <Line :data="satisfactionChartData" :options="chartOptions" />
                        </div>
                    </div>

                    <!-- Target vs Reality -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Target vs Reality</h3>
                        <div class="h-64">
                            <Bar :data="targetRealityData" :options="chartOptions" />
                        </div>
                    </div>
                </div>

                 <div class="grid grid-cols-1 gap-6 mb-6 lg:grid-cols-3">
                    <!-- Top Products -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 col-span-1 lg:col-span-1">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Top Products</h3>
                        <div class="overflow-y-auto max-h-80">
                            <ul class="divide-y divide-gray-200 dark:divide-gray-700">
                                <li v-for="product in topProducts" :key="product.id" class="py-3">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ product.name }}</p>
                                            <p class="text-xs text-gray-500">ID: {{ product.id }}</p>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ product.sales_percentage }}%</p>
                                            <div class="w-20 bg-gray-200 rounded-full h-1.5 dark:bg-gray-700 mt-1">
                                                <div class="bg-indigo-600 h-1.5 rounded-full" :style="{ width: `${product.sales_percentage}%` }"></div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Sales Mapping by Country (Region) -->
                     <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 col-span-1 lg:col-span-1">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Sales Mapping by Region</h3>
                         <div class="h-96 w-full rounded-lg overflow-hidden border border-gray-200 dark:border-gray-700">
                            <SalesMap :region-data="salesByRegion" />
                        </div>
                    </div>

                    <!-- Volume vs Service Level -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 col-span-1 lg:col-span-1">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Volume vs Service Level</h3>
                        <div class="h-64">
                            <Bar :data="volumeServiceData" :options="chartOptions" />
                        </div>
                    </div>
                 </div>


                <div class="grid grid-cols-1 gap-6 lg:grid-cols-1">
                    <!-- Recent Sales -->
                    <div v-if="$page.props.auth.user.settings?.dashboard?.show_orders ?? true" class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800">
                        <div class="p-6">
                            <h3 class="mb-4 text-lg font-medium text-gray-900 dark:text-gray-100">Recent Sales</h3>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                    <thead>
                                        <tr>
                                            <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase dark:text-gray-400">Product</th>
                                            <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase dark:text-gray-400">Amount</th>
                                            <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase dark:text-gray-400">Status</th>
                                            <th class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase dark:text-gray-400">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                        <tr v-for="sale in recentSales" :key="sale.id">
                                            <td class="px-6 py-4 text-sm text-gray-900 whitespace-nowrap dark:text-gray-100">{{ sale.product_name }}</td>
                                            <td class="px-6 py-4 text-sm text-gray-900 whitespace-nowrap dark:text-gray-100">{{ formatCurrency(sale.amount) }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full"
                                                    :class="{
                                                        'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300': sale.status === 'Completed',
                                                        'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300': sale.status === 'Pending',
                                                        'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300': sale.status === 'Cancelled' || sale.status === 'Refunded',
                                                    }">
                                                    {{ sale.status }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <button @click="openModal(sale)" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300 mr-3">
                                                    <PencilIcon class="h-5 w-5" />
                                                </button>
                                                <button @click="deleteSale(sale)" class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300">
                                                    <TrashIcon class="h-5 w-5" />
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <Modal :show="showModal" @close="closeModal">
            <div class="p-6">
                <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    {{ editingSale ? 'Edit Sale' : 'Add New Sale' }}
                </h2>

                <div class="mt-6 space-y-6">
                    <div>
                        <InputLabel for="product_name" value="Product Name" />
                        <TextInput
                            id="product_name"
                            v-model="form.product_name"
                            type="text"
                            class="mt-1 block w-full"
                            placeholder="Product Name"
                        />
                        <InputError :message="form.errors.product_name" class="mt-2" />
                    </div>

                    <div>
                        <InputLabel for="amount" value="Amount" />
                        <TextInput
                            id="amount"
                            v-model="form.amount"
                            type="number"
                            step="0.01"
                            class="mt-1 block w-full"
                            placeholder="0.00"
                        />
                        <InputError :message="form.errors.amount" class="mt-2" />
                    </div>

                    <div>
                        <InputLabel for="region" value="Region" />
                        <select
                            id="region"
                            v-model="form.region"
                            class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                        >
                            <option value="" disabled>Select Region</option>
                            <option v-for="region in regions" :key="region" :value="region">{{ region }}</option>
                        </select>
                        <InputError :message="form.errors.region" class="mt-2" />
                    </div>

                    <div>
                        <InputLabel for="category" value="Category" />
                        <select
                            id="category"
                            v-model="form.category"
                            class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                        >
                            <option value="" disabled>Select Category</option>
                            <option v-for="category in categories" :key="category" :value="category">{{ category }}</option>
                        </select>
                        <InputError :message="form.errors.category" class="mt-2" />
                    </div>

                    <div>
                        <InputLabel for="status" value="Status" />
                        <select
                            id="status"
                            v-model="form.status"
                            class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                        >
                            <option value="" disabled>Select Status</option>
                            <option v-for="status in statuses" :key="status" :value="status">{{ status }}</option>
                        </select>
                        <InputError :message="form.errors.status" class="mt-2" />
                    </div>

                    <div>
                        <InputLabel for="sale_date" value="Sale Date" />
                        <TextInput
                            id="sale_date"
                            v-model="form.sale_date"
                            type="date"
                            class="mt-1 block w-full"
                        />
                        <InputError :message="form.errors.sale_date" class="mt-2" />
                    </div>
                </div>

                <div class="mt-6 flex justify-end">
                    <SecondaryButton @click="closeModal"> Cancel </SecondaryButton>

                    <PrimaryButton
                        class="ml-3"
                        :class="{ 'opacity-25': form.processing }"
                        :disabled="form.processing"
                        @click="submit"
                    >
                        {{ editingSale ? 'Update Sale' : 'Create Sale' }}
                    </PrimaryButton>
                </div>
            </div>
        </Modal>
    </AuthenticatedLayout>
</template>
