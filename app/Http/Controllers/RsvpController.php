<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\Rsvp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RsvpController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'invitation_code' => 'required|string',
            'guest_of' => 'nullable|string|in:bride,groom',
            'name' => 'required|string|max:255',
            'attending' => 'required|boolean',
            'guest_count' => 'nullable|integer|min:1|max:100',
            'message' => 'nullable|string|max:1000',
            'phone' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $invitation = Invitation::where('unique_code', $request->invitation_code)
            ->where('is_active', true)
            ->with('order.template')
            ->firstOrFail();

        // Get template_id from invitation's order
        $templateId = $invitation->order->template_id ?? null;

        $rsvp = Rsvp::create([
            'invitation_id' => $invitation->id,
            'template_id' => $templateId,
            'guest_of' => $request->guest_of,
            'name' => $request->name,
            'attending' => $request->attending,
            'guest_count' => $request->guest_count ?? 1,
            'message' => $request->message,
            'phone' => $request->phone,
            'email' => $request->email,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Շնորհակալություն պատասխանի համար!',
            'rsvp' => $rsvp
        ], 201);
    }
}
