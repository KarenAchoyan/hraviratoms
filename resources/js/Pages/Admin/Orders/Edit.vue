<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link, router } from '@inertiajs/vue3';
import { ref, onMounted, nextTick, toRaw, watch, reactive } from 'vue';

const props = defineProps({
    order: Object,
});

// Order form
const orderForm = useForm({
    name: props.order.name || '',
    phone: props.order.phone || '',
    email: props.order.email || '',
    event_date: props.order.event_date || '',
    details: props.order.details || '',
    status: props.order.status || 'pending',
    images: props.order.images || [],
});

// Order images management
const newOrderImages = ref([]);
const orderImagePreviews = ref([]);

// Default invitation data structure
const getDefaultInvitationData = () => ({
    groom_name: '',
    bride_name: '',
    event_date: '',
    event_time: '',
    ceremony: {
        time: '',
        location: '',
        address: '',
        image: '',
        map_coords: '',
    },
    reception: {
        time: '',
        location: '',
        address: '',
        image: '',
        map_coords: '',
    },
    background_image: '',
    closing_image: '',
    other_images: [],
    rsvp_deadline: '',
});

// Helper function to safely get invitation data from server
const getInvitationData = () => {
    const defaultData = getDefaultInvitationData();

    try {
        const invitation = props.order?.invitation;
        if (!invitation) {
            console.log('No invitation found, returning default data');
            return defaultData;
        }

        // Safely check if data property exists
        if (!Object.prototype.hasOwnProperty.call(invitation, 'data')) {
            console.log('No data property in invitation, returning default data');
            return defaultData;
        }

        // Safely get data value
        const dataValue = invitation.data;
        
        // Safety checks
        if (!dataValue || typeof dataValue === 'function' || typeof dataValue !== 'object') {
            console.log('Invalid data value, returning default data', { type: typeof dataValue });
            return defaultData;
        }

        // Convert Proxy to plain object
        const plainData = toRaw(dataValue);
        
        console.log('=== GETTING INVITATION DATA ===');
        console.log('Raw data from server:', {
            groom_name: plainData.groom_name,
            bride_name: plainData.bride_name,
            background_image: plainData.background_image,
            closing_image: plainData.closing_image,
            ceremony: plainData.ceremony,
            reception: plainData.reception,
        });

        // Safely extract nested objects
        const ceremonyData = plainData.ceremony && typeof plainData.ceremony === 'object' 
            ? toRaw(plainData.ceremony) 
            : null;
        const receptionData = plainData.reception && typeof plainData.reception === 'object'
            ? toRaw(plainData.reception)
            : null;

        // Helper function to safely check if a value is a non-empty string
        const isNonEmptyString = (value) => {
            return typeof value === 'string' && value.trim() !== '';
        };
        
        // Merge server data with defaults - use server value if exists and not empty, otherwise use default
        const result = {
            groom_name: isNonEmptyString(plainData.groom_name) ? plainData.groom_name : defaultData.groom_name,
            bride_name: isNonEmptyString(plainData.bride_name) ? plainData.bride_name : defaultData.bride_name,
            event_date: isNonEmptyString(plainData.event_date) ? plainData.event_date : defaultData.event_date,
            event_time: isNonEmptyString(plainData.event_time) ? plainData.event_time : defaultData.event_time,
            rsvp_deadline: isNonEmptyString(plainData.rsvp_deadline) ? plainData.rsvp_deadline : defaultData.rsvp_deadline,
            background_image: (plainData.background_image && plainData.background_image !== '') ? plainData.background_image : defaultData.background_image,
            closing_image: (plainData.closing_image && plainData.closing_image !== '') ? plainData.closing_image : defaultData.closing_image,
            other_images: Array.isArray(plainData.other_images) && plainData.other_images.length > 0 ? plainData.other_images : defaultData.other_images,
            ceremony: {
                time: isNonEmptyString(ceremonyData?.time) ? ceremonyData.time : defaultData.ceremony.time,
                location: isNonEmptyString(ceremonyData?.location) ? ceremonyData.location : defaultData.ceremony.location,
                address: isNonEmptyString(ceremonyData?.address) ? ceremonyData.address : defaultData.ceremony.address,
                image: (ceremonyData?.image && ceremonyData.image !== '') ? ceremonyData.image : defaultData.ceremony.image,
                map_coords: isNonEmptyString(ceremonyData?.map_coords) ? ceremonyData.map_coords : defaultData.ceremony.map_coords,
            },
            reception: {
                time: isNonEmptyString(receptionData?.time) ? receptionData.time : defaultData.reception.time,
                location: isNonEmptyString(receptionData?.location) ? receptionData.location : defaultData.reception.location,
                address: isNonEmptyString(receptionData?.address) ? receptionData.address : defaultData.reception.address,
                image: (receptionData?.image && receptionData.image !== '') ? receptionData.image : defaultData.reception.image,
                map_coords: isNonEmptyString(receptionData?.map_coords) ? receptionData.map_coords : defaultData.reception.map_coords,
            },
        };
        
        console.log('=== PROCESSED DATA ===');
        console.log('Final result:', {
            groom_name: result.groom_name,
            bride_name: result.bride_name,
            background_image: result.background_image,
            closing_image: result.closing_image,
            ceremony_image: result.ceremony.image,
            reception_image: result.reception.image,
        });
        console.log('Default data used:', {
            groom_name: result.groom_name === defaultData.groom_name,
            bride_name: result.bride_name === defaultData.bride_name,
        });
        
        return result;
    } catch (error) {
        console.error('Error getting invitation data:', error);
        return defaultData;
    }
};

// Initialize invitation form with default data
// Will be updated with server data in onMounted
const invitationForm = useForm({
    data: getDefaultInvitationData(),
});

// Ensure nested objects always exist
const ensureNestedObjects = () => {
    if (!invitationForm.data.ceremony) {
        invitationForm.data.ceremony = {
            time: '',
            location: '',
            address: '',
            image: '',
            map_coords: '',
        };
    }
    if (!invitationForm.data.reception) {
        invitationForm.data.reception = {
            time: '',
            location: '',
            address: '',
            image: '',
            map_coords: '',
        };
    }
};

// Ensure nested objects immediately
ensureNestedObjects();

// Custom URL management
const customUrl = ref(props.order?.invitation?.custom_url || '');

// Invitation images management
const invitationImagePreviews = ref([]);
const uploadProgress = ref({}); // Track upload progress per field
const uploadSuccess = ref({}); // Track success state per field

// Helper to check if an image is uploading
const isImageUploading = (field) => {
    return invitationImagePreviews.value.some(img => img.field === field && img.uploading);
};

// Helper to get upload progress
const getUploadProgress = (field) => {
    return uploadProgress.value[field] || 0;
};

// Helper to check if upload was successful
const isUploadSuccess = (field) => {
    return uploadSuccess.value[field] || false;
};

// Update invitation form from server data
const updateInvitationFormFromServer = () => {
    try {
        const freshData = getInvitationData();
        ensureNestedObjects();
        
        console.log('=== UPDATING FORM FROM SERVER ===');
        console.log('Fresh data received:', {
            groom_name: freshData.groom_name,
            bride_name: freshData.bride_name,
            background_image: freshData.background_image,
            closing_image: freshData.closing_image,
            ceremony_image: freshData.ceremony?.image,
            reception_image: freshData.reception?.image,
        });
        
        // Update all form fields - ALWAYS assign (use freshData value directly)
        // Top-level fields
        invitationForm.data.groom_name = freshData.groom_name !== undefined ? freshData.groom_name : '';
        invitationForm.data.bride_name = freshData.bride_name !== undefined ? freshData.bride_name : '';
        invitationForm.data.event_date = freshData.event_date !== undefined ? freshData.event_date : '';
        invitationForm.data.event_time = freshData.event_time !== undefined ? freshData.event_time : '';
        invitationForm.data.rsvp_deadline = freshData.rsvp_deadline !== undefined ? freshData.rsvp_deadline : '';
        invitationForm.data.background_image = freshData.background_image !== undefined ? freshData.background_image : '';
        invitationForm.data.closing_image = freshData.closing_image !== undefined ? freshData.closing_image : '';
        invitationForm.data.other_images = Array.isArray(freshData.other_images) ? freshData.other_images : [];
        
        // Ensure nested objects exist
        if (!invitationForm.data.ceremony) {
            invitationForm.data.ceremony = {};
        }
        if (!invitationForm.data.reception) {
            invitationForm.data.reception = {};
        }
        
        // Update ceremony fields - ALWAYS assign
        invitationForm.data.ceremony.time = freshData.ceremony?.time !== undefined ? freshData.ceremony.time : '';
        invitationForm.data.ceremony.location = freshData.ceremony?.location !== undefined ? freshData.ceremony.location : '';
        invitationForm.data.ceremony.address = freshData.ceremony?.address !== undefined ? freshData.ceremony.address : '';
        invitationForm.data.ceremony.image = freshData.ceremony?.image !== undefined ? freshData.ceremony.image : '';
        invitationForm.data.ceremony.map_coords = freshData.ceremony?.map_coords !== undefined ? freshData.ceremony.map_coords : '';
        
        // Update reception fields - ALWAYS assign
        invitationForm.data.reception.time = freshData.reception?.time !== undefined ? freshData.reception.time : '';
        invitationForm.data.reception.location = freshData.reception?.location !== undefined ? freshData.reception.location : '';
        invitationForm.data.reception.address = freshData.reception?.address !== undefined ? freshData.reception.address : '';
        invitationForm.data.reception.image = freshData.reception?.image !== undefined ? freshData.reception.image : '';
        invitationForm.data.reception.map_coords = freshData.reception?.map_coords !== undefined ? freshData.reception.map_coords : '';
        
        console.log('=== FORM UPDATED ===');
        console.log('Form data after update:', {
            groom_name: invitationForm.data.groom_name,
            bride_name: invitationForm.data.bride_name,
            background_image: invitationForm.data.background_image,
            closing_image: invitationForm.data.closing_image,
            ceremony_image: invitationForm.data.ceremony?.image,
            reception_image: invitationForm.data.reception?.image,
        });
        
        // Debug: Check if values are actually in the form
        console.log('=== VERIFICATION ===');
        console.log('Direct form access:', {
            groom_name: invitationForm.data.groom_name,
            bride_name: invitationForm.data.bride_name,
        });
    } catch (error) {
        console.error('Error updating form from server:', error);
        ensureNestedObjects();
    }
};

// Update form on mount - ensures data is displayed
onMounted(() => {
    console.log('Component mounted', {
        hasOrder: !!props.order,
        hasInvitation: !!props.order?.invitation,
        invitationId: props.order?.invitation?.id,
    });
    
    ensureNestedObjects();
    
    // Initialize custom URL
    if (props.order?.invitation?.custom_url) {
        customUrl.value = props.order.invitation.custom_url;
    }
    
    // Update form with fresh data from server
    updateInvitationFormFromServer();
});

// Format price
const formatPrice = (price) => {
    return new Intl.NumberFormat('hy-AM', {
        style: 'currency',
        currency: 'AMD',
        minimumFractionDigits: 0
    }).format(price);
};

// Order image handlers
const handleOrderImageSelect = (event) => {
    const files = Array.from(event.target.files);
    newOrderImages.value = [...newOrderImages.value, ...files];
    
    files.forEach(file => {
        const reader = new FileReader();
        reader.onload = (e) => {
            orderImagePreviews.value.push({
                file: file,
                url: e.target.result,
            });
        };
        reader.readAsDataURL(file);
    });
    
    event.target.value = '';
};

const removeOrderImagePreview = (index) => {
    orderImagePreviews.value.splice(index, 1);
    newOrderImages.value.splice(index, 1);
};

const removeOrderImage = (imageUrl) => {
    router.delete(route('admin.orders.deleteImage', props.order.id), {
        data: { image_url: imageUrl },
        preserveScroll: true,
        onSuccess: () => {
            orderForm.images = orderForm.images.filter(img => img !== imageUrl);
        },
    });
};

// Submit order form
const submitOrder = () => {
    orderForm.transform((data) => ({
        ...data,
        new_images: newOrderImages.value,
    })).put(route('admin.orders.update', props.order.id), {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            newOrderImages.value = [];
            orderImagePreviews.value = [];
        },
    });
};

// Invitation image handlers
const handleInvitationImageSelect = (event, field) => {
    const file = event.target.files[0];
    if (!file) return;
    
    // Validate file type
    if (!file.type.startsWith('image/')) {
        showNotification('Խնդրում ենք ընտրել նկարի ֆայլ', 'error');
        event.target.value = '';
        return;
    }
    
    // Validate file size (max 10MB)
    if (file.size > 10 * 1024 * 1024) {
        showNotification('Նկարի չափը չպետք է գերազանցի 10MB', 'error');
        event.target.value = '';
        return;
    }
    
    // Reset success state for this field
    uploadSuccess.value[field] = false;
    uploadProgress.value[field] = 0;
    
    ensureNestedObjects();
    
    // Show preview immediately - this will replace old image
    const reader = new FileReader();
    reader.onload = (e) => {
        const previewUrl = e.target.result;
        // Immediately update the form to show new preview (replaces old image)
        if (field.includes('.')) {
            const [parent, child] = field.split('.');
            if (!invitationForm.data[parent]) {
                invitationForm.data[parent] = {};
            }
            // Replace old image with new preview
            invitationForm.data[parent][child] = previewUrl;
        } else {
            // Replace old image with new preview
            invitationForm.data[field] = previewUrl;
        }
    };
    reader.onerror = () => {
        showNotification('Սխալ նկարը կարդալիս', 'error');
        event.target.value = '';
    };
    reader.readAsDataURL(file);
    
    // Upload image immediately (old image will be deleted on server)
    uploadInvitationImage(file, field);
    
    event.target.value = '';
};

// Notification system
const notification = ref({ show: false, message: '', type: 'info' });

const showNotification = (message, type = 'success') => {
    notification.value = { show: true, message, type };
    setTimeout(() => {
        notification.value.show = false;
    }, 3000);
};

// Upload invitation image immediately
const uploadInvitationImage = (file, field) => {
    if (!props.order.invitation?.id) {
        alert('Սխալ: Հրավերի ID-ն բացակայում է');
        return;
    }
    
    // Store file for upload tracking
    const existingIndex = invitationImagePreviews.value.findIndex(img => img.field === field);
    if (existingIndex > -1) {
        invitationImagePreviews.value[existingIndex].file = file;
        invitationImagePreviews.value[existingIndex].uploading = true;
    } else {
        invitationImagePreviews.value.push({ field, file, uploading: true });
    }
    
    // Get current form data - we send only text fields (images are handled separately via file upload)
    const formData = invitationForm.data;
    const plainData = {
        groom_name: formData.groom_name ?? '',
        bride_name: formData.bride_name ?? '',
        event_date: formData.event_date ?? '',
        event_time: formData.event_time ?? '',
        ceremony: {
            time: formData.ceremony?.time ?? '',
            location: formData.ceremony?.location ?? '',
            address: formData.ceremony?.address ?? '',
            // DO NOT send image - it comes from file upload
            map_coords: formData.ceremony?.map_coords ?? '',
        },
        reception: {
            time: formData.reception?.time ?? '',
            location: formData.reception?.location ?? '',
            address: formData.reception?.address ?? '',
            // DO NOT send image - it comes from file upload
            map_coords: formData.reception?.map_coords ?? '',
        },
        // DO NOT send image fields - they come from file uploads
        other_images: Array.isArray(formData.other_images) ? formData.other_images : [],
        rsvp_deadline: formData.rsvp_deadline ?? '',
    };
    
    console.log('Starting image upload', {
        field,
        fileName: file.name,
        fileSize: file.size,
        fileType: file.type,
        invitationId: props.order.invitation.id,
        plainDataKeys: Object.keys(plainData),
    });
    
    // Upload using Inertia router with FormData
    router.put(route('admin.invitations.updateData', props.order.invitation.id), {
        data: JSON.stringify(plainData),
        new_images: [file],
        image_fields: [field],
    }, {
        forceFormData: true,
        preserveScroll: true,
        onStart: () => {
            console.log('Upload started for field:', field);
            const index = invitationImagePreviews.value.findIndex(img => img.field === field);
            if (index > -1) {
                invitationImagePreviews.value[index].uploading = true;
            }
            uploadProgress.value[field] = 10; // Start at 10%
            uploadSuccess.value[field] = false;
            
            // Simulate progress (since Inertia doesn't provide real progress)
            const progressInterval = setInterval(() => {
                if (uploadProgress.value[field] < 90) {
                    uploadProgress.value[field] += 10;
                } else {
                    clearInterval(progressInterval);
                }
            }, 200);
        },
        onSuccess: (page) => {
            console.log('Upload successful for field:', field);
            
            // Complete progress
            uploadProgress.value[field] = 100;
            uploadSuccess.value[field] = true;
            
            // Store the current preview URL (data URL) before reload
            let currentPreviewUrl = null;
            if (field.includes('.')) {
                const [parent, child] = field.split('.');
                currentPreviewUrl = invitationForm.data[parent]?.[child];
            } else {
                currentPreviewUrl = invitationForm.data[field];
            }
            
            // Mark as uploaded immediately
            const index = invitationImagePreviews.value.findIndex(img => img.field === field);
            if (index > -1) {
                invitationImagePreviews.value[index].uploading = false;
            }
            
            // Show success notification
            showNotification('Նկարը հաջողությամբ բեռնվեց', 'success');
            
            // Reload to get fresh data from server with new image URL
            router.reload({
                only: ['order'],
                preserveScroll: true,
                onSuccess: () => {
                    console.log('=== RELOAD SUCCESS ===');
                    console.log('Reloaded order:', {
                        hasInvitation: !!props.order?.invitation,
                        invitationId: props.order?.invitation?.id,
                    });
                    
                    // Wait a bit for props to update
                    setTimeout(() => {
                        nextTick(() => {
                            console.log('Updating form after reload...');
                            
                            // Update custom URL from server
                            if (props.order?.invitation?.custom_url) {
                                customUrl.value = props.order.invitation.custom_url;
                            }
                            
                            // Get fresh data from server
                            const freshData = getInvitationData();
                            
                            // Get the new image URL from server
                            let newImageUrl = null;
                            if (field.includes('.')) {
                                const [parent, child] = field.split('.');
                                newImageUrl = freshData[parent]?.[child];
                            } else {
                                newImageUrl = freshData[field];
                            }
                            
                            console.log('Image URLs:', {
                                field,
                                currentPreview: currentPreviewUrl?.substring(0, 50),
                                newServerUrl: newImageUrl,
                            });
                            
                            // Update all form fields, but preserve preview for uploaded image if server doesn't have it yet
                            
                            // Update all fields except the uploaded image
                            invitationForm.data.groom_name = freshData.groom_name !== undefined ? freshData.groom_name : invitationForm.data.groom_name;
                            invitationForm.data.bride_name = freshData.bride_name !== undefined ? freshData.bride_name : invitationForm.data.bride_name;
                            invitationForm.data.event_date = freshData.event_date !== undefined ? freshData.event_date : invitationForm.data.event_date;
                            invitationForm.data.event_time = freshData.event_time !== undefined ? freshData.event_time : invitationForm.data.event_time;
                            invitationForm.data.rsvp_deadline = freshData.rsvp_deadline !== undefined ? freshData.rsvp_deadline : invitationForm.data.rsvp_deadline;
                            invitationForm.data.other_images = Array.isArray(freshData.other_images) ? freshData.other_images : invitationForm.data.other_images;
                            
                            // Update ceremony fields
                            if (freshData.ceremony) {
                                if (!invitationForm.data.ceremony) {
                                    invitationForm.data.ceremony = {};
                                }
                                if (field !== 'ceremony.image') {
                                    invitationForm.data.ceremony.time = freshData.ceremony.time !== undefined ? freshData.ceremony.time : invitationForm.data.ceremony.time;
                                    invitationForm.data.ceremony.location = freshData.ceremony.location !== undefined ? freshData.ceremony.location : invitationForm.data.ceremony.location;
                                    invitationForm.data.ceremony.address = freshData.ceremony.address !== undefined ? freshData.ceremony.address : invitationForm.data.ceremony.address;
                                    invitationForm.data.ceremony.map_coords = freshData.ceremony.map_coords !== undefined ? freshData.ceremony.map_coords : invitationForm.data.ceremony.map_coords;
                                }
                            }
                            
                            // Update reception fields
                            if (freshData.reception) {
                                if (!invitationForm.data.reception) {
                                    invitationForm.data.reception = {};
                                }
                                if (field !== 'reception.image') {
                                    invitationForm.data.reception.time = freshData.reception.time !== undefined ? freshData.reception.time : invitationForm.data.reception.time;
                                    invitationForm.data.reception.location = freshData.reception.location !== undefined ? freshData.reception.location : invitationForm.data.reception.location;
                                    invitationForm.data.reception.address = freshData.reception.address !== undefined ? freshData.reception.address : invitationForm.data.reception.address;
                                    invitationForm.data.reception.map_coords = freshData.reception.map_coords !== undefined ? freshData.reception.map_coords : invitationForm.data.reception.map_coords;
                                }
                            }
                            
                            // Update image fields - only if server has valid URL (not data URL or empty)
                            if (field !== 'background_image' && freshData.background_image && freshData.background_image !== '' && !freshData.background_image.startsWith('data:')) {
                                invitationForm.data.background_image = freshData.background_image;
                            }
                            if (field !== 'closing_image' && freshData.closing_image && freshData.closing_image !== '' && !freshData.closing_image.startsWith('data:')) {
                                invitationForm.data.closing_image = freshData.closing_image;
                            }
                            if (field !== 'ceremony.image' && freshData.ceremony?.image && freshData.ceremony.image !== '' && !freshData.ceremony.image.startsWith('data:')) {
                                invitationForm.data.ceremony.image = freshData.ceremony.image;
                            }
                            if (field !== 'reception.image' && freshData.reception?.image && freshData.reception.image !== '' && !freshData.reception.image.startsWith('data:')) {
                                invitationForm.data.reception.image = freshData.reception.image;
                            }
                            
                            // Update the uploaded image field only if server has valid URL
                            if (newImageUrl && newImageUrl !== '' && !newImageUrl.startsWith('data:')) {
                                // Server has confirmed the image - update with server URL
                                if (field.includes('.')) {
                                    const [parent, child] = field.split('.');
                                    if (!invitationForm.data[parent]) {
                                        invitationForm.data[parent] = {};
                                    }
                                    invitationForm.data[parent][child] = newImageUrl;
                                    console.log('Updated with server URL:', newImageUrl);
                                } else {
                                    invitationForm.data[field] = newImageUrl;
                                    console.log('Updated with server URL:', newImageUrl);
                                }
                            } else {
                                // Server doesn't have the image yet - keep preview
                                console.log('Keeping preview, server URL not ready yet');
                            }
                            
                            // Remove from previews after update
                            const previewIndex = invitationImagePreviews.value.findIndex(img => img.field === field);
                            if (previewIndex > -1) {
                                invitationImagePreviews.value.splice(previewIndex, 1);
                            }
                            
                            // Clear progress after a delay to show success state
                            setTimeout(() => {
                                uploadProgress.value[field] = 0;
                                uploadSuccess.value[field] = false;
                            }, 2000);
                            
                            console.log('=== RELOAD COMPLETE ===');
                        });
                    }, 200);
                },
                onError: (reloadErrors) => {
                    console.error('Reload error:', reloadErrors);
                    // Remove from previews even if reload fails
                    const previewIndex = invitationImagePreviews.value.findIndex(img => img.field === field);
                    if (previewIndex > -1) {
                        invitationImagePreviews.value[previewIndex].uploading = false;
                        invitationImagePreviews.value.splice(previewIndex, 1);
                    }
                },
            });
        },
        onError: (errors) => {
            console.error('Image upload error:', errors);
            console.error('Upload details:', {
                field,
                file: file.name,
                fileSize: file.size,
                fileType: file.type,
                invitationId: props.order.invitation?.id,
            });
            
            // Reset progress
            uploadProgress.value[field] = 0;
            uploadSuccess.value[field] = false;
            
            // Show detailed error message
            let errorMessage = 'Նկարը բեռնելիս սխալ է տեղի ունեցել';
            if (errors) {
                if (typeof errors === 'object') {
                    const errorMessages = Object.values(errors).flat();
                    if (errorMessages.length > 0) {
                        errorMessage = errorMessages.join(', ');
                    } else if (errors.message) {
                        errorMessage = errors.message;
                    }
                } else if (typeof errors === 'string') {
                    errorMessage = errors;
                }
            }
            showNotification(errorMessage, 'error');
            
            // Mark as not uploading and remove from previews
            const index = invitationImagePreviews.value.findIndex(img => img.field === field);
            if (index > -1) {
                invitationImagePreviews.value[index].uploading = false;
                invitationImagePreviews.value.splice(index, 1);
            }
            
            // Reset field - restore previous image if available, or set to empty
            const freshData = getInvitationData();
            if (field.includes('.')) {
                const [parent, child] = field.split('.');
                if (invitationForm.data[parent]) {
                    // Restore from fresh data if available, otherwise empty
                    invitationForm.data[parent][child] = freshData[parent]?.[child] ?? '';
                }
            } else {
                invitationForm.data[field] = freshData[field] ?? '';
            }
        },
        onFinish: () => {
            // Ensure uploading state is cleared
            const index = invitationImagePreviews.value.findIndex(img => img.field === field && img.uploading);
            if (index > -1) {
                invitationImagePreviews.value[index].uploading = false;
            }
            // If progress wasn't completed, reset it
            if (uploadProgress.value[field] < 100 && !uploadSuccess.value[field]) {
                uploadProgress.value[field] = 0;
            }
        },
    });
};

// Remove invitation image
const removeInvitationImage = (fieldPath) => {
    if (!props.order.invitation?.id) {
        alert('Սխալ: Հրավերի ID-ն բացակայում է');
        return;
    }
    
    router.delete(route('admin.invitations.deleteImage', props.order.invitation.id), {
        data: { field_path: fieldPath },
        preserveScroll: true,
        onSuccess: () => {
            // Reload to get fresh data from server
            router.reload({
                only: ['order'],
                preserveScroll: true,
                onSuccess: () => {
                    setTimeout(() => {
                        nextTick(() => {
                            console.log('Updating form after delete reload...');
                            updateInvitationFormFromServer();
                            // Update custom URL from server
                            if (props.order?.invitation?.custom_url) {
                                customUrl.value = props.order.invitation.custom_url;
                            }
                        });
                    }, 100);
                },
            });
        },
    });
};

// Submit invitation form (only text data, images are uploaded immediately)
const submitInvitation = () => {
    const formData = invitationForm.data;
    
    const plainData = {
        groom_name: formData.groom_name ?? '',
        bride_name: formData.bride_name ?? '',
        event_date: formData.event_date ?? '',
        event_time: formData.event_time ?? '',
        ceremony: {
            time: formData.ceremony?.time ?? '',
            location: formData.ceremony?.location ?? '',
            address: formData.ceremony?.address ?? '',
            image: formData.ceremony?.image ?? '',
            map_coords: formData.ceremony?.map_coords ?? '',
        },
        reception: {
            time: formData.reception?.time ?? '',
            location: formData.reception?.location ?? '',
            address: formData.reception?.address ?? '',
            image: formData.reception?.image ?? '',
            map_coords: formData.reception?.map_coords ?? '',
        },
        background_image: formData.background_image ?? '',
        closing_image: formData.closing_image ?? '',
        other_images: Array.isArray(formData.other_images) ? formData.other_images : [],
        rsvp_deadline: formData.rsvp_deadline ?? '',
    };
    
    // Check if there are images that are still uploading
    const hasUploadingImages = invitationImagePreviews.value.some(img => img.uploading);
    
    if (hasUploadingImages) {
        alert('Խնդրում ենք սպասել, մինչև նկարները բեռնվեն...');
        return;
    }
    
    // Check if there are new images that haven't been uploaded yet
    const hasNewImages = invitationImagePreviews.value.some(img => img.file && !img.uploading);
    
    // Validate custom URL
    if (!customUrl.value || !customUrl.value.trim()) {
        alert('Խնդրում ենք մուտքագրել հատուկ URL');
        return;
    }
    
    // Sanitize custom URL (only alphanumeric, hyphens, underscores)
    const sanitizedUrl = customUrl.value.trim().toLowerCase().replace(/[^a-z0-9-_]/g, '');
    if (sanitizedUrl !== customUrl.value.trim().toLowerCase()) {
        if (!confirm(`URL-ը կվերափոխվի "${sanitizedUrl}" ձևաչափին: Համաձայն եք?`)) {
            return;
        }
        customUrl.value = sanitizedUrl;
    }
    
    if (hasNewImages) {
        // Upload remaining images
        const submitData = {
            data: JSON.stringify(plainData),
            custom_url: customUrl.value,
            new_images: invitationImagePreviews.value
                .filter(img => img.file && !img.uploading)
                .map(img => img.file),
            image_fields: invitationImagePreviews.value
                .filter(img => img.file && !img.uploading)
                .map(img => img.field),
        };
        
        router.put(route('admin.invitations.updateData', props.order.invitation?.id), submitData, {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => {
                invitationImagePreviews.value = [];
                invitationForm.clearErrors();
                
                // Reload to get fresh data from server
                router.reload({
                    only: ['order'],
                    preserveScroll: true,
                    onSuccess: () => {
                        setTimeout(() => {
                            nextTick(() => {
                                console.log('Updating form after submit reload...');
                                updateInvitationFormFromServer();
                                // Update custom URL from server
                                if (props.order?.invitation?.custom_url) {
                                    customUrl.value = props.order.invitation.custom_url;
                                }
                            });
                        }, 100);
                    },
                });
            },
            onError: (errors) => {
                console.error('Invitation form errors:', errors);
            },
        });
    } else {
        // Just update text data (no images)
        router.put(route('admin.invitations.updateData', props.order.invitation?.id), {
            data: plainData,
            custom_url: customUrl.value,
        }, {
            preserveScroll: true,
            onSuccess: () => {
                invitationForm.clearErrors();
                
                // Reload to get fresh data from server
                router.reload({
                    only: ['order'],
                    preserveScroll: true,
                    onSuccess: () => {
                        setTimeout(() => {
                            nextTick(() => {
                                console.log('Updating form after submit reload...');
                                updateInvitationFormFromServer();
                                // Update custom URL from server
                                if (props.order?.invitation?.custom_url) {
                                    customUrl.value = props.order.invitation.custom_url;
                                }
                            });
                        }, 100);
                    },
                });
            },
            onError: (errors) => {
                console.error('Invitation form errors:', errors);
            },
        });
    }
};
</script>

<template>
    <Head title="Խմբագրել Պատվերը" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Խմբագրել Պատվեր #{{ order.id }}
                </h2>
                <Link
                    :href="route('admin.orders.show', order.id)"
                    class="text-gray-600 hover:text-gray-900"
                >
                    ← Վերադառնալ
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <!-- Success Message -->
                <div v-if="$page.props.flash?.success" class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ $page.props.flash.success }}
                </div>

                <!-- Notification Toast -->
                <Transition
                    enter-active-class="transition ease-out duration-300"
                    enter-from-class="opacity-0 translate-y-2"
                    enter-to-class="opacity-100 translate-y-0"
                    leave-active-class="transition ease-in duration-200"
                    leave-from-class="opacity-100 translate-y-0"
                    leave-to-class="opacity-0 translate-y-2"
                >
                    <div
                        v-if="notification.show"
                        :class="{
                            'bg-green-500': notification.type === 'success',
                            'bg-red-500': notification.type === 'error',
                            'bg-blue-500': notification.type === 'info',
                        }"
                        class="fixed top-4 right-4 text-white px-6 py-3 rounded-lg shadow-lg z-50 flex items-center gap-3 min-w-[300px]"
                    >
                        <svg v-if="notification.type === 'success'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <svg v-else-if="notification.type === 'error'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        <span class="flex-1">{{ notification.message }}</span>
                        <button @click="notification.show = false" class="text-white hover:text-gray-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </Transition>

                <!-- Order Form -->
                <form @submit.prevent="submitOrder" class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 space-y-6">
                        <h2 class="text-xl font-semibold text-gray-900">Դիզայնի Խմբագրում</h2>
                        
                        <!-- Order Images -->
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Պատվերի Նկարներ</h3>
                            
                            <!-- Existing Images -->
                            <div v-if="orderForm.images && orderForm.images.length > 0" class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Գոյություն Ունեցող Նկարներ
                                </label>
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                    <div
                                        v-for="(imageUrl, index) in orderForm.images"
                                        :key="index"
                                        class="relative group"
                                    >
                                        <img
                                            :src="imageUrl"
                                            :alt="`Image ${index + 1}`"
                                            class="w-full h-32 object-cover rounded-lg border border-gray-300"
                                        />
                                        <button
                                            type="button"
                                            @click="removeOrderImage(imageUrl)"
                                            class="absolute top-2 right-2 bg-red-500 text-white rounded-full p-1 opacity-0 group-hover:opacity-100 transition-opacity"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- New Images Preview -->
                            <div v-if="orderImagePreviews.length > 0" class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Նոր Նկարներ (կավելացվեն)
                                </label>
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                    <div
                                        v-for="(preview, index) in orderImagePreviews"
                                        :key="index"
                                        class="relative group"
                                    >
                                        <img
                                            :src="preview.url"
                                            :alt="`New image ${index + 1}`"
                                            class="w-full h-32 object-cover rounded-lg border border-gray-300"
                                        />
                                        <button
                                            type="button"
                                            @click="removeOrderImagePreview(index)"
                                            class="absolute top-2 right-2 bg-red-500 text-white rounded-full p-1 opacity-0 group-hover:opacity-100 transition-opacity"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Upload New Images -->
                            <div>
                                <label for="new_order_images" class="block text-sm font-medium text-gray-700 mb-2">
                                    Ավելացնել Նոր Նկարներ
                                </label>
                                <input
                                    id="new_order_images"
                                    type="file"
                                    multiple
                                    accept="image/*"
                                    @change="handleOrderImageSelect"
                                    class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100"
                                />
                            </div>
                        </div>

                        <!-- Template Information -->
                        <div class="border-t border-gray-200 pt-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Template Տեղեկություն</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Template Անուն</label>
                                    <p class="mt-1 text-sm text-gray-900">{{ order.template?.name || 'N/A' }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Գին</label>
                                    <p class="mt-1 text-sm font-semibold text-gray-900">{{ formatPrice(order.price) }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex justify-end pt-4 border-t border-gray-200">
                            <button
                                type="submit"
                                :disabled="orderForm.processing"
                                class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50"
                            >
                                <span v-if="orderForm.processing">Պահպանվում է...</span>
                                <span v-else>Պահպանել Պատվերը</span>
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Invitation Data Form -->
                <div v-if="order.invitation" class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Հրավերի Բովանդակություն</h3>
                        
                        <form @submit.prevent="submitInvitation" class="space-y-6">
                            <!-- Couple Names -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="groom_name" class="block text-sm font-medium text-gray-700 mb-2">
                                        Փեսայի Անուն Ազգանուն
                                    </label>
                                    <input
                                        id="groom_name"
                                        type="text"
                                        v-model="invitationForm.data.groom_name"
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    />
                                </div>
                                <div>
                                    <label for="bride_name" class="block text-sm font-medium text-gray-700 mb-2">
                                        Հարսի Անուն Ազգանուն
                                    </label>
                                    <input
                                        id="bride_name"
                                        type="text"
                                        v-model="invitationForm.data.bride_name"
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    />
                                </div>
                            </div>

                            <!-- Event Date and Time -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="event_date" class="block text-sm font-medium text-gray-700 mb-2">
                                        Միջոցառման Ամսաթիվ
                                    </label>
                                    <input
                                        id="event_date"
                                        type="date"
                                        v-model="invitationForm.data.event_date"
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    />
                                </div>
                                <div>
                                    <label for="event_time" class="block text-sm font-medium text-gray-700 mb-2">
                                        Միջոցառման Ժամ
                                    </label>
                                    <input
                                        id="event_time"
                                        type="text"
                                        v-model="invitationForm.data.event_time"
                                        placeholder="17:00"
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    />
                                </div>
                            </div>

                            <!-- Background Image -->
                            <div>
                                <label for="background_image" class="block text-sm font-medium text-gray-700 mb-2">
                                    Հիմնական Նկար (Background)
                                </label>
                                <div v-if="invitationForm.data.background_image" class="mb-2 relative group">
                                    <img
                                        :src="invitationForm.data.background_image"
                                        alt="Background"
                                        class="w-full h-48 object-cover rounded-lg border border-gray-300 transition-all duration-300"
                                        :class="{ 
                                            'opacity-50': isImageUploading('background_image'),
                                            'ring-2 ring-green-500': isUploadSuccess('background_image')
                                        }"
                                    />
                                    <!-- Uploading indicator with progress -->
                                    <div v-if="isImageUploading('background_image')" class="absolute inset-0 flex flex-col items-center justify-center bg-black bg-opacity-60 rounded-lg">
                                        <svg class="animate-spin h-8 w-8 mx-auto mb-2 text-white" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        <p class="text-sm text-white mb-2">Բեռնվում է...</p>
                                        <!-- Progress bar -->
                                        <div class="w-3/4 bg-gray-700 rounded-full h-2 overflow-hidden">
                                            <div 
                                                class="bg-blue-500 h-full transition-all duration-300 ease-out"
                                                :style="{ width: getUploadProgress('background_image') + '%' }"
                                            ></div>
                                        </div>
                                        <p class="text-xs text-white mt-1">{{ getUploadProgress('background_image') }}%</p>
                                    </div>
                                    <!-- Success indicator -->
                                    <div v-if="isUploadSuccess('background_image') && !isImageUploading('background_image')" class="absolute top-2 left-2 bg-green-500 text-white rounded-full p-2 shadow-lg">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                    <button
                                        v-if="!isImageUploading('background_image')"
                                        type="button"
                                        @click="removeInvitationImage('background_image')"
                                        class="absolute top-2 right-2 bg-red-500 text-white rounded-full p-2 opacity-0 group-hover:opacity-100 transition-opacity"
                                    >
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                </div>
                                <input
                                    id="background_image"
                                    type="file"
                                    accept="image/*"
                                    @change="(e) => handleInvitationImageSelect(e, 'background_image')"
                                    :disabled="isImageUploading('background_image')"
                                    class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 disabled:opacity-50"
                                />
                            </div>

                            <!-- Ceremony Section -->
                            <div v-if="invitationForm.data.ceremony" class="border border-gray-200 rounded-lg p-4">
                                <h4 class="text-md font-semibold text-gray-900 mb-4">Պսակադրություն</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Ժամ</label>
                                        <input
                                            type="text"
                                            v-model="invitationForm.data.ceremony.time"
                                            placeholder="13:00"
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Վայր</label>
                                        <input
                                            type="text"
                                            v-model="invitationForm.data.ceremony.location"
                                            placeholder="Սուրբ Սարգիս եկեղեցի"
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                        />
                                    </div>
                                    <div class="md:col-span-2">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Հասցե</label>
                                        <input
                                            type="text"
                                            v-model="invitationForm.data.ceremony.address"
                                            placeholder="ք. Երևան, Խրիմյան Հայրիկ 21"
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Քարտեզի Կոորդինատներ</label>
                                        <input
                                            type="text"
                                            v-model="invitationForm.data.ceremony.map_coords"
                                            placeholder="40.1806,44.5108"
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Նկար</label>
                                        <div v-if="invitationForm.data.ceremony?.image" class="mb-2 relative group">
                                            <img
                                                :src="invitationForm.data.ceremony.image"
                                                alt="Ceremony"
                                                class="w-full h-32 object-cover rounded-lg border border-gray-300 transition-all duration-300"
                                                :class="{ 
                                                    'opacity-50': isImageUploading('ceremony.image'),
                                                    'ring-2 ring-green-500': isUploadSuccess('ceremony.image')
                                                }"
                                            />
                                            <!-- Uploading indicator with progress -->
                                            <div v-if="isImageUploading('ceremony.image')" class="absolute inset-0 flex flex-col items-center justify-center bg-black bg-opacity-60 rounded-lg">
                                                <svg class="animate-spin h-6 w-6 mx-auto mb-1 text-white" fill="none" viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                </svg>
                                                <p class="text-xs text-white mb-1">Բեռնվում է...</p>
                                                <div class="w-2/3 bg-gray-700 rounded-full h-1.5 overflow-hidden">
                                                    <div 
                                                        class="bg-blue-500 h-full transition-all duration-300 ease-out"
                                                        :style="{ width: getUploadProgress('ceremony.image') + '%' }"
                                                    ></div>
                                                </div>
                                            </div>
                                            <!-- Success indicator -->
                                            <div v-if="isUploadSuccess('ceremony.image') && !isImageUploading('ceremony.image')" class="absolute top-1 left-1 bg-green-500 text-white rounded-full p-1 shadow-lg">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                </svg>
                                            </div>
                                            <button
                                                v-if="!isImageUploading('ceremony.image')"
                                                type="button"
                                                @click="removeInvitationImage('ceremony.image')"
                                                class="absolute top-2 right-2 bg-red-500 text-white rounded-full p-1 opacity-0 group-hover:opacity-100 transition-opacity"
                                            >
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                </svg>
                                            </button>
                                        </div>
                                        <input
                                            type="file"
                                            accept="image/*"
                                            @change="(e) => handleInvitationImageSelect(e, 'ceremony.image')"
                                            :disabled="isImageUploading('ceremony.image')"
                                            class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 disabled:opacity-50"
                                        />
                                    </div>
                                </div>
                            </div>

                            <!-- Reception Section -->
                            <div v-if="invitationForm.data.reception" class="border border-gray-200 rounded-lg p-4">
                                <h4 class="text-md font-semibold text-gray-900 mb-4">Հարսանյաց Հանդիսություն</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Ժամ</label>
                                        <input
                                            type="text"
                                            v-model="invitationForm.data.reception.time"
                                            placeholder="17:00"
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Վայր/Ռեստորան</label>
                                        <input
                                            type="text"
                                            v-model="invitationForm.data.reception.location"
                                            placeholder="Latar Hall"
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                        />
                                    </div>
                                    <div class="md:col-span-2">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Հասցե</label>
                                        <input
                                            type="text"
                                            v-model="invitationForm.data.reception.address"
                                            placeholder="ք. Երևան, Նալբանդյան 25/5"
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Քարտեզի Կոորդինատներ</label>
                                        <input
                                            type="text"
                                            v-model="invitationForm.data.reception.map_coords"
                                            placeholder="40.1809,44.5200"
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                        />
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Ռեստորանի Նկար</label>
                                        <div v-if="invitationForm.data.reception?.image" class="mb-2 relative group">
                                            <img
                                                :src="invitationForm.data.reception.image"
                                                alt="Reception"
                                                class="w-full h-32 object-cover rounded-lg border border-gray-300 transition-all duration-300"
                                                :class="{ 
                                                    'opacity-50': isImageUploading('reception.image'),
                                                    'ring-2 ring-green-500': isUploadSuccess('reception.image')
                                                }"
                                            />
                                            <!-- Uploading indicator with progress -->
                                            <div v-if="isImageUploading('reception.image')" class="absolute inset-0 flex flex-col items-center justify-center bg-black bg-opacity-60 rounded-lg">
                                                <svg class="animate-spin h-6 w-6 mx-auto mb-1 text-white" fill="none" viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                </svg>
                                                <p class="text-xs text-white mb-1">Բեռնվում է...</p>
                                                <div class="w-2/3 bg-gray-700 rounded-full h-1.5 overflow-hidden">
                                                    <div 
                                                        class="bg-blue-500 h-full transition-all duration-300 ease-out"
                                                        :style="{ width: getUploadProgress('reception.image') + '%' }"
                                                    ></div>
                                                </div>
                                            </div>
                                            <!-- Success indicator -->
                                            <div v-if="isUploadSuccess('reception.image') && !isImageUploading('reception.image')" class="absolute top-1 left-1 bg-green-500 text-white rounded-full p-1 shadow-lg">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                </svg>
                                            </div>
                                            <button
                                                v-if="!isImageUploading('reception.image')"
                                                type="button"
                                                @click="removeInvitationImage('reception.image')"
                                                class="absolute top-2 right-2 bg-red-500 text-white rounded-full p-1 opacity-0 group-hover:opacity-100 transition-opacity"
                                            >
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                </svg>
                                            </button>
                                        </div>
                                        <input
                                            type="file"
                                            accept="image/*"
                                            @change="(e) => handleInvitationImageSelect(e, 'reception.image')"
                                            :disabled="isImageUploading('reception.image')"
                                            class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 disabled:opacity-50"
                                        />
                                    </div>
                                </div>
                            </div>

                            <!-- Closing Image -->
                            <div>
                                <label for="closing_image" class="block text-sm font-medium text-gray-700 mb-2">
                                    Վերջնական Նկար (Closing Image)
                                </label>
                                <div v-if="invitationForm.data.closing_image" class="mb-2 relative group">
                                    <img
                                        :src="invitationForm.data.closing_image"
                                        alt="Closing"
                                        class="w-full h-64 object-cover rounded-lg border border-gray-300 transition-all duration-300"
                                        :class="{ 
                                            'opacity-50': isImageUploading('closing_image'),
                                            'ring-2 ring-green-500': isUploadSuccess('closing_image')
                                        }"
                                    />
                                    <!-- Uploading indicator with progress -->
                                    <div v-if="isImageUploading('closing_image')" class="absolute inset-0 flex flex-col items-center justify-center bg-black bg-opacity-60 rounded-lg">
                                        <svg class="animate-spin h-8 w-8 mx-auto mb-2 text-white" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        <p class="text-sm text-white mb-2">Բեռնվում է...</p>
                                        <!-- Progress bar -->
                                        <div class="w-3/4 bg-gray-700 rounded-full h-2 overflow-hidden">
                                            <div 
                                                class="bg-blue-500 h-full transition-all duration-300 ease-out"
                                                :style="{ width: getUploadProgress('closing_image') + '%' }"
                                            ></div>
                                        </div>
                                        <p class="text-xs text-white mt-1">{{ getUploadProgress('closing_image') }}%</p>
                                    </div>
                                    <!-- Success indicator -->
                                    <div v-if="isUploadSuccess('closing_image') && !isImageUploading('closing_image')" class="absolute top-2 left-2 bg-green-500 text-white rounded-full p-2 shadow-lg">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                    <button
                                        v-if="!isImageUploading('closing_image')"
                                        type="button"
                                        @click="removeInvitationImage('closing_image')"
                                        class="absolute top-2 right-2 bg-red-500 text-white rounded-full p-2 opacity-0 group-hover:opacity-100 transition-opacity"
                                    >
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                </div>
                                <input
                                    id="closing_image"
                                    type="file"
                                    accept="image/*"
                                    @change="(e) => handleInvitationImageSelect(e, 'closing_image')"
                                    :disabled="isImageUploading('closing_image')"
                                    class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 disabled:opacity-50"
                                />
                            </div>

                            <!-- RSVP Deadline -->
                            <div>
                                <label for="rsvp_deadline" class="block text-sm font-medium text-gray-700 mb-2">
                                    RSVP Վերջնաժամկետ
                                </label>
                                <input
                                    id="rsvp_deadline"
                                    type="date"
                                    v-model="invitationForm.data.rsvp_deadline"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                />
                            </div>

                            <!-- Custom URL -->
                            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                                <label for="custom_url" class="block text-sm font-medium text-yellow-900 mb-2">
                                    Հատուկ URL (Custom URL) *
                                </label>
                                <p class="text-xs text-yellow-700 mb-2">
                                    Մուտքագրեք հատուկ URL, որը հաճախորդը կօգտագործի իր պատվերը դիտելու համար (օրինակ: my-wedding, john-mary-wedding)
                                </p>
                                <div class="flex items-center gap-2">
                                    <span class="text-sm text-gray-600">/invite/</span>
                                    <input
                                        id="custom_url"
                                        type="text"
                                        v-model="customUrl"
                                        placeholder="my-wedding"
                                        class="flex-1 rounded-md border-yellow-300 bg-white shadow-sm text-sm focus:border-yellow-500 focus:ring-yellow-500"
                                    />
                                </div>
                                <p v-if="customUrl" class="mt-2 text-xs text-gray-600">
                                    Ամբողջական URL: <span class="font-mono text-blue-600">/invite/{{ customUrl }}</span>
                                </p>
                            </div>

                            <!-- Invitation Links -->
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                <label class="block text-sm font-medium text-blue-900 mb-2">
                                    Հրավերի Հղումներ
                                </label>
                                <div class="space-y-2">
                                    <div class="flex items-center gap-2">
                                        <label class="text-xs text-gray-600 w-24">Հատուկ URL:</label>
                                        <input
                                            type="text"
                                            :value="customUrl ? `/invite/${customUrl}` : 'Մուտքագրեք հատուկ URL'"
                                            readonly
                                            class="flex-1 rounded-md border-blue-300 bg-white shadow-sm text-sm"
                                        />
                                        <a
                                            v-if="customUrl"
                                            :href="`/invite/${customUrl}`"
                                            target="_blank"
                                            class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 text-sm"
                                        >
                                            Դիտել
                                        </a>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <label class="text-xs text-gray-600 w-24">Ինքնակառավարվող:</label>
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

                            <!-- Submit Button -->
                            <div class="flex justify-end">
                                <button
                                    type="submit"
                                    :disabled="invitationForm.processing"
                                    class="px-6 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 disabled:opacity-50"
                                >
                                    <span v-if="invitationForm.processing">Պահպանվում է...</span>
                                    <span v-else>✅ Պատրաստ է - Պահպանել Հրավերի Բովանդակությունը</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
