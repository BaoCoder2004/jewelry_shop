<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $data = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        Mail::raw("Gửi từ: {$data['name']} <{$data['email']}>\n\n{$data['message']}", function ($mail) use ($data) {
            $mail->to('le87654321aa@gmail.com')
                 ->replyTo($data['email'])
                 ->subject('[Liên hệ] ' . $data['subject']);
        });

        return back()->with('success', 'Cảm ơn bạn đã liên hệ. Chúng tôi sẽ phản hồi sớm nhất.');
    }
}
