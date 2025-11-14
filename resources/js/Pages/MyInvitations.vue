<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    invitations: Array,
});

const formatDate = (date) => {
    if (!date) return '-';
    return new Date(date).toLocaleDateString('hy-AM', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
};

const getTotalAttending = (invitation) => {
    return invitation.rsvps
        .filter(rsvp => rsvp.attending)
        .reduce((sum, rsvp) => sum + (rsvp.guest_count || 1), 0);
};

const getTotalNotAttending = (invitation) => {
    return invitation.rsvps
        .filter(rsvp => !rsvp.attending)
        .length;
};
</script>

<template>
    <Head title="Իմ Հրավերները" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Իմ Հրավերները</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div v-if="invitations.length === 0" class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-center text-gray-500">
                        <p class="text-lg">Դուք դեռ չունեք հրավերներ</p>
                    </div>
                </div>

                <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div
                        v-for="invitation in invitations"
                        :key="invitation.id"
                        class="bg-white overflow-hidden shadow-sm sm:rounded-lg hover:shadow-md transition-shadow"
                    >
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900">
                                        {{ invitation.order?.template?.name || 'Հրավեր' }}
                                    </h3>
                                    <p class="text-sm text-gray-500 mt-1">
                                        {{ formatDate(invitation.order?.event_date) }}
                                    </p>
                                </div>
                                <span
                                    :class="invitation.is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'"
                                    class="px-2 py-1 text-xs font-semibold rounded"
                                >
                                    {{ invitation.is_active ? 'Ակտիվ' : 'Անակտիվ' }}
                                </span>
                            </div>

                            <div class="space-y-2 mb-4">
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Գալու են:</span>
                                    <span class="font-semibold text-green-600">
                                        {{ getTotalAttending(invitation) }} հոգի
                                    </span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Չեն գալու:</span>
                                    <span class="font-semibold text-red-600">
                                        {{ getTotalNotAttending(invitation) }} հոգի
                                    </span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">Ընդամենը պատասխաններ:</span>
                                    <span class="font-semibold text-gray-900">
                                        {{ invitation.rsvps?.length || 0 }}
                                    </span>
                                </div>
                            </div>

                            <div class="mt-4 pt-4 border-t border-gray-200">
                                <Link
                                    :href="route('invitation.responses', invitation.unique_code)"
                                    class="inline-flex items-center justify-center w-full px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
                                >
                                    Դիտել Պատասխանները
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

