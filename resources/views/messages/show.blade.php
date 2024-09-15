@extends('layouts.admin.app')
@section('title', 'Profile')
@section('content')
    <section class="section">
        <div class="section-body">
            <div class="card profile-widget ">
                <div class="profile-widget-header ">
                    <div class="profile-widget-items">
                        <div class="profile-widget-item">
                            <div class="profile-widget-item-label">Email</div>
                            <div class="profile-widget-item-value">{{ $message->email }}</div>
                        </div>
                        <div class="profile-widget-item">
                            <div class="profile-widget-item-label">Full name</div>
                            <div class="profile-widget-item-value">{{ $message->name }}</div>
                        </div>
                        <div class="profile-widget-item">
                            <div class="profile-widget-item-label">Date</div>
                            <div class="profile-widget-item-value">{{ $message->created_at->diffForHumans() }}</div>
                        </div>

                    </div>
                </div>
                <div class="profile-widget-description mb-8">
                    <div class="profile-widget-name">
                        {{ $message->message }}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
