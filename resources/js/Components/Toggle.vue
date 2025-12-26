<script setup>
import { Switch } from '@headlessui/vue';

const model = defineModel({
    type: Boolean,
});
</script>

<template>
    <Switch
        v-model="model"
        :class="model ? 'bg-indigo-600' : 'bg-gray-200 dark:bg-gray-700'"
        class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-900"
    >
        <span
            :class="model ? 'translate-x-6' : 'translate-x-1'"
            class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform"
        />
    </Switch>
</template>
