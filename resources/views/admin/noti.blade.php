@extends('admin.layout')

@section('content')
<div class="admin-noti">
    <div class="notipage-header">
        <h1>User Messages</h1>
    </div>

    <div class="adminnoti-container">
    @foreach($notis as $noti)
    <div class="adminnoti-item {{ !$noti->is_read ? 'unread' : '' }}">
       
            <h2 class="notiuser-name">{{$noti->name}}</span></h2>
            <p class="notimessage-date">{{ $noti->created_at->format('d M Y') }}</p>
            <div class="notimessage-content">
                <p>{{ $noti->msg }}</p>
            </div>
            <div class="noti-actions">
                <a href="{{route('msg.Delete',$noti->id)}}" class="delete-btn">Delete</a>
            </div>
        </div>
       @endforeach
    </div>

</div>
@endsection
