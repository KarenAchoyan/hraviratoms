<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

const props = defineProps({
    rsvps: Object,
    templates: Array,
    users: Array,
    filters: Object,
});

const selectedTemplateId = ref(props.filters?.template_id || '');
const selectedUserId = ref(props.filters?.user_id || '');

const filterRsvps = () => {
    router.get(route('admin.rsvps.index'), {
        template_id: selectedTemplateId.value || null,
        user_id: selectedUserId.value || null,
    }, {
        preserveState: true,
        preserveScroll: true,
    });
};

const viewDetails = () => {
    if (selectedTemplateId.value && selectedUserId.value) {
        router.visit(route('admin.rsvps.show', {
            templateId: selectedTemplateId.value,
            userId: selectedUserId.value,
        }));
    }
};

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
    <Head title="RSVP Responses" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">RSVP Responses</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <!-- Filters -->
                        <div class="mb-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label for="template" class="block text-sm font-medium text-gray-700 mb-2">
                                    Выберите Template
                                </label>
                                <select
                                    id="template"
                                    v-model="selectedTemplateId"
                                    @change="filterRsvps"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                >
                                    <option value="">Все Templates</option>
                                    <option 
                                        v-for="template in templates" 
                                        :key="template.id" 
                                        :value="template.id"
                                    >
                                        {{ template.name }} ({{ template.path }})
                                    </option>
                                </select>
                            </div>

                            <div>
                                <label for="user" class="block text-sm font-medium text-gray-700 mb-2">
                                    Выберите User
                                </label>
                                <select
                                    id="user"
                                    v-model="selectedUserId"
                                    @change="filterRsvps"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                >
                                    <option value="">Все Users</option>
                                    <option 
                                        v-for="user in users" 
                                        :key="user.id" 
                                        :value="user.id"
                                    >
                                        {{ user.name }} ({{ user.email }})
                                    </option>
                                </select>
                            </div>

                            <div class="flex items-end">
                                <button
                                    @click="viewDetails"
                                    :disabled="!selectedTemplateId || !selectedUserId"
                                    class="w-full px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 disabled:bg-gray-400 disabled:cursor-not-allowed"
                                >
                                    Просмотреть детали
                                </button>
                            </div>
                        </div>

                        <!-- Stats -->
                        <div v-if="rsvps.data && rsvps.data.length > 0" class="mb-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="bg-green-50 p-4 rounded-lg">
                                <div class="text-sm text-green-600 font-medium">Придут</div>
                                <div class="text-2xl font-bold text-green-900">
                                    {{ rsvps.data.filter(r => r.attending).length }}
                                </div>
                            </div>
                            <div class="bg-red-50 p-4 rounded-lg">
                                <div class="text-sm text-red-600 font-medium">Не придут</div>
                                <div class="text-2xl font-bold text-red-900">
                                    {{ rsvps.data.filter(r => !r.attending).length }}
                                </div>
                            </div>
                            <div class="bg-blue-50 p-4 rounded-lg">
                                <div class="text-sm text-blue-600 font-medium">Всего гостей</div>
                                <div class="text-2xl font-bold text-blue-900">
                                    {{ rsvps.data.filter(r => r.attending).reduce((sum, r) => sum + (r.guest_count || 1), 0) }}
                                </div>
                            </div>
                        </div>

                        <!-- RSVPs Table -->
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Имя</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Сторона</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Статус</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Количество гостей</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Template</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Дата</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr v-for="rsvp in rsvps.data" :key="rsvp.id" class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ rsvp.name }}</div>
                                            <div v-if="rsvp.email" class="text-sm text-gray-500">{{ rsvp.email }}</div>
                                            <div v-if="rsvp.phone" class="text-sm text-gray-500">{{ rsvp.phone }}</div>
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
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span 
                                                :class="getAttendingBadge(rsvp.attending)"
                                                class="px-2 py-1 text-xs font-semibold rounded-full"
                                            >
                                                {{ getAttendingText(rsvp.attending) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ rsvp.guest_count || 1 }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ rsvp.template?.name || rsvp.invitation?.order?.template?.name || '-' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ rsvp.invitation?.order?.user?.name || '-' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ formatDate(rsvp.created_at) }}
                                        </td>
                                    </tr>
                                    <tr v-if="rsvps.data.length === 0">
                                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                                            Нет RSVP ответов
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div v-if="rsvps.links && rsvps.links.length > 3" class="mt-6 flex items-center justify-between">
                            <div class="flex-1 flex justify-between sm:hidden">
                                <Link
                                    v-if="rsvps.prev_page_url"
                                    :href="rsvps.prev_page_url"
                                    class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50"
                                >
                                    Previous
                                </Link>
                                <Link
                                    v-if="rsvps.next_page_url"
                                    :href="rsvps.next_page_url"
                                    class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50"
                                >
                                    Next
                                </Link>
                            </div>
                            <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                                <div>
                                    <p class="text-sm text-gray-700">
                                        Показано
                                        <span class="font-medium">{{ rsvps.from }}</span>
                                        до
                                        <span class="font-medium">{{ rsvps.to }}</span>
                                        из
                                        <span class="font-medium">{{ rsvps.total }}</span>
                                        результатов
                                    </p>
                                </div>
                                <div>
                                    <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                                        <Link
                                            v-for="(link, index) in rsvps.links"
                                            :key="index"
                                            :href="link.url || '#'"
                                            :class="[
                                                link.active 
                                                    ? 'z-10 bg-indigo-50 border-indigo-500 text-indigo-600' 
                                                    : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50',
                                                'relative inline-flex items-center px-4 py-2 border text-sm font-medium'
                                            ]"
                                            v-html="link.label"
                                        ></Link>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

