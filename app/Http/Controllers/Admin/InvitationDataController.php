<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InvitationDataController extends Controller
{
    /**
     * Update invitation data.
     */
    public function update(Request $request, $id)
    {
        $invitation = Invitation::findOrFail($id);
        
        // Handle JSON data if sent as string (from FormData)
        $dataInput = $request->input('data');
        if (is_string($dataInput)) {
            $decoded = json_decode($dataInput, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $dataInput = $decoded;
                $request->merge(['data' => $dataInput]);
            } else {
                // If JSON decode fails, use empty array
                $dataInput = [];
                $request->merge(['data' => $dataInput]);
            }
        }
        
        // Ensure data is an array
        if (!is_array($dataInput)) {
            $dataInput = [];
            $request->merge(['data' => $dataInput]);
        }
        
        // Preserve existing data if no data is provided
        if (empty($dataInput)) {
            $dataInput = $invitation->data ?? [];
            $request->merge(['data' => $dataInput]);
        }
        
        // Start with existing data from database to preserve all images and data
        $data = $invitation->data ?? [];
        
        // If data is provided in request, update text fields (images will be updated separately via file upload)
        if (is_array($dataInput) && !empty($dataInput)) {
            // Update all text fields from request
            foreach (['groom_name', 'bride_name', 'event_date', 'event_time', 'rsvp_deadline', 'other_images'] as $key) {
                if (isset($dataInput[$key])) {
                    $data[$key] = $dataInput[$key];
                }
            }
            
            // Update ceremony text fields from request (NOT image - image comes from file upload)
            if (isset($dataInput['ceremony']) && is_array($dataInput['ceremony'])) {
                if (!isset($data['ceremony']) || !is_array($data['ceremony'])) {
                    $data['ceremony'] = [];
                }
                // Only update text fields, NOT image (image comes from file upload)
                foreach (['time', 'location', 'address', 'map_coords'] as $key) {
                    if (isset($dataInput['ceremony'][$key])) {
                        $data['ceremony'][$key] = $dataInput['ceremony'][$key];
                    }
                }
                // Preserve existing ceremony image from database (don't overwrite with empty)
                if (!isset($data['ceremony']['image']) && isset($invitation->data['ceremony']['image'])) {
                    $data['ceremony']['image'] = $invitation->data['ceremony']['image'];
                } elseif (!isset($data['ceremony']['image'])) {
                    $data['ceremony']['image'] = '';
                }
            }
            
            // Update reception text fields from request (NOT image - image comes from file upload)
            if (isset($dataInput['reception']) && is_array($dataInput['reception'])) {
                if (!isset($data['reception']) || !is_array($data['reception'])) {
                    $data['reception'] = [];
                }
                // Only update text fields, NOT image (image comes from file upload)
                foreach (['time', 'location', 'address', 'map_coords'] as $key) {
                    if (isset($dataInput['reception'][$key])) {
                        $data['reception'][$key] = $dataInput['reception'][$key];
                    }
                }
                // Preserve existing reception image from database (don't overwrite with empty)
                if (!isset($data['reception']['image']) && isset($invitation->data['reception']['image'])) {
                    $data['reception']['image'] = $invitation->data['reception']['image'];
                } elseif (!isset($data['reception']['image'])) {
                    $data['reception']['image'] = '';
                }
            }
            
            // DO NOT update image fields from request data (they come from file uploads)
            // Preserve existing images from database
            if (!isset($data['background_image']) && isset($invitation->data['background_image'])) {
                $data['background_image'] = $invitation->data['background_image'];
            } elseif (!isset($data['background_image'])) {
                $data['background_image'] = '';
            }
            if (!isset($data['closing_image']) && isset($invitation->data['closing_image'])) {
                $data['closing_image'] = $invitation->data['closing_image'];
            } elseif (!isset($data['closing_image'])) {
                $data['closing_image'] = '';
            }
        }
        
        // Normalize data before validation (convert empty strings to null for date fields)
        if (is_array($dataInput)) {
            // Normalize date fields - empty strings should be null, arrays should be null
            if (isset($dataInput['event_date'])) {
                if (!is_string($dataInput['event_date']) || $dataInput['event_date'] === '' || $dataInput['event_date'] === null) {
                    $dataInput['event_date'] = null;
                }
            }
            if (isset($dataInput['rsvp_deadline'])) {
                if (!is_string($dataInput['rsvp_deadline']) || $dataInput['rsvp_deadline'] === '' || $dataInput['rsvp_deadline'] === null) {
                    $dataInput['rsvp_deadline'] = null;
                }
            }
            
            // Normalize image fields - accept empty strings, data URLs, or regular URLs
            // Convert non-string values to empty string
            if (isset($dataInput['background_image']) && !is_string($dataInput['background_image'])) {
                $dataInput['background_image'] = '';
            }
            if (isset($dataInput['closing_image']) && !is_string($dataInput['closing_image'])) {
                $dataInput['closing_image'] = '';
            }
            
            // Update request with normalized data
            $request->merge(['data' => $dataInput]);
        }
        
        // Validate data structure
        try {
            $validated = $request->validate([
                'custom_url' => 'nullable|string|max:255|unique:invitations,custom_url,' . $invitation->id,
                'data' => 'nullable|array',
                'data.groom_name' => 'nullable|string|max:255',
                'data.bride_name' => 'nullable|string|max:255',
                'data.event_date' => ['nullable', function ($attribute, $value, $fail) {
                    if ($value !== null && $value !== '') {
                        // Ensure value is a string
                        if (!is_string($value)) {
                            $fail('The event date must be a string.');
                            return;
                        }
                        // Check format first
                        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
                            $fail('The event date must be a valid date in Y-m-d format.');
                            return;
                        }
                        // Check if it's a valid date
                        $date = \DateTime::createFromFormat('Y-m-d', $value);
                        if (!$date || $date->format('Y-m-d') !== $value) {
                            $fail('The event date must be a valid date in Y-m-d format.');
                        }
                    }
                }],
                'data.event_time' => 'nullable|string|max:50',
                'data.ceremony' => 'nullable|array',
                'data.ceremony.time' => 'nullable|string|max:50',
                'data.ceremony.location' => 'nullable|string|max:255',
                'data.ceremony.address' => 'nullable|string|max:500',
                'data.ceremony.image' => 'nullable|string',
                'data.ceremony.map_coords' => 'nullable|string|max:100',
                'data.reception' => 'nullable|array',
                'data.reception.time' => 'nullable|string|max:50',
                'data.reception.location' => 'nullable|string|max:255',
                'data.reception.address' => 'nullable|string|max:500',
                'data.reception.image' => 'nullable|string',
                'data.reception.map_coords' => 'nullable|string|max:100',
                'data.background_image' => ['nullable', function ($attribute, $value, $fail) {
                    if ($value !== null && !is_string($value)) {
                        $fail('The background image must be a string.');
                    }
                }],
                'data.closing_image' => ['nullable', function ($attribute, $value, $fail) {
                    if ($value !== null && !is_string($value)) {
                        $fail('The closing image must be a string.');
                    }
                }],
                'data.other_images' => 'nullable|array',
                'data.rsvp_deadline' => ['nullable', function ($attribute, $value, $fail) {
                    if ($value !== null && $value !== '') {
                        // Ensure value is a string
                        if (!is_string($value)) {
                            $fail('The RSVP deadline must be a string.');
                            return;
                        }
                        // Check format first
                        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
                            $fail('The RSVP deadline must be a valid date in Y-m-d format.');
                            return;
                        }
                        // Check if it's a valid date
                        $date = \DateTime::createFromFormat('Y-m-d', $value);
                        if (!$date || $date->format('Y-m-d') !== $value) {
                            $fail('The RSVP deadline must be a valid date in Y-m-d format.');
                        }
                    }
                }],
                'new_images' => 'nullable|array',
                'new_images.*' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:10240',
                'image_fields' => 'nullable|array',
                'image_fields.*' => 'nullable|string|max:255',
            ]);
            
            // Update data with validated values (but keep existing images)
            if (isset($validated['data']) && is_array($validated['data'])) {
                foreach ($validated['data'] as $key => $value) {
                    if ($key !== 'ceremony' && $key !== 'reception') {
                        if ($value !== null) {
                            $data[$key] = $value;
                        }
                    }
                }
                
                // Handle ceremony and reception separately
                if (isset($validated['data']['ceremony']) && is_array($validated['data']['ceremony'])) {
                    foreach ($validated['data']['ceremony'] as $key => $value) {
                        if ($value !== null && $key !== 'image') {
                            $data['ceremony'][$key] = $value;
                        }
                    }
                }
                
                if (isset($validated['data']['reception']) && is_array($validated['data']['reception'])) {
                    foreach ($validated['data']['reception'] as $key => $value) {
                        if ($value !== null && $key !== 'image') {
                            $data['reception'][$key] = $value;
                        }
                    }
                }
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation error: ' . json_encode($e->errors()));
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            \Log::error('Unexpected error in update: ' . $e->getMessage());
            return redirect()->back()->withErrors(['error' => 'Սխալ է տեղի ունեցել: ' . $e->getMessage()]);
        }
        
        // Handle new image uploads - THIS IS THE KEY PART
        if ($request->hasFile('new_images')) {
            $files = $request->file('new_images');
            $imageFields = $request->input('image_fields', []);
            
            \Log::info('Image upload started', [
                'files_count' => is_array($files) ? count($files) : 1,
                'image_fields' => $imageFields,
                'current_data_keys' => array_keys($data),
            ]);
            
            // Ensure files is an array
            if (!is_array($files)) {
                $files = [$files];
            }
            
            // Ensure imageFields is an array
            if (!is_array($imageFields)) {
                $imageFields = [$imageFields];
            }
            
            // Process each file
            foreach ($files as $index => $file) {
                if ($file && $file->isValid()) {
                    try {
                        $fieldName = $imageFields[$index] ?? null;
                        
                        \Log::info('Processing image file', [
                            'index' => $index,
                            'filename' => $file->getClientOriginalName(),
                            'size' => $file->getSize(),
                            'mime' => $file->getMimeType(),
                            'field' => $fieldName,
                        ]);
                        
                        if (!$fieldName) {
                            \Log::warning('No field name provided for image', ['index' => $index]);
                            continue;
                        }
                        
                        // Store the file
                        $path = $file->store('invitations/images', 'public');
                        $url = Storage::url($path);
                        
                        \Log::info('Image stored successfully', [
                            'path' => $path,
                            'url' => $url,
                            'field' => $fieldName,
                        ]);
                        
                        // Get old image URL before replacing (for deletion)
                        $oldImageUrl = null;
                        
                        // Handle nested fields like "ceremony.image"
                        if (str_contains($fieldName, '.')) {
                            [$parent, $child] = explode('.', $fieldName, 2);
                            
                            // Ensure parent array exists
                            if (!isset($data[$parent]) || !is_array($data[$parent])) {
                                $data[$parent] = [];
                            }
                            
                            // Get old image URL
                            if (isset($data[$parent][$child]) && !empty($data[$parent][$child])) {
                                $oldImageUrl = $data[$parent][$child];
                            }
                            
                            // Assign new image URL - THIS IS WHERE THE IMAGE GETS SAVED
                            $data[$parent][$child] = $url;
                            
                            \Log::info('Image assigned to nested field', [
                                'parent' => $parent,
                                'child' => $child,
                                'new_url' => $url,
                                'old_url' => $oldImageUrl,
                            ]);
                        } else {
                            // Handle top-level fields (background_image, closing_image, etc.)
                            // Get old image URL
                            if (isset($data[$fieldName]) && !empty($data[$fieldName])) {
                                $oldImageUrl = $data[$fieldName];
                            }
                            
                            // Assign new image URL - THIS IS WHERE THE IMAGE GETS SAVED
                            $data[$fieldName] = $url;
                            
                            \Log::info('Image assigned to top-level field', [
                                'field' => $fieldName,
                                'new_url' => $url,
                                'old_url' => $oldImageUrl,
                            ]);
                        }
                        
                        // Delete old image file from storage if it exists
                        if ($oldImageUrl && $oldImageUrl !== $url && !empty($oldImageUrl)) {
                            try {
                                $this->deleteImageFile($oldImageUrl);
                                \Log::info('Old image deleted successfully', ['url' => $oldImageUrl]);
                            } catch (\Exception $deleteException) {
                                \Log::warning('Failed to delete old image', [
                                    'url' => $oldImageUrl,
                                    'error' => $deleteException->getMessage(),
                                ]);
                            }
                        }
                    } catch (\Exception $e) {
                        \Log::error('Image upload error: ' . $e->getMessage(), [
                            'file' => $file->getClientOriginalName(),
                            'trace' => $e->getTraceAsString(),
                        ]);
                        return redirect()->back()->withErrors(['new_images' => 'Նկարը բեռնելիս սխալ է տեղի ունեցել: ' . $e->getMessage()]);
                    }
                } else {
                    \Log::warning('Invalid file at index', ['index' => $index]);
                }
            }
        }
        
        // Update invitation with final data
        \Log::info('Updating invitation data', [
            'invitation_id' => $invitation->id,
            'data_keys' => array_keys($data),
            'background_image' => $data['background_image'] ?? 'NOT SET',
            'closing_image' => $data['closing_image'] ?? 'NOT SET',
            'ceremony_image' => $data['ceremony']['image'] ?? 'NOT SET',
            'reception_image' => $data['reception']['image'] ?? 'NOT SET',
        ]);
        
        // Update the invitation
        $invitation->data = $data;
        
        // Update custom URL if provided
        if ($request->has('custom_url')) {
            $customUrl = trim($request->input('custom_url'));
            // Sanitize: only alphanumeric, hyphens, underscores, lowercase
            $customUrl = strtolower(preg_replace('/[^a-z0-9-_]/', '', $customUrl));
            if (!empty($customUrl)) {
                $invitation->custom_url = $customUrl;
            }
        }
        
        $invitation->save();
        
        // Refresh to get updated data
        $invitation->refresh();
        
        // Verify the update
        $updatedData = $invitation->data ?? [];
        \Log::info('Invitation updated successfully', [
            'invitation_id' => $invitation->id,
            'updated_data_keys' => array_keys($updatedData),
            'background_image' => $updatedData['background_image'] ?? 'NOT SET',
            'closing_image' => $updatedData['closing_image'] ?? 'NOT SET',
            'ceremony_image' => $updatedData['ceremony']['image'] ?? 'NOT SET',
            'reception_image' => $updatedData['reception']['image'] ?? 'NOT SET',
        ]);
        
        return redirect()->back()->with('success', 'Հրավերի տվյալները հաջողությամբ պահպանվեցին!');
    }

    /**
     * Delete an invitation image.
     */
    public function deleteImage(Request $request, $id)
    {
        $invitation = Invitation::findOrFail($id);
        
        $request->validate([
            'field_path' => 'required|string',
        ]);
        
        $data = $invitation->data ?? [];
        $fieldPath = $request->field_path;
        
        // Handle nested fields
        if (str_contains($fieldPath, '.')) {
            [$parent, $child] = explode('.', $fieldPath, 2);
            if (isset($data[$parent][$child])) {
                $imageUrl = $data[$parent][$child];
                $this->deleteImageFile($imageUrl);
                unset($data[$parent][$child]);
            }
        } else {
            // Handle top-level fields
            if (isset($data[$fieldPath])) {
                $imageUrl = $data[$fieldPath];
                $this->deleteImageFile($imageUrl);
                unset($data[$fieldPath]);
            }
        }
        
        $invitation->update(['data' => $data]);
        
        return redirect()->back()->with('success', 'Նկարը հաջողությամբ ջնջվեց!');
    }

    /**
     * Delete image file from storage.
     */
    private function deleteImageFile(string $imageUrl): void
    {
        if (str_contains($imageUrl, '/storage/')) {
            $path = str_replace('/storage/', '', parse_url($imageUrl, PHP_URL_PATH));
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        }
    }
}
