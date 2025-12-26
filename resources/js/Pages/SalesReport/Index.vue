<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { ref, onMounted, watch } from 'vue';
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
import { Line, Bar, Doughnut } from 'vue-chartjs';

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
    filters: Object,
    dailySales: Array,
    salesByCategory: Array,
    topProducts: Array,
    summary: Object
});

const startDate = ref(props.filters.start_date);
const endDate = ref(props.filters.end_date);

const updateReport = () => {
    router.get(route('sales-report'), {
        start_date: startDate.value,
        end_date: endDate.value
    }, {
        preserveState: true,
        preserveScroll: true
    });
};

// Chart Options
const chartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            position: 'bottom'
        }
    }
};

// Daily Sales Chart Data
const dailySalesData = {
    labels: props.dailySales.map(item => item.date),
    datasets: [
        {
            label: 'Sales Revenue',
            backgroundColor: '#4F46E5',
            borderColor: '#4F46E5',
            data: props.dailySales.map(item => item.total_sales),
            tension: 0.4
        }
    ]
};

// Sales By Category Data
const salesByCategoryData = {
    labels: props.salesByCategory.map(item => item.category),
    datasets: [
        {
            backgroundColor: ['#4F46E5', '#10B981', '#F59E0B', '#EF4444', '#6366F1'],
            data: props.salesByCategory.map(item => item.total_sales)
        }
    ]
};

const formatCurrency = (value) => {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD'
    }).format(value);
};
</script>

<template>
    <Head title="Sales Report" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                Sales Report
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                
                <!-- Date Filter -->
                <div class="mb-6 rounded-lg bg-white p-4 shadow dark:bg-gray-800">
                    <div class="flex items-end gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Start Date</label>
                            <input 
                                type="date" 
                                v-model="startDate"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:text-white dark:border-gray-600"
                            >
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">End Date</label>
                            <input 
                                type="date" 
                                v-model="endDate"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:text-white dark:border-gray-600"
                            >
                        </div>
                        <button 
                            @click="updateReport"
                            class="mb-0.5 rounded-md bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                        >
                            Apply Filter
                        </button>
                    </div>
                </div>

                <!-- Summary Cards -->
                <div class="mb-6 grid grid-cols-1 gap-6 md:grid-cols-3">
                    <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Revenue</div>
                        <div class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">
                            {{ formatCurrency(summary.total_revenue) }}
                        </div>
                    </div>
                    <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Orders</div>
                        <div class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">
                            {{ summary.total_orders }}
                        </div>
                    </div>
                    <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Average Order Value</div>
                        <div class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">
                            {{ formatCurrency(summary.average_order_value) }}
                        </div>
                    </div>
                </div>

                <!-- Charts -->
                <div class="mb-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
                    <!-- Daily Sales Trend -->
                    <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
                        <h3 class="mb-4 text-lg font-medium text-gray-900 dark:text-white">Daily Revenue Trend</h3>
                        <div class="h-64">
                            <Line :data="dailySalesData" :options="chartOptions" />
                        </div>
                    </div>

                    <!-- Sales by Category -->
                    <div class="rounded-lg bg-white p-6 shadow dark:bg-gray-800">
                        <h3 class="mb-4 text-lg font-medium text-gray-900 dark:text-white">Sales by Category</h3>
                        <div class="h-64">
                            <Doughnut :data="salesByCategoryData" :options="chartOptions" />
                        </div>
                    </div>
                </div>

                <!-- Top Products Table -->
                <div class="overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-white">Top Selling Products</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-300">Product Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-300">Category</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-300">Units Sold</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-300">Revenue</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                                <tr v-for="(product, index) in topProducts" :key="index">
                                    <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-900 dark:text-white">
                                        {{ product.name }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500 dark:text-gray-300">
                                        {{ product.category }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500 dark:text-gray-300">
                                        {{ product.total_quantity }}
                                    </td>
                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500 dark:text-gray-300">
                                        {{ formatCurrency(product.total_revenue) }}
                                    </td>
                                </tr>
                                <tr v-if="topProducts.length === 0">
                                    <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">
                                        No data available for the selected period.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>
