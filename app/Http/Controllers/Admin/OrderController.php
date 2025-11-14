<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Order::with(['template', 'user'])->orderBy('created_at', 'desc');
        
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }
        
        $orders = $query->paginate(15);
        
        return Inertia::render('Admin/Orders/Index', [
            'orders' => $orders,
            'filters' => $request->only(['status']),
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $order = Order::with(['template', 'user', 'invitation'])->findOrFail($id);
        
        return Inertia::render('Admin/Orders/Show', [
            'order' => $order,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $order = Order::with(['template', 'user', 'invitation'])->findOrFail($id);
        
        return Inertia::render('Admin/Orders/Edit', [
            'order' => $order,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'event_date' => 'nullable|date',
            'details' => 'nullable|string',
            'status' => 'required|in:pending,completed,cancelled',
            'images' => 'nullable|array',
            'images.*' => 'nullable|string',
            'new_images' => 'nullable|array',
            'new_images.*' => 'nullable|image|max:10240',
        ]);

        $images = $validated['images'] ?? [];
        
        // Handle new image uploads
        if ($request->hasFile('new_images')) {
            foreach ($request->file('new_images') as $file) {
                if ($file && $file->isValid()) {
                    $path = $file->store('orders/images', 'public');
                    $images[] = Storage::url($path);
                }
            }
        }
        
        $order->update([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'event_date' => $validated['event_date'] ?? null,
            'details' => $validated['details'] ?? null,
            'status' => $validated['status'],
            'images' => $images,
        ]);
        
        return redirect()->route('admin.orders.edit', $order->id)
            ->with('success', 'Պատվերը հաջողությամբ թարմացվեց!');
    }

    /**
     * Update the order status.
     */
    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        
        $request->validate([
            'status' => 'required|in:pending,completed,cancelled',
        ]);
        
        $order->update(['status' => $request->status]);
        
        return redirect()->back()->with('success', 'Order status updated successfully!');
    }

    /**
     * Delete an image from the order.
     */
    public function deleteImage(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        
        $request->validate([
            'image_url' => 'required|string',
        ]);
        
        $images = $order->images ?? [];
        $imageUrl = $request->image_url;
        
        // Remove image from array
        $images = array_filter($images, fn($img) => $img !== $imageUrl);
        
        // Delete file from storage
        if (str_contains($imageUrl, '/storage/')) {
            $path = str_replace('/storage/', '', parse_url($imageUrl, PHP_URL_PATH));
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        }
        
        $order->update([
            'images' => array_values($images),
        ]);
        
        return redirect()->back()->with('success', 'Նկարը հաջողությամբ ջնջվեց!');
    }
}
