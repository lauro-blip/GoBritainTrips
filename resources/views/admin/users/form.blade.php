@extends('layouts.admin')
@section('title', $user->exists ? 'Edit admin user' : 'Add admin user')

@section('content')
<h1 class="!text-3xl">{{ $user->exists ? 'Edit' : 'Add' }} admin user</h1>
<form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" class="card mt-6 grid max-w-xl gap-4 p-5 sm:p-8">@csrf @if($user->exists) @method('PUT') @endif
    <div><label class="field-label" for="name">Name</label><input id="name" name="name" value="{{ old('name', $user->name) }}" required class="field-input"></div>
    <div><label class="field-label" for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required class="field-input"></div>
    <div><label class="field-label" for="password">Password {{ $user->exists ? '(leave blank to keep)' : '' }}</label><input id="password" type="password" name="password" autocomplete="new-password" @required(! $user->exists) class="field-input"><p class="mt-1 text-xs">At least 10 characters.</p></div>
    <div class="flex gap-3"><button class="btn btn-dark">Save</button><a class="btn btn-outline" href="{{ route('admin.users.index') }}">Cancel</a></div>
</form>
@endsection
