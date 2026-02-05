<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index()
    {
        $messages = Message::orderBy('created_at', 'desc')->get();
        $unreadCount = Message::where('is_read', false)->count();
        
        return view('admin.messages', compact('messages', 'unreadCount'));
    }
    
    public function show($id)
    {
        $message = Message::findOrFail($id);
        
        // Mark as read when viewed
        if (!$message->is_read) {
            $message->update(['is_read' => true]);
        }
        
        return view('admin.messages-detail', compact('message'));
    }
    
    public function destroy($id)
    {
        $message = Message::findOrFail($id);
        $message->delete();
        
        return redirect()->route('admin.messages')->with('success', 'Message deleted successfully');
    }
    
    public function markAsRead($id)
    {
        $message = Message::findOrFail($id);
        $message->update(['is_read' => true]);
        
        return response()->json(['success' => true]);
    }
}
