<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    orders: Array,
});

const formatDate = (date) => {
    if (!date) return '-';
    return new Date(date).toLocaleDateString('hy-AM', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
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
    <Head title="Իմ Պատվերները" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Իմ Պատվերները</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div v-if="orders.length === 0" class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-center text-gray-500">
                        <p class="text-lg mb-4">Դուք դեռ չունեք պատվերներ</p>
                        <Link
                            href="/"
                            class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700"
                        >
                            Դիտել Template-ները
                        </Link>
                    </div>
                </div>

                <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div
                        v-for="order in orders"
                        :key="order.id"
                        class="bg-white overflow-hidden shadow-sm sm:rounded-lg hover:shadow-md transition-shadow"
                    >
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-4">
                                <div class="flex-1">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-1">
                                        {{ order.template?.name || 'Template' }}
                                    </h3>
                                    <p class="text-sm text-gray-500">
                                        Պատվերի #{{ order.id }}
                                    </p>
                                </div>
                                <span
                                    :class="getStatusColor(order.status)"
                                    class="px-2 py-1 text-xs font-semibold rounded"
                                >
                                    {{ getStatusLabel(order.status) }}
                                </span>
                            </div>

                            <div class="space-y-2 mb-4">
                                <div class="text-sm">
                                    <span class="text-gray-600">Անուն:</span>
                                    <span class="font-semibold ml-2">{{ order.name }}</span>
                                </div>
                                <div class="text-sm">
                                    <span class="text-gray-600">Էլ. փոստ:</span>
                                    <span class="ml-2">{{ order.email }}</span>
                                </div>
                                <div class="text-sm">
                                    <span class="text-gray-600">Հեռախոս:</span>
                                    <span class="ml-2">{{ order.phone }}</span>
                                </div>
                                <div v-if="order.event_date" class="text-sm">
                                    <span class="text-gray-600">Միջոցառման ամսաթիվ:</span>
                                    <span class="ml-2">{{ formatDate(order.event_date) }}</span>
                                </div>
                                <div class="text-sm">
                                    <span class="text-gray-600">Գին:</span>
                                    <span class="font-semibold text-indigo-600 ml-2">{{ formatPrice(order.price) }}</span>
                                </div>
                                <div class="text-sm">
                                    <span class="text-gray-600">Պատվերի ամսաթիվ:</span>
                                    <span class="ml-2">{{ formatDate(order.created_at) }}</span>
                                </div>
                            </div>

                            <div class="mt-4 pt-4 border-t border-gray-200 space-y-2">
                                <Link
                                    :href="route('customer.orders.show', order.id)"
                                    class="block w-full text-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
                                >
                                    Դիտել Մանրամասները
                                </Link>
                                <a
                                    v-if="order.invitation"
                                    :href="`/invite/${order.invitation.unique_code}`"
                                    target="_blank"
                                    class="block w-full text-center px-4 py-2 bg-purple-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-purple-700 focus:bg-purple-700 active:bg-purple-900 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 transition ease-in-out duration-150"
                                >
                                    Դիտել Հրավերը
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

