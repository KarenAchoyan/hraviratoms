<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Template;
use App\Models\Invitation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Խնդրում ենք մուտք գործել կամ գրանցվել պատվեր իրականացնելու համար',
                'requires_auth' => true
            ], 401);
        }

        $validator = Validator::make($request->all(), [
            'template_id' => 'required|exists:templates,id',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'event_date' => 'nullable|date',
            'details' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $template = Template::findOrFail($request->template_id);

        $order = Order::create([
            'template_id' => $request->template_id,
            'user_id' => Auth::id(),
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'event_date' => $request->event_date,
            'details' => $request->details,
            'price' => $template->price,
            'status' => 'pending',
        ]);

        // Automatically create an invitation for this order
        $invitation = Invitation::create([
            'order_id' => $order->id,
            'title' => $request->name . ' - ' . ($request->event_date ? date('d.m.Y', strtotime($request->event_date)) : 'Միջոցառում'),
            'is_active' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Order placed successfully!',
            'order' => $order->load('template'),
            'invitation' => $invitation,
        ], 201);
    }
}
