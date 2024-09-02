<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Notification extends Component
{
    public $notifications;
    public $unreadExists;

    public function mount()
    {
        $this->notifications = Auth::user()->unreadNotifications;
        $this->unreadExists = $this->notifications->count();
    }

    public function markAllAsRead()
    {
        $user = Auth::user();
        $user->unreadNotifications->markAsRead();

        // Mettre à jour les notifications et le nombre de notifications non lues
        $this->notifications = $user->unreadNotifications;
        $this->unreadExists = $this->notifications->count();

        // Émettre un événement pour indiquer que les notifications ont été marquées comme lues
        $this->mount();
    }

    public function render()
    {
        return view('livewire.notification');
    }
}
