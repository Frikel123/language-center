<div>
    {{-- Close your eyes. Count to one. That is how long forever feels. --}}
    <li class="dropdown dropdown-list-toggle">
        <a href="#" data-toggle="dropdown" class="nav-link nav-link-lg message-toggle @if($unreadExists) beep @endif">
            <i class="far fa-envelope"></i>
        </a>
        <div class="dropdown-menu dropdown-list dropdown-menu-right">
            <div class="dropdown-header">Messages
                <div class="float-right">
                    <a wire:click="markAsReadAll" href="#" class="remove" style="text-decoration: none; color: inherit; cursor:pointer">
                        <i class="fa fa-trash-o" aria-hidden="true"></i> make as read
                    </a>
                </div>
            </div>
            <div class="dropdown-list-content dropdown-list-message">
                @forelse($messages as $message)
                    @if ($message->read_at == null)
                        <div class="row align-items-center">
                            <div class="col-1 text-center">
                                <a wire:click="markAsRead({{ $message->id }})" href="#" class="remove" style="text-decoration: none; color: inherit; cursor:pointer;margin-left:3px">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </div>
                            <div class="col-11">
                                <a href="{{ route('Messages.show', $message->id) }}" class="dropdown-item">
                                    <div class="dropdown-item-avatar">
                                        <img src="{{ $message->image ? asset('storage/' . $message->image) : asset('build/assets/images/clients/user.png') }}" alt="" class="img-size-50 mr-3 img-circle">
                                        @if ($message->is_online)
                                            <div class="is-online"></div>
                                        @endif
                                    </div>
                                    <div class="dropdown-item-desc">
                                        <b>{{ $message->name }}</b>
                                        <p>{{ $message->messages }}</p>
                                        <div class="time">    {{ $message->created_at ? $message->created_at->diffForHumans() : 'No date available' }}
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    @endif
                @empty
                    <div class="card">
                        <div class="card-body">
                            <div class="empty-state">
                                <div class="empty-state-icon" style="background-color: #e7391e;"><i class="fas fa-question"></i></div>
                                <h2>We couldn't find any Message</h2>
                                <a href="/admin/Messages" class="btn btn-primary btn-lg mt-4" style="background-color: #e7391e;border: none;font-size: large;">See the old messages</a>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>
            <div class="dropdown-footer text-center">
                <a href="/Messages" class="text-primary">View All <i class="fas fa-chevron-right"></i></a>
            </div>
        </div>
    </li>
</div>
