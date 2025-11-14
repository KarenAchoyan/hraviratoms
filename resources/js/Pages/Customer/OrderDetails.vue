<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    order: Object,
});

const formatDate = (date) => {
    if (!date) return '-';
    return new Date(date).toLocaleDateString('hy-AM', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
};

const formatPrice = (price) => {
    return new Intl.NumberFormat('hy-AM', {
        style: 'currency',
        currency: 'AMD',
        minimumFractionDigits: 0
    }).format(price);
};

const getStatusColor = (status) => {
    switch(status) {
        case 'completed':
            return 'bg-green-100 text-green-800';
        case 'cancelled':
            return 'bg-red-100 text-red-800';
        case 'pending':
        default:
            return 'bg-yellow-100 text-yellow-800';
    }
};

const getStatusLabel = (status) => {
    switch(status) {
        case 'completed':
            return 'Ավարտված';
        case 'cancelled':
            return 'Չեղարկված';
        case 'pending':
        default:
            return 'Սպասման մեջ';
    }
};
</script>

<template>
    <Head title="Պատվերի Մանրամասներ" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Պատվերի Մանրամասներ
                </h2>
                <Link
                    :href="route('customer.orders')"
                    class="text-sm text-indigo-600 hover:text-indigo-800"
                >
                    ← Վերադառնալ
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <!-- Order Info Card -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-6">
                            <div>
                                <h3 class="text-2xl font-bold text-gray-900 mb-2">
                                    {{ order.template?.name || 'Template' }}
                                </h3>
                                <p class="text-gray-500">
                                    Պատվերի #{{ order.id }}
                                </p>
                            </div>
                            <span
                                :class="getStatusColor(order.status)"
                                class="px-3 py-1 text-sm font-semibold rounded"
                            >
                                {{ getStatusLabel(order.status) }}
                            </span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Template Info -->
                            <div>
                                <h4 class="text-lg font-semibold text-gray-900 mb-4">Template-ի Տեղեկություն</h4>
                                <div class="space-y-3">
                                    <div>
                                        <span class="text-sm text-gray-600">Template-ի անուն:</span>
                                        <p class="font-semibold">{{ order.template?.name || '-' }}</p>
                                    </div>
                                    <div>
                                        <span class="text-sm text-gray-600">Կատեգորիա:</span>
                                        <p class="font-semibold">{{ order.template?.category || '-' }}</p>
                                    </div>
                                    <div>
                                        <span class="text-sm text-gray-600">Գին:</span>
                                        <p class="font-semibold text-indigo-600">{{ formatPrice(order.price) }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Order Info -->
                            <div>
                                <h4 class="text-lg font-semibold text-gray-900 mb-4">Պատվերի Տեղեկություն</h4>
                                <div class="space-y-3">
                                    <div>
                                        <span class="text-sm text-gray-600">Պատվերի ամսաթիվ:</span>
                                        <p class="font-semibold">{{ formatDate(order.created_at) }}</p>
                                    </div>
                                    <div>
                                        <span class="text-sm text-gray-600">Կարգավիճակ:</span>
                                        <p class="font-semibold">{{ getStatusLabel(order.status) }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Customer Info Card -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4">Ձեր Լրացրած Տեղեկությունները</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <span class="text-sm text-gray-600">Անուն:</span>
                                <p class="font-semibold text-lg mt-1">{{ order.name }}</p>
                            </div>
                            <div>
                                <span class="text-sm text-gray-600">Էլ. փոստ:</span>
                                <p class="font-semibold text-lg mt-1">{{ order.email }}</p>
                            </div>
                            <div>
                                <span class="text-sm text-gray-600">Հեռախոս:</span>
                                <p class="font-semibold text-lg mt-1">{{ order.phone }}</p>
                            </div>
                            <div v-if="order.event_date">
                                <span class="text-sm text-gray-600">Միջոցառման ամսաթիվ:</span>
                                <p class="font-semibold text-lg mt-1">{{ formatDate(order.event_date) }}</p>
                            </div>
                        </div>
                        <div v-if="order.details" class="mt-6">
                            <span class="text-sm text-gray-600">Լրացուցիչ տեղեկություններ:</span>
                            <p class="mt-2 p-4 bg-gray-50 rounded-lg text-gray-700 whitespace-pre-wrap">{{ order.details }}</p>
                        </div>
                    </div>
                </div>

                <!-- Invitation Info Card -->
                <div v-if="order.invitation" class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4">Հրավերի Տեղեկություն</h4>
                        <div class="space-y-3">
                            <div>
                                <span class="text-sm text-gray-600">Հրավերի կոդ:</span>
                                <p class="font-mono font-semibold mt-1">{{ order.invitation.unique_code }}</p>
                            </div>
                            <div>
                                <span class="text-sm text-gray-600">Հրավերի հղում:</span>
                                <div class="mt-2">
                                    <a
                                        :href="`/invite/${order.invitation.unique_code}`"
                                        target="_blank"
                                        class="text-indigo-600 hover:text-indigo-800 break-all"
                                    >
                                        /invite/{{ order.invitation.unique_code }}
                                    </a>
                                </div>
                            </div>
                            <div class="mt-4">
                                <a
                                    :href="`/invite/${order.invitation.unique_code}`"
                                    target="_blank"
                                    class="inline-flex items-center px-4 py-2 bg-purple-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-purple-700 focus:bg-purple-700 active:bg-purple-900 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 transition ease-in-out duration-150"
                                >
                                    Դիտել Հրավերը
                                </a>
                                <Link
                                    :href="route('invitation.responses', order.invitation.unique_code)"
                                    class="ml-3 inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
                                >
                                    Դիտել Պատասխանները
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex justify-end">
                    <Link
                        :href="route('customer.orders')"
                        class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150"
                    >
                        Վերադառնալ Պատվերներին
                    </Link>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

