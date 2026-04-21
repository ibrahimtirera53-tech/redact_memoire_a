<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use App\Models\Fiche; // Assure-toi que ce modèle et la migration existent
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Notifications\NewMessageNotification;
use App\Notifications\MessageEnvoye;

class MessageController extends Controller
{
    // Afficher le formulaire d'envoi de message
    public function create()
    {
        $users = User::where('id', '!=', Auth::id())->get(); // exclure soi-même
        return view('messages.create', compact('users'));
    }

    // Enregistrer le message, la fiche et envoyer une notification
    public function store(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'subject'     => 'required|string|max:255',
            'body'        => 'required|string',
            'attachment'  => 'nullable|file|max:2048',
            'fichier'     => 'nullable|file|max:2048', // fichier fiche
        ]);

        // Stockage du fichier attachment dans le disque 'public'
        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('attachments', 'public');
        }

        // Création du message
        $messageData = [
            'sender_id'   => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'subject'     => $request->subject,
            'body'        => $request->body,
            'is_report'   => $request->has('is_report'),
            'attachment'  => $attachmentPath,
        ];

        $message = Message::create($messageData);

        // Gestion du fichier fiche uploadé, stocké aussi sur disque 'public'
        if ($request->hasFile('fichier')) {
            $fichePath = $request->file('fichier')->store('fiches', 'public');

            Fiche::create([
                'user_id'         => Auth::id(),
                'destinataire_id' => $request->receiver_id,
                'nom_fichier'     => $request->file('fichier')->getClientOriginalName(),
                'chemin'          => $fichePath,
            ]);
        }

        // Notifications au destinataire
        $receiver = User::find($request->receiver_id);
        if ($receiver && $receiver->id !== Auth::id()) {
            $receiver->notify(new NewMessageNotification($message));
            $receiver->notify(new MessageEnvoye($message->body, Auth::user()));
        }

        return redirect()->back()->with('success', 'Message envoyé avec succès.');
    }

    // Liste des messages reçus
    public function index()
    {
        $messages = Message::where('receiver_id', Auth::id())
            ->latest()
            ->get();

        return view('messages.index', compact('messages'));
    }

    // Détail d'un message
    public function show(Message $message)
    {
        // Autoriser uniquement expéditeur ou destinataire
        if ($message->receiver_id != Auth::id() && $message->sender_id != Auth::id()) {
            abort(403);
        }

        // Marquer comme lu si nécessaire
        if ($message->receiver_id == Auth::id() && !$message->is_read) {
            $message->is_read = true;
            $message->save();
        }

        // Récupérer la conversation entre les deux utilisateurs
        $userId = Auth::id();
        $otherUserId = $message->sender_id == $userId ? $message->receiver_id : $message->sender_id;

        $thread = Message::where(function ($query) use ($userId, $otherUserId) {
            $query->where('sender_id', $userId)->where('receiver_id', $otherUserId);
        })->orWhere(function ($query) use ($userId, $otherUserId) {
            $query->where('sender_id', $otherUserId)->where('receiver_id', $userId);
        })->orderBy('created_at')->get();

        return view('messages.show', compact('message', 'thread'));
    }
}
