<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class InvitationController extends Controller
{
    public function show($code)
    {
        $invitation = Invitation::where('unique_code', $code)
            ->with(['order.template', 'rsvps'])
            ->firstOrFail();

        return Inertia::render('InvitationResponses', [
            'invitation' => $invitation,
        ]);
    }

    public function myInvitations()
    {
        $user = Auth::user();
        
        $invitations = Invitation::whereHas('order', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })
        ->with(['order.template', 'rsvps'])
        ->get();

        return Inertia::render('MyInvitations', [
            'invitations' => $invitations,
        ]);
    }
}

