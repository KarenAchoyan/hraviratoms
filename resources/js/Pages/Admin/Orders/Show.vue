<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link, router } from '@inertiajs/vue3';

const props = defineProps({
    order: Object,
});

const statusForm = useForm({
    status: props.order.status,
});

const updateStatus = () => {
    statusForm.patch(route('admin.orders.updateStatus', props.order.id), {
        preserveScroll: true,
    });
};

const formatPrice = (price) => {
    return new Intl.NumberFormat('hy-AM', {
        style: 'currency',
        currency: 'AMD',
        minimumFractionDigits: 0
    }).format(price);
};

const formatDate = (date) => {
    if (!date) return '-';
    return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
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
</script>

<template>
    <Head title="Order Details" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Order #{{ order.id }}</h2>
                <div class="flex items-center space-x-4">
                    <Link
                        :href="route('admin.orders.edit', order.id)"
                        class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700"
                    >
                        Խմբագրել Դիզայնը
                    </Link>
                    <a
                        :href="route('admin.orders.index')"
                        class="text-gray-600 hover:text-gray-900"
                    >
                        ← Վերադառնալ Պատվերներին
                    </a>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
                <!-- Success Message -->
                <div v-if="$page.props.flash?.success" class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ $page.props.flash.success }}
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 space-y-6">
                        <!-- Order Status -->
                        <div class="border-b border-gray-200 pb-4">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Կարգավիճակ</h3>
                            <form @submit.prevent="updateStatus" class="flex items-center space-x-4">
                                <select
                                    v-model="statusForm.status"
                                    class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                >
                                    <option value="pending">Սպասման մեջ</option>
                                    <option value="completed">Ավարտված</option>
                                    <option value="cancelled">Չեղարկված</option>
                                </select>
                                <button
                                    type="submit"
                                    :disabled="statusForm.processing"
                                    class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 disabled:opacity-50"
                                >
                                    <span v-if="statusForm.processing">Պահպանվում է...</span>
                                    <span v-else>Թարմացնել Կարգավիճակը</span>
                                </button>
                                <span 
                                    :class="getStatusColor(order.status)"
                                    class="px-3 py-1 text-sm font-semibold rounded-full"
                                >
                                    Ներկա: {{ order.status }}
                                </span>
                            </form>
                        </div>

                        <!-- Customer Information -->
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Հաճախորդի Տեղեկություն</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Անուն</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ order.name }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Էլ. Փոստ</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ order.email }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Հեռախոս</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ order.phone }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Միջոցառման Ամսաթիվ</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ formatDate(order.event_date) }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Template Information -->
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Template Information</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Template Name</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ order.template?.name || 'N/A' }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Category</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ order.template?.category || '-' }}</p>
                                </div>
                                <div v-if="order.template?.path">
                                    <label class="block text-sm font-medium text-gray-500">Path</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ order.template.path }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Price</label>
                                    <p class="mt-1 text-sm font-semibold text-gray-900">{{ formatPrice(order.price) }}</p>
                                </div>
                            </div>
                            <div v-if="order.template?.image_url" class="mt-4">
                                <label class="block text-sm font-medium text-gray-500 mb-2">Template Image</label>
                                <img :src="order.template.image_url" :alt="order.template.name" class="h-48 w-48 object-cover rounded">
                            </div>
                        </div>

                        <!-- Images -->
                        <div v-if="order.images && order.images.length > 0">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Նկարներ</h3>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                <div
                                    v-for="(imageUrl, index) in order.images"
                                    :key="index"
                                    class="relative"
                                >
                                    <img
                                        :src="imageUrl"
                                        :alt="`Image ${index + 1}`"
                                        class="w-full h-48 object-cover rounded-lg border border-gray-300"
                                    />
                                </div>
                            </div>
                        </div>

                        <!-- Additional Details -->
                        <div v-if="order.details">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Additional Details</h3>
                            <p class="text-sm text-gray-700 whitespace-pre-wrap">{{ order.details }}</p>
                        </div>

                        <!-- Invitation URL -->
                        <div v-if="order.invitation" class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Հրավերի Հղումներ</h3>
                            <div class="space-y-2">
                                <div v-if="order.invitation.custom_url" class="flex items-center gap-2">
                                    <label class="text-sm font-medium text-gray-700 w-32">Հատուկ URL:</label>
                                    <input
                                        type="text"
                                        :value="`/invite/${order.invitation.custom_url}`"
                                        readonly
                                        class="flex-1 rounded-md border-blue-300 bg-white shadow-sm text-sm"
                                    />
                                    <a
                                        :href="`/invite/${order.invitation.custom_url}`"
                                        target="_blank"
                                        class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 text-sm"
                                    >
                                        Դիտել
                                    </a>
                                </div>
                                <div class="flex items-center gap-2">
                                    <label class="text-sm font-medium text-gray-700 w-32">Ինքնակառավարվող:</label>
                                    <input
                                        type="text"
                                        :value="`/invite/${order.invitation.unique_code}`"
                                        readonly
                                        class="flex-1 rounded-md border-blue-300 bg-white shadow-sm text-sm"
                                    />
                                    <a
                                        :href="`/invite/${order.invitation.unique_code}`"
                                        target="_blank"
                                        class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 text-sm"
                                    >
                                        Դիտել
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Order Metadata -->
                        <div class="border-t border-gray-200 pt-4">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Order Information</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Order ID</label>
                                    <p class="mt-1 text-sm text-gray-900">#{{ order.id }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Order Date</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ formatDate(order.created_at) }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Last Updated</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ formatDate(order.updated_at) }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Total Amount</label>
                                    <p class="mt-1 text-lg font-semibold text-gray-900">{{ formatPrice(order.price) }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

