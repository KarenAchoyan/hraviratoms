<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    invitation: Object,
});

const attendingRsvps = computed(() => {
    return props.invitation?.rsvps?.filter(rsvp => rsvp.attending) || [];
});

const notAttendingRsvps = computed(() => {
    return props.invitation?.rsvps?.filter(rsvp => !rsvp.attending) || [];
});

const totalAttending = computed(() => {
    return attendingRsvps.value.reduce((sum, rsvp) => sum + (rsvp.guest_count || 1), 0);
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

const getGuestOfLabel = (guestOf) => {
    if (!guestOf) return '';
    return guestOf === 'bride' ? 'Հարսի կողմից' : 'Փեսայի կողմից';
};
</script>

<template>
    <Head title="Հրավերի Պատասխաններ" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Հրավերի Պատասխաններ
                </h2>
                <Link
                    :href="route('my-invitations')"
                    class="text-sm text-indigo-600 hover:text-indigo-800"
                >
                    ← Վերադառնալ
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Invitation Info -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">
                            {{ invitation?.order?.template?.name || 'Հրավեր' }}
                        </h3>
                        <p class="text-gray-600 mb-4">
                            Միջոցառման ամսաթիվ: {{ formatDate(invitation?.order?.event_date) }}
                        </p>
                        <div class="flex gap-4 text-sm">
                            <div>
                                <span class="text-gray-600">Հրավերի կոդ:</span>
                                <span class="font-mono font-semibold ml-2">{{ invitation?.unique_code }}</span>
                            </div>
                            <div>
                                <span class="text-gray-600">Կարգավիճակ:</span>
                                <span
                                    :class="invitation?.is_active ? 'text-green-600' : 'text-gray-600'"
                                    class="font-semibold ml-2"
                                >
                                    {{ invitation?.is_active ? 'Ակտիվ' : 'Անակտիվ' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Statistics -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    <div class="bg-green-50 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <div class="text-2xl font-bold text-green-600">{{ totalAttending }}</div>
                            <div class="text-sm text-gray-600 mt-1">Ընդամենը գալու են</div>
                        </div>
                    </div>
                    <div class="bg-blue-50 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <div class="text-2xl font-bold text-blue-600">{{ attendingRsvps.length }}</div>
                            <div class="text-sm text-gray-600 mt-1">Պատասխաններ (գալու են)</div>
                        </div>
                    </div>
                    <div class="bg-red-50 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <div class="text-2xl font-bold text-red-600">{{ notAttendingRsvps.length }}</div>
                            <div class="text-sm text-gray-600 mt-1">Պատասխաններ (չեն գալու)</div>
                        </div>
                    </div>
                </div>

                <!-- Attending Guests -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">
                            Գալու են ({{ attendingRsvps.length }})
                        </h3>
                    </div>
                    <div v-if="attendingRsvps.length === 0" class="p-6 text-center text-gray-500">
                        <p>Դեռ պատասխաններ չկան</p>
                    </div>
                    <div v-else class="divide-y divide-gray-200">
                        <div
                            v-for="rsvp in attendingRsvps"
                            :key="rsvp.id"
                            class="p-6 hover:bg-gray-50 transition-colors"
                        >
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <div class="flex items-center gap-3 mb-2">
                                        <h4 class="text-lg font-semibold text-gray-900">{{ rsvp.name }}</h4>
                                        <span
                                            v-if="rsvp.guest_of"
                                            class="px-2 py-1 text-xs font-semibold rounded bg-purple-100 text-purple-800"
                                        >
                                            {{ getGuestOfLabel(rsvp.guest_of) }}
                                        </span>
                                    </div>
                                    <div class="text-sm text-gray-600 space-y-1">
                                        <div v-if="rsvp.guest_count > 1">
                                            <span class="font-semibold">{{ rsvp.guest_count }}</span> հոգի
                                        </div>
                                        <div v-if="rsvp.phone">
                                            <span>Հեռախոս:</span> {{ rsvp.phone }}
                                        </div>
                                        <div v-if="rsvp.email">
                                            <span>Էլ. փոստ:</span> {{ rsvp.email }}
                                        </div>
                                        <div v-if="rsvp.message" class="mt-2 text-gray-700 italic">
                                            "{{ rsvp.message }}"
                                        </div>
                                    </div>
                                </div>
                                <div class="text-sm text-gray-500">
                                    {{ formatDate(rsvp.created_at) }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Not Attending Guests -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">
                            Չեն գալու ({{ notAttendingRsvps.length }})
                        </h3>
                    </div>
                    <div v-if="notAttendingRsvps.length === 0" class="p-6 text-center text-gray-500">
                        <p>Դեռ պատասխաններ չկան</p>
                    </div>
                    <div v-else class="divide-y divide-gray-200">
                        <div
                            v-for="rsvp in notAttendingRsvps"
                            :key="rsvp.id"
                            class="p-6 hover:bg-gray-50 transition-colors"
                        >
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <div class="flex items-center gap-3 mb-2">
                                        <h4 class="text-lg font-semibold text-gray-900">{{ rsvp.name }}</h4>
                                        <span
                                            v-if="rsvp.guest_of"
                                            class="px-2 py-1 text-xs font-semibold rounded bg-purple-100 text-purple-800"
                                        >
                                            {{ getGuestOfLabel(rsvp.guest_of) }}
                                        </span>
                                    </div>
                                    <div class="text-sm text-gray-600 space-y-1">
                                        <div v-if="rsvp.phone">
                                            <span>Հեռախոս:</span> {{ rsvp.phone }}
                                        </div>
                                        <div v-if="rsvp.email">
                                            <span>Էլ. փոստ:</span> {{ rsvp.email }}
                                        </div>
                                        <div v-if="rsvp.message" class="mt-2 text-gray-700 italic">
                                            "{{ rsvp.message }}"
                                        </div>
                                    </div>
                                </div>
                                <div class="text-sm text-gray-500">
                                    {{ formatDate(rsvp.created_at) }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

