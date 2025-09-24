<?php

namespace App\Http\Controllers;

use Auth;
use Illuminate\Http\Request;
use App\Models\Message;
use App\Events\MessageSent;

class MessageController extends Controller
{
    public function listAll()
    {
        $allMessages = Message::paginate(20);
        return view('backend.message.index')->with('messages', $allMessages);
    }

    public function unreadFive()
    {
        $recentMessages = Message::whereNull('read_at')->limit(5)->get();
        return response()->json($recentMessages);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'string|required|min:2',
            'email' => 'email|required',
            'message' => 'required|min:20|max:200',
            'subject' => 'string|required',
            'phone' => 'numeric|required'
        ]);

        $newMessage = Message::create($request->all());

        $payload = [
            'date' => $newMessage->created_at->format('F d, Y h:i A'),
            'name' => $newMessage->name,
            'email' => $newMessage->email,
            'phone' => $newMessage->phone,
            'message' => $newMessage->message,
            'subject' => $newMessage->subject,
            'photo' => Auth()->user()->photo
        ];

        event(new MessageSent($payload));

        if ($newMessage) {
            return redirect()->back()->with('success', 'Message sent successfully');
        }

        return redirect()->back()->with('error', 'Error occurred, please try again');
    }

    public function show($messageId)
    {
        $messageItem = Message::find($messageId);

        if ($messageItem) {
            $messageItem->read_at = \Carbon\Carbon::now();
            $messageItem->save();

            return view('backend.message.show')->with('message', $messageItem);
        }

        return back();
    }

    public function destroy($messageId)
    {
        $messageItem = Message::find($messageId);
        $deleted = $messageItem->delete();

        if ($deleted) {
            request()->session()->flash('success', 'Deleted message successfully');
        } else {
            request()->session()->flash('error', 'Error occurred, please try again');
        }

        return back();
    }

    public function createNew()
    {
        // placeholder for create form if needed
    }

    public function editMessage($messageId)
    {
        // placeholder for edit form if needed
    }

    public function updateMessage(Request $request, $messageId)
    {
        // placeholder for update logic if needed
    }
}
