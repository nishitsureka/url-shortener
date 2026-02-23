<x-guest-layout>
<div style="padding:20px">

<h2>Accept Invitation</h2>

<form method="POST" action="{{ route('invitations.complete', $invitation->token) }}">
    @csrf

    <input type="text" name="name" placeholder="Your Name">
    <input type="password" name="password" placeholder="Password">

    <button type="submit">Register</button>
</form>

</div>
</x-guest-layout>