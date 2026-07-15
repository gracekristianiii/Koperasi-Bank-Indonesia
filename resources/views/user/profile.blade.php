@extends('layouts.user')

@section('content')

<h1 class="text-3xl font-bold mb-6">
    My Profile
</h1>

<div class="bg-white rounded-xl shadow p-6">

    <p><strong>Name:</strong> {{ Auth::user()->name }}</p>

    <p class="mt-3"><strong>Email:</strong> {{ Auth::user()->email }}</p>

</div>

@endsection