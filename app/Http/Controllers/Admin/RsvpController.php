<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rsvp;
use App\Models\Template;
use App\Models\User;
use App\Models\Invitation;
use Illuminate\Http\Request;
use Inertia\Inertia;

class RsvpController extends Controller
{
    /**
     * Display RSVPs filtered by template and user
     */
    public function index(Request $request)
    {
        $templates = Template::orderBy('name')->get();
        $users = User::orderBy('name')->get();

        $query = Rsvp::with(['invitation.order.user', 'template']);

        // Filter by template_id
        if ($request->has('template_id') && $request->template_id) {
            $query->where('template_id', $request->template_id);
        }

        // Filter by user_id (through invitation->order)
        if ($request->has('user_id') && $request->user_id) {
            $query->whereHas('invitation.order', function ($q) use ($request) {
                $q->where('user_id', $request->user_id);
            });
        }

        // Filter by both template and user
        if ($request->has('template_id') && $request->template_id && 
            $request->has('user_id') && $request->user_id) {
            $query->where('template_id', $request->template_id)
                  ->whereHas('invitation.order', function ($q) use ($request) {
                      $q->where('user_id', $request->user_id);
                  });
        }

        $rsvps = $query->orderBy('created_at', 'desc')->paginate(50);

        return Inertia::render('Admin/Rsvps/Index', [
            'rsvps' => $rsvps,
            'templates' => $templates,
            'users' => $users,
            'filters' => $request->only(['template_id', 'user_id']),
        ]);
    }

    /**
     * Get RSVPs for a specific template and user combination
     */
    public function show(Request $request, $templateId, $userId)
    {
        $template = Template::findOrFail($templateId);
        $user = User::findOrFail($userId);

        $rsvps = Rsvp::with(['invitation.order'])
            ->where('template_id', $templateId)
            ->whereHas('invitation.order', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $attending = $rsvps->where('attending', true);
        $notAttending = $rsvps->where('attending', false);
        $totalGuests = $attending->sum('guest_count');

        return Inertia::render('Admin/Rsvps/Show', [
            'template' => $template,
            'user' => $user,
            'rsvps' => $rsvps,
            'attending' => $attending,
            'notAttending' => $notAttending,
            'totalGuests' => $totalGuests,
            'totalAttending' => $attending->count(),
            'totalNotAttending' => $notAttending->count(),
        ]);
    }
}

