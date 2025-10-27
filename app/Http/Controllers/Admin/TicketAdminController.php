<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{Ticket, TicketMessage};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketAdminController extends Controller
{
    public function index()
    {
        $tickets = Ticket::latest()->with('user')->get();
        return view('admin.tickets.index', compact('tickets'));
    }
    public function show(Ticket $ticket)
    {
        $msgs = $ticket->messages()->oldest()->get();
        return view('admin.tickets.show', compact('ticket', 'msgs'));
    }
    public function reply(Request $r, Ticket $ticket)
    {
        $r->validate(['body' => 'required|string']);
        TicketMessage::create(['ticket_id' => $ticket->id, 'sender_admin_id' => Auth::guard('admin')->id(), 'body' => $r->body]);
        $ticket->update(['status' => 'pending']);
        return back();
    }
    public function close(Ticket $ticket)
    {
        $ticket->update(['status' => 'closed']);
        return back();
    }
}