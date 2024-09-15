@extends('layouts.admin.app')
@section('title', 'Profile')
@section('content')
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="card">
        <div class="card-header">
            <h4>All Messages</h4>
        </div>
        <div class="card-body">
            <ul class="list-unstyled list-unstyled-border">
                @foreach ($messages as $message)
                    <li class="media">
                        <a href="{{ route('Messages.show', $message->id) }}">
                            <div class="media-body">
                                <div class="float-right text-primary">{{ $message->created_at->diffForHumans() }}</div>
                                <div class="media-title">{{ $message->name }}</div>
                        </a>
                        <span class="text-small text-dark">{{ $message->message }}.</span>
                        <form id="delete-form-{{ $message->id }}" action="{{ route('Messages.destroy', $message->id) }}"
                            method="post">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn float-right">
                                <div class=" float-right text-danger" style="font-size: 17px;"><i class="fa fa-trash"></i>
                                </div>
                            </button>
                        </form>
        </div>
        </li>
        @endforeach
        </ul>

    </div>
    </div>
@endsection
