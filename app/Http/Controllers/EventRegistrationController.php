<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Validator;

class EventRegistrationController extends Controller
{



public function registerWithPayPal(Request $request, Event $event)
{
    $request->validate([
        'paypal_order_id' => 'required|string',
        'paypal_payer_id' => 'required|string',
    ]);

    $user = auth()->user();

    if ($event->users()->where('user_id', $user->id)->exists()) {
        return response()->json([
            'message' => 'You have already registered for this event.'
        ], 409);
    }

    $event->users()->attach($user->id, [
        'paypal_order_id' => $request->paypal_order_id,
        'paypal_payer_id' => $request->paypal_payer_id,
    ]);

    return response()->json(['message' => 'Registered successfully']);
}



}
