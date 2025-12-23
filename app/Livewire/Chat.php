<?php

namespace App\Livewire;

use App\Events\MessageSent;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use App\Models\ChatMessage;

class Chat extends Component
{
    public $users;
    public $selectedUser;
    public $newMessage;
    public $messages;
    public $loginID;

    public function mount()
    {
        $this->users = User::whereNot('id', Auth::id())->latest()->get();
        $this->selectedUser = null;
        $this->messages = collect();
        $this->loginID = Auth::id();
    }

    public function selectUser($id)
    {
        $this->selectedUser = User::find($id);
        $this->loadMessages();
        $this->dispatch('userSelected');
    }

    public function deselectUser()
    {
        $this->selectedUser = null;
        $this->messages = collect();
    }

    public function loadMessages()
    {
        if (!$this->selectedUser) {
            $this->messages = collect();
            return;
        }

        $this->messages = ChatMessage::query()
            ->where(function ($q) {
                $q->where('sender_id', Auth::id())
                    ->where('receiver_id', $this->selectedUser->id);
            })
            ->orWhere(function ($q) {
                $q->where('sender_id', $this->selectedUser->id)
                    ->where('receiver_id', Auth::id());
            })
            ->get();
    }

    public function submit()
    {   
        if(!$this->newMessage) return;

        $message = ChatMessage::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $this->selectedUser->id,
            'message' => $this->newMessage,
        ]);

        $this->messages->push($message);

        $this->newMessage = '';

        broadcast(new MessageSent($message));
    }

    public function updatedNewMessage($value)
    {
        if ($this->selectedUser) {
            $this->dispatch('userTyping', userID: $this->loginID, userName: Auth::user()->name, selectedUserID: $this->selectedUser->id);
        }
    }

    public function getListeners() {
        return [
            "echo-private:chat.{$this->loginID},MessageSent" => 'newCahtMessageNotif'
        ];
    }

    public function newCahtMessageNotif($message)
    {
        // Only process if a user is selected and the message is from them
        if($this->selectedUser && $message['sender_id'] == $this->selectedUser->id){
           $messageObj = ChatMessage::find($message['id']);
              $this->messages->push($messageObj);
        }
    }

    public function render()
    {
        return view('livewire.chat');
    }
}
