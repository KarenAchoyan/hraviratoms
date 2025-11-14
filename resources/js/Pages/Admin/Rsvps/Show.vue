<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    template: Object,
    user: Object,
    rsvps: Array,
    attending: Array,
    notAttending: Array,
    totalGuests: Number,
    totalAttending: Number,
    totalNotAttending: Number,
});

const formatDate = (date) => {
    if (!date) return '-';
    return new Date(date).toLocaleDateString('ru-RU', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
};

const getAttendingBadge = (attending) => {
    return attending 
        ? 'bg-green-100 text-green-800' 
        : 'bg-red-100 text-red-800';
};

const getAttendingText = (attending) => {
    return attending ? 'Придет' : 'Не придет';
};
</script>

<template>
    <Head :title="`RSVP - ${template.name} - ${user.name}`" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    RSVP Responses: {{ template.name }} - {{ user.name }}
                </h2>
                <Link
                    :href="route('admin.rsvps.index')"
                    class="text-indigo-600 hover:text-indigo-900"
                >
                    ← Назад к списку
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <div class="text-sm text-gray-600 font-medium">Всего ответов</div>
                        <div class="text-3xl font-bold text-gray-900 mt-2">{{ rsvps.length }}</div>
                    </div>
                    <div class="bg-green-50 overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <div class="text-sm text-green-600 font-medium">Придут</div>
                        <div class="text-3xl font-bold text-green-900 mt-2">{{ totalAttending }}</div>
                    </div>
                    <div class="bg-red-50 overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <div class="text-sm text-red-600 font-medium">Не придут</div>
                        <div class="text-3xl font-bold text-red-900 mt-2">{{ totalNotAttending }}</div>
                    </div>
                    <div class="bg-blue-50 overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <div class="text-sm text-blue-600 font-medium">Всего гостей</div>
                        <div class="text-3xl font-bold text-blue-900 mt-2">{{ totalGuests }}</div>
                    </div>
                </div>

                <!-- Attending Section -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">
                            Придут ({{ totalAttending }})
                        </h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Имя</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Сторона</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Количество гостей</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Контакты</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Дата</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr v-for="rsvp in attending" :key="rsvp.id" class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ rsvp.name }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <span v-if="rsvp.guest_of === 'bride'" class="px-2 py-1 text-xs rounded-full bg-pink-100 text-pink-800">
                                                Невесты
                                            </span>
                                            <span v-else-if="rsvp.guest_of === 'groom'" class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">
                                                Жениха
                                            </span>
                                            <span v-else class="text-gray-400">-</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ rsvp.guest_count || 1 }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <div v-if="rsvp.email">{{ rsvp.email }}</div>
                                            <div v-if="rsvp.phone">{{ rsvp.phone }}</div>
                                            <div v-if="!rsvp.email && !rsvp.phone" class="text-gray-400">-</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ formatDate(rsvp.created_at) }}
                                        </td>
                                    </tr>
                                    <tr v-if="attending.length === 0">
                                        <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                            Нет ответов
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Not Attending Section -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">
                            Не придут ({{ totalNotAttending }})
                        </h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Имя</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Сторона</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Контакты</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Дата</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr v-for="rsvp in notAttending" :key="rsvp.id" class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ rsvp.name }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <span v-if="rsvp.guest_of === 'bride'" class="px-2 py-1 text-xs rounded-full bg-pink-100 text-pink-800">
                                                Невесты
                                            </span>
                                            <span v-else-if="rsvp.guest_of === 'groom'" class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">
                                                Жениха
                                            </span>
                                            <span v-else class="text-gray-400">-</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            <div v-if="rsvp.email">{{ rsvp.email }}</div>
                                            <div v-if="rsvp.phone">{{ rsvp.phone }}</div>
                                            <div v-if="!rsvp.email && !rsvp.phone" class="text-gray-400">-</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ formatDate(rsvp.created_at) }}
                                        </td>
                                    </tr>
                                    <tr v-if="notAttending.length === 0">
                                        <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                                            Нет ответов
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

