<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Suggestion;

class NotificationController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $notifications = $user->notifications()->latest()->paginate(10);
        $suggestions = Suggestion::where('user_id', $user->id)->latest()->get();

        return view('notifications.index', compact('notifications', 'suggestions'));
    }

    public function markAsRead($id)
    {
        $notification = Auth::user()->notifications()->findOrFail($id);
        if (is_null($notification->read_at)) {
            $notification->markAsRead();
        }
        return redirect()->back();
    }

    public function destroy($id)
    {
        $notification = Auth::user()->notifications()->findOrFail($id);
        $notification->delete();
        return redirect()->back();
    }

    public function markAllAsRead()
    {
        Auth::user()->unreadNotifications->markAsRead();
        return redirect()->back();
    }

    public function clearAll()
    {
        Auth::user()->notifications()->delete();
        return redirect()->back();
    }

    public function visitSuggestion(Suggestion $suggestion)
    {
        $suggestion->visited = true;
        $suggestion->save();

        return redirect($suggestion->data['results'][0]['url'] ?? '#');
    }
}
