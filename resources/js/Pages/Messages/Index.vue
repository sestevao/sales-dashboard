<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router, usePage } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import { 
    EnvelopeIcon, 
    EnvelopeOpenIcon, 
    TrashIcon, 
    UserCircleIcon,
    PaperAirplaneIcon
} from '@heroicons/vue/24/outline';
import Modal from '@/Components/Modal.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextArea from '@/Components/TextArea.vue'; // Assuming you might have one or I'll use textarea

const props = defineProps({
    messages: Array,
});

const selectedMessage = ref(null);
const showingNewMessageModal = ref(false);

// New Message Form
const newMessageForm = ref({
    recipient_id: '', // Would normally be a select, but for now hardcoded or simple input
    subject: '',
    content: ''
});

// Since we don't have a user list passed in, let's just assume we send to "Support" (admin) or simulate it.
// For now, I'll just make a simple form. 
// Ideally we need a list of users to send to.
// Let's add a "recipient_email" field or similar if we wanted real email-like behavior, 
// but based on the controller, it expects 'recipient_id'. 
// I'll update the controller to pass users later if needed, but for now let's assume 
// the user can only reply or we just show a placeholder "Send to System Admin (ID: 1)"

const selectMessage = (message) => {
    selectedMessage.value = message;
    if (!message.is_read) {
        router.put(route('messages.update', message.id), {}, {
            preserveScroll: true,
            preserveState: true,
            onSuccess: () => {
                message.is_read = true;
            }
        });
    }
};

const deleteMessage = (message) => {
    if (confirm('Are you sure you want to delete this message?')) {
        router.delete(route('messages.destroy', message.id), {
            onSuccess: () => {
                if (selectedMessage.value?.id === message.id) {
                    selectedMessage.value = null;
                }
            }
        });
    }
};

const formatDate = (dateString) => {
    return new Date(dateString).toLocaleDateString('en-US', {
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
};

</script>

<template>
    <Head title="Messages" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                Messages
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800 flex h-[600px]">
                    
                    <!-- Message List Sidebar -->
                    <div class="w-1/3 border-r border-gray-200 dark:border-gray-700 flex flex-col">
                        <div class="p-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900">
                            <!-- <PrimaryButton @click="showingNewMessageModal = true" class="w-full justify-center">
                                <PaperAirplaneIcon class="w-5 h-5 mr-2" />
                                Compose
                            </PrimaryButton> -->
                            <div class="text-sm text-gray-500 text-center italic">
                                Inbox ({{ messages.filter(m => !m.is_read).length }} unread)
                            </div>
                        </div>
                        
                        <div class="overflow-y-auto flex-1">
                            <div v-if="messages.length === 0" class="p-4 text-center text-gray-500">
                                No messages.
                            </div>
                            <div 
                                v-for="message in messages" 
                                :key="message.id"
                                @click="selectMessage(message)"
                                class="p-4 border-b border-gray-100 dark:border-gray-700 cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700 transition"
                                :class="{'bg-blue-50 dark:bg-gray-700': selectedMessage?.id === message.id, 'font-bold': !message.is_read}"
                            >
                                <div class="flex justify-between items-start mb-1">
                                    <span class="text-sm text-gray-900 dark:text-gray-200 truncate w-2/3">
                                        {{ message.sender?.name || 'Unknown Sender' }}
                                    </span>
                                    <span class="text-xs text-gray-500 flex-shrink-0">
                                        {{ formatDate(message.created_at) }}
                                    </span>
                                </div>
                                <div class="text-sm text-gray-800 dark:text-gray-300 truncate mb-1">
                                    {{ message.subject }}
                                </div>
                                <div class="text-xs text-gray-500 dark:text-gray-400 truncate">
                                    {{ message.content }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Message Detail View -->
                    <div class="w-2/3 flex flex-col bg-white dark:bg-gray-800">
                        <div v-if="selectedMessage" class="flex flex-col h-full">
                            <!-- Header -->
                            <div class="p-6 border-b border-gray-200 dark:border-gray-700 flex justify-between items-start">
                                <div>
                                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">
                                        {{ selectedMessage.subject }}
                                    </h3>
                                    <div class="flex items-center text-sm text-gray-500 dark:text-gray-400">
                                        <UserCircleIcon class="w-8 h-8 mr-2 text-gray-400" />
                                        <div>
                                            <span class="font-medium text-gray-900 dark:text-gray-200">
                                                {{ selectedMessage.sender?.name || 'Unknown' }}
                                            </span>
                                            <span class="mx-2">&bull;</span>
                                            <span>{{ formatDate(selectedMessage.created_at) }}</span>
                                        </div>
                                    </div>
                                </div>
                                <button 
                                    @click="deleteMessage(selectedMessage)"
                                    class="text-gray-400 hover:text-red-500 transition"
                                    title="Delete Message"
                                >
                                    <TrashIcon class="w-5 h-5" />
                                </button>
                            </div>

                            <!-- Content -->
                            <div class="p-6 overflow-y-auto flex-1 text-gray-800 dark:text-gray-300 whitespace-pre-wrap leading-relaxed">
                                {{ selectedMessage.content }}
                            </div>

                            <!-- Reply Box (Placeholder) -->
                            <!-- <div class="p-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900">
                                <textarea 
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:text-white dark:border-gray-600"
                                    rows="3"
                                    placeholder="Type your reply..."
                                ></textarea>
                                <div class="mt-2 flex justify-end">
                                    <PrimaryButton>Reply</PrimaryButton>
                                </div>
                            </div> -->
                        </div>

                        <!-- Empty State -->
                        <div v-else class="flex-1 flex flex-col items-center justify-center text-gray-400">
                            <EnvelopeOpenIcon class="w-16 h-16 mb-4 opacity-20" />
                            <p class="text-lg">Select a message to read</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
