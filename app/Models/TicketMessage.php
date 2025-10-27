<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class TicketMessage extends Model
{
    protected $fillable = ['ticket_id', 'sender_user_id', 'sender_admin_id', 'body'];
    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }
}