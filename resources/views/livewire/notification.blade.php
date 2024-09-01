<div>
    {{-- The best athlete wants his opponent at his best. --}}
    <li class="dropdown dropdown-list-toggle">
        <a href="#" data-toggle="dropdown" class="nav-link notification-toggle nav-link-lg beep">
            <i class="far fa-bell"></i>
            @if($unreadExists > 0)
                <span style="margin-top:30px; width:6px;">{{ $unreadExists }}</span>
            @endif
        </a>
        <div class="dropdown-menu dropdown-list dropdown-menu-right">
            <div class="dropdown-header">
                Notifications
                <div class="float-right">
                    <a href="#" wire:click.prevent="markAllAsRead">Mark All As Read</a>
                </div>
            </div>
            <div class="dropdown-list-content dropdown-list-icons">
                @foreach($notifications as $notification)
                    <a href="{{ route('commandeadmin.show', $notification->data['commande_id']) }}" class="dropdown-item dropdown-item-unread">
                        <div class="dropdown-item-icon bg-primary text-white">
                            <i class="fas fa-code"></i>
                        </div>
                        <div class="dropdown-item-desc">
                            Product {{ $notification->data['product_name'] }} added to cart
                            for order #{{ $notification->data['commande_id'] }}.
                            <div class="time text-primary">{{ $notification->created_at->diffForHumans() }}</div>
                        </div>
                    </a>
                @endforeach
            </div>
            <div class="dropdown-footer text-center">
                <a href="#">View All <i class="fas fa-chevron-right"></i></a>
            </div>
        </div>
    </li>
</div>
