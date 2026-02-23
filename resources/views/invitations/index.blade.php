<x-app-layout>
<div style="padding:20px">

<h2>Invitations</h2>

@if(session('success'))
    <div style="color:green">{{ session('success') }}</div>
@endif

<hr>

<h3>Create Invitation</h3>

<form method="POST" action="{{ route('invitations.store') }}">
    @csrf

    @if(auth()->user()->isSuperAdmin())
        <input type="text" name="company_name" placeholder="Company Name">
    @endif

    <input type="email" name="email" placeholder="User Email">

    <select name="role">
        <option value="admin">Admin</option>
        <option value="member">Member</option>
    </select>

    <button type="submit">Invite</button>
</form>

<hr>

<h3>Existing Invitations</h3>

@foreach($invitations as $invite)
    <div>
        {{ $invite->email }} |
        {{ $invite->role }} |
        Token: {{ $invite->token }}
    </div>
@endforeach

</div>
</x-app-layout>