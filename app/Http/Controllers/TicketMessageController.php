<?php
namespace App\Http\Controllers;

use App\Models\TicketMessage;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketMessageController extends Controller
{
    public function store(Request $request, Ticket $ticket)
    {
        $data = $request->validate([
            'message' => 'required|string',
        ]);
        $ticket->messages()->create([
            'user_id' => auth()->id(),
            'message' => $data['message'],
        ]);
        return back()->with('ok', 'Message sent');
    }

    public function destroy(TicketMessage $message)
    {
        $message->delete();
        return back()->with('ok', 'Message deleted');
    }
}
