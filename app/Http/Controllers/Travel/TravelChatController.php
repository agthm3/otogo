<?php

namespace App\Http\Controllers\Travel;

use App\Http\Controllers\Controller;
use App\Models\TravelConversation;
use App\Models\TravelDeparture;
use App\Models\TravelMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TravelChatController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $driverProfileId = $user->driverProfile?->id;

        $conversations = TravelConversation::with([
            'departure.originRegion',
            'departure.destinationRegion',
            'passenger',
            'driverProfile.user',
            'driverProfile.reviews',
            'messages',
        ])
            ->where(function ($q) use ($user, $driverProfileId) {
                $q->where('passenger_user_id', $user->id);
                if ($driverProfileId) {
                    $q->orWhere('driver_profile_id', $driverProfileId);
                }
            })
            ->orderByDesc('last_message_at')
            ->orderByDesc('updated_at')
            ->paginate(20);

        return view('pages.chat.index', compact('conversations', 'user'));
    }

    public function start(Request $request, TravelDeparture $departure): RedirectResponse
    {
        $user = $request->user();
        $departure->loadMissing('driverProfile');

        if ($departure->driverProfile?->user_id === $user->id) {
            return back()->with('error', 'Anda tidak dapat memulai chat dengan diri sendiri.');
        }

        if ($departure->is_hidden) {
            abort(404);
        }

        $conversation = TravelConversation::firstOrCreate(
            [
                'travel_departure_id' => $departure->id,
                'passenger_user_id' => $user->id,
            ],
            [
                'driver_profile_id' => $departure->driver_profile_id,
                'last_message_at' => now(),
            ]
        );

        return redirect()->route('chat.show', $conversation);
    }

    public function show(Request $request, TravelConversation $conversation): View
    {
        $this->authorize('participate', $conversation);

        $conversation->load([
            'departure.originRegion',
            'departure.destinationRegion',
            'departure.vehicle',
            'passenger',
            'driverProfile.user',
            'driverProfile.reviews',
        ]);
        $messages = $conversation->messages()->with('sender')->get();

        // Mark incoming messages as read
        $conversation->messages()
            ->where('sender_user_id', '!=', $request->user()->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return view('pages.chat.show', compact('conversation', 'messages'));
    }

    public function send(Request $request, TravelConversation $conversation): RedirectResponse|JsonResponse
    {
        $this->authorize('participate', $conversation);

        $validated = $request->validate([
            'body' => 'required|string|max:1000',
        ], [
            'body.required' => 'Pesan tidak boleh kosong.',
        ]);

        $message = TravelMessage::create([
            'travel_conversation_id' => $conversation->id,
            'sender_user_id' => $request->user()->id,
            'body' => trim($validated['body']),
        ]);

        $conversation->update(['last_message_at' => now()]);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => [
                    'id' => $message->id,
                    'sender_id' => $message->sender_user_id,
                    'sender_name' => $request->user()->name,
                    'body' => $message->body,
                    'time' => $message->created_at->format('H:i'),
                ],
            ]);
        }

        return back();
    }

    public function poll(Request $request, TravelConversation $conversation): JsonResponse
    {
        $this->authorize('participate', $conversation);

        $afterId = (int) $request->input('after_id', 0);

        $messages = $conversation->messages()
            ->with('sender')
            ->when($afterId > 0, fn ($q) => $q->where('id', '>', $afterId))
            ->get()
            ->map(fn (TravelMessage $msg) => [
                'id' => $msg->id,
                'sender_id' => $msg->sender_user_id,
                'sender_name' => $msg->sender?->name ?? 'Pengguna',
                'body' => $msg->body,
                'time' => $msg->created_at->format('H:i'),
            ]);

        return response()->json(['messages' => $messages]);
    }
}
