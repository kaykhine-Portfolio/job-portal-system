@extends('admin.layout')

@section('content')
<div class="users-list-page">
    <div class="page-header">
        <h1>All Users</h1>
    </div>

    <div class="users-table">
        <table>
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Education Background</th>
                    <th>Date Joined</th>
                    <th>Actions</th>
                </tr>
            </thead>
            @foreach($users as $user)
            <tbody>
               
                <tr>
                    <td>{{$user->type}}</td>
                    <td>{{$user->name}}</td>
                    <td>{{$user->email}}</td>
                    <td>{{$user->education}}</td>
                    <td>{{ \Carbon\Carbon::parse($user->created_at)->format('d M Y') }}</td>
                    <td>
                        
                    <form action="{{ route('users.delete', $user->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="action-btn delete-btn">Delete</button>
                        </form>
                    </td>
                </tr>
             
            </tbody>
            @endforeach
        </table>
    </div>
</div>
@endsection
