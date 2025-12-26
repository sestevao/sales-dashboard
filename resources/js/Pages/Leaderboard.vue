<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { TrophyIcon, CurrencyPoundIcon, ShoppingBagIcon, MapIcon, TagIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    topProductsByRevenue: Array,
    topProductsByVolume: Array,
    topRegions: Array,
    topCategories: Array,
});

const formatCurrency = (value) => {
    return new Intl.NumberFormat('en-GB', {
        style: 'currency',
        currency: 'GBP',
    }).format(value);
};

const getRankColor = (index) => {
    if (index === 0) return 'text-yellow-500'; // Gold
    if (index === 1) return 'text-gray-400';   // Silver
    if (index === 2) return 'text-amber-600';  // Bronze
    return 'text-gray-500';
};

const getRankBg = (index) => {
    if (index === 0) return 'bg-yellow-100 dark:bg-yellow-900';
    if (index === 1) return 'bg-gray-100 dark:bg-gray-700';
    if (index === 2) return 'bg-orange-100 dark:bg-orange-900';
    return 'bg-white dark:bg-gray-800';
}
</script>

<template>
    <Head title="Leaderboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                Leaderboard
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8 space-y-6">
                
                <!-- Top Products Grid -->
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                    
                    <!-- By Revenue -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <div class="flex items-center mb-4">
                                <TrophyIcon class="w-6 h-6 text-yellow-500 mr-2" />
                                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Top Products by Revenue</h3>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                    <thead>
                                        <tr>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Rank</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                                            <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Revenue</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                        <tr v-for="(product, index) in topProductsByRevenue" :key="index" :class="index < 3 ? 'bg-opacity-50 ' + getRankBg(index) : ''">
                                            <td class="px-4 py-3 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <span class="text-lg font-bold mr-2" :class="getRankColor(index)">#{{ index + 1 }}</span>
                                                    <TrophyIcon v-if="index < 3" class="w-4 h-4" :class="getRankColor(index)" />
                                                </div>
                                            </td>
                                            <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-gray-100">{{ product.product_name }}</td>
                                            <td class="px-4 py-3 text-sm text-right font-bold text-gray-900 dark:text-gray-100">{{ formatCurrency(product.total_revenue) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- By Volume -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <div class="flex items-center mb-4">
                                <ShoppingBagIcon class="w-6 h-6 text-blue-500 mr-2" />
                                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Top Products by Volume</h3>
                            </div>
                             <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                    <thead>
                                        <tr>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Rank</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                                            <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Sold</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                        <tr v-for="(product, index) in topProductsByVolume" :key="index">
                                            <td class="px-4 py-3 whitespace-nowrap">
                                                <span class="text-sm font-bold text-gray-500">#{{ index + 1 }}</span>
                                            </td>
                                            <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-gray-100">{{ product.product_name }}</td>
                                            <td class="px-4 py-3 text-sm text-right font-bold text-gray-900 dark:text-gray-100">{{ product.total_sales }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Regions and Categories -->
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                    
                    <!-- Top Regions -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <div class="flex items-center mb-4">
                                <MapIcon class="w-6 h-6 text-green-500 mr-2" />
                                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Top Regions</h3>
                            </div>
                             <div class="space-y-4">
                                <div v-for="(region, index) in topRegions" :key="region.region" class="flex items-center justify-between p-3 rounded-lg" :class="getRankBg(index)">
                                    <div class="flex items-center">
                                        <span class="w-6 text-center font-bold mr-3" :class="getRankColor(index)">{{ index + 1 }}</span>
                                        <span class="font-medium text-gray-900 dark:text-gray-100">{{ region.region }}</span>
                                    </div>
                                    <div class="text-right">
                                        <div class="font-bold text-gray-900 dark:text-gray-100">{{ formatCurrency(region.total_revenue) }}</div>
                                        <div class="text-xs text-gray-500">{{ region.total_sales }} sales</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Top Categories -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <div class="flex items-center mb-4">
                                <TagIcon class="w-6 h-6 text-purple-500 mr-2" />
                                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Top Categories</h3>
                            </div>
                            <div class="space-y-4">
                                <div v-for="(category, index) in topCategories" :key="category.category" class="relative">
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ category.category }}</span>
                                        <span class="text-sm font-bold text-gray-900 dark:text-gray-100">{{ formatCurrency(category.total_revenue) }}</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2.5 dark:bg-gray-700">
                                        <div class="bg-purple-600 h-2.5 rounded-full" :style="{ width: `${(category.total_revenue / topCategories[0].total_revenue) * 100}%` }"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>
