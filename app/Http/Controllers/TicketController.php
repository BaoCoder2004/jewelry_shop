<?php
namespace App\Http\Controllers;
use App\Models\{Ticket, TicketMessage};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::where('user_id', Auth::id())->latest()->get();
        return view('tickets.index', compact('tickets'));
    }
    public function create()
    {
        return view('tickets.create');
    }
    public function store(Request $r)
    {
        $data = $r->validate(['subject' => 'required|string|max:255']);
        $t = Ticket::create(['user_id' => Auth::id()] + $data);
        return redirect()->route('tickets.show', $t);
    }
    public function show(Ticket $ticket)
    {
        abort_if($ticket->user_id !== Auth::id(), 403);
        $msgs = $ticket->messages()->latest()->get();
        return view('tickets.show', compact('ticket', 'msgs'));
    }
    public function reply(Request $r, Ticket $ticket)
    {
        abort_if($ticket->user_id !== Auth::id(), 403);
        $r->validate(['body' => 'required|string']);
        TicketMessage::create(['ticket_id' => $ticket->id, 'sender_user_id' => Auth::id(), 'body' => $r->body]);
        return back();
    }
}