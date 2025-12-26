<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import { ref, watch } from 'vue';
import { Switch } from '@headlessui/vue';
import Toggle from '@/Components/Toggle.vue';

const props = defineProps({
    settings: Object,
});

const form = useForm({
    settings: props.settings
});

watch(() => form.settings.theme, (newTheme) => {
    const isDark = newTheme === 'dark' || (newTheme === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
    if (isDark) {
        document.documentElement.classList.add('dark');
    } else {
        document.documentElement.classList.remove('dark');
    }
});

const saveSettings = () => {
    form.put(route('settings.update'), {
        preserveScroll: true,
        onSuccess: () => {
            // Optional: show toast
        }
    });
};

</script>

<template>
    <Head title="Settings" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                Settings
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8 space-y-6">
                
                <!-- Appearance -->
                <div class="bg-white p-4 shadow sm:rounded-lg sm:p-8 dark:bg-gray-800">
                    <section class="max-w-xl">
                        <header>
                            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">Appearance</h2>
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                Customize how the application looks properly.
                            </p>
                        </header>

                        <div class="mt-6 space-y-6">
                            <div>
                                <InputLabel value="Theme" />
                                <div class="mt-2 flex gap-4">
                                    <label class="flex items-center gap-2">
                                        <input type="radio" v-model="form.settings.theme" value="light" class="text-indigo-600">
                                        <span class="text-gray-700 dark:text-gray-300">Light</span>
                                    </label>
                                    <label class="flex items-center gap-2">
                                        <input type="radio" v-model="form.settings.theme" value="dark" class="text-indigo-600">
                                        <span class="text-gray-700 dark:text-gray-300">Dark</span>
                                    </label>
                                    <label class="flex items-center gap-2">
                                        <input type="radio" v-model="form.settings.theme" value="system" class="text-indigo-600">
                                        <span class="text-gray-700 dark:text-gray-300">System</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>

                <!-- Notifications -->
                <div class="bg-white p-4 shadow sm:rounded-lg sm:p-8 dark:bg-gray-800">
                    <section class="max-w-xl">
                        <header>
                            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">Notifications</h2>
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                Manage how you receive alerts and updates.
                            </p>
                        </header>

                        <div class="mt-6 space-y-4">
                            <div class="flex items-center justify-between">
                                <span class="flex-grow flex flex-col">
                                    <span class="text-sm font-medium text-gray-900 dark:text-gray-200">Email Notifications</span>
                                    <span class="text-sm text-gray-500 dark:text-gray-400">Receive daily summaries via email.</span>
                                </span>
                                <Toggle v-model="form.settings.notifications.email" />
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="flex-grow flex flex-col">
                                    <span class="text-sm font-medium text-gray-900 dark:text-gray-200">Push Notifications</span>
                                    <span class="text-sm text-gray-500 dark:text-gray-400">Receive real-time alerts on your device.</span>
                                </span>
                                <Toggle v-model="form.settings.notifications.push" />
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="flex-grow flex flex-col">
                                    <span class="text-sm font-medium text-gray-900 dark:text-gray-200">Marketing Emails</span>
                                    <span class="text-sm text-gray-500 dark:text-gray-400">Receive offers and newsletters.</span>
                                </span>
                                <Toggle v-model="form.settings.notifications.marketing" />
                            </div>
                        </div>
                    </section>
                </div>

                <!-- Dashboard Preferences -->
                <div class="bg-white p-4 shadow sm:rounded-lg sm:p-8 dark:bg-gray-800">
                    <section class="max-w-xl">
                        <header>
                            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">Dashboard Configuration</h2>
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                Toggle visibility of widgets on your dashboard.
                            </p>
                        </header>

                        <div class="mt-6 space-y-4">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-medium text-gray-900 dark:text-gray-200">Show Revenue Chart</span>
                                <Toggle v-model="form.settings.dashboard.show_revenue" />
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-medium text-gray-900 dark:text-gray-200">Show Recent Orders</span>
                                <Toggle v-model="form.settings.dashboard.show_orders" />
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-medium text-gray-900 dark:text-gray-200">Show Visitor Insights</span>
                                <Toggle v-model="form.settings.dashboard.show_visitors" />
                            </div>
                        </div>
                    </section>
                </div>

                <!-- Save Button -->
                <div class="flex justify-end">
                    <PrimaryButton @click="saveSettings" :disabled="form.processing">
                        Save Changes
                    </PrimaryButton>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>
