@extends('layouts.admin')
@section('title', $user->exists ? 'Edit user' : 'Add user')

@section('content')
<h1 class="!text-3xl">{{ $user->exists ? 'Edit' : 'Add' }} user</h1>
<form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" class="card mt-6 grid max-w-2xl gap-4 p-5 sm:p-8">@csrf @if($user->exists) @method('PUT') @endif
    <div><label class="field-label" for="name">Name</label><input id="name" name="name" value="{{ old('name', $user->name) }}" required class="field-input"></div>
    <div class="grid gap-4 sm:grid-cols-2">
        <div><label class="field-label" for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required autocomplete="off" class="field-input"></div>
        <div><label class="field-label" for="username">Username <span class="font-normal text-ink/70">(optional)</span></label><input id="username" name="username" value="{{ old('username', $user->username) }}" autocomplete="off" autocapitalize="none" class="field-input"><p class="mt-1 text-xs text-ink/70">Can be used instead of the email to sign in. Letters, numbers, spaces, dot, dash, underscore.</p></div>
    </div>
    <fieldset>
        <legend class="field-label">Role</legend>
        <div class="mt-1 grid gap-2">
            @foreach(\App\Support\AdminRoles::ROLES as $key => $r)
                <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-line p-3 has-[:checked]:border-brand has-[:checked]:bg-surface-alt">
                    <input type="radio" name="role" value="{{ $key }}" @checked(old('role', $user->role ?: 'editor') === $key) class="mt-1 size-4 accent-brand">
                    <span><span class="block text-sm font-semibold">{{ $r['label'] }}</span><span class="block text-sm text-ink/80">{{ $r['description'] }}</span></span>
                </label>
            @endforeach
        </div>
    </fieldset>
    <div><label class="field-label" for="password">Password {{ $user->exists ? '(leave blank to keep)' : '' }}</label><input id="password" type="password" name="password" autocomplete="new-password" @required(! $user->exists) class="field-input"><p class="mt-1 text-xs text-ink/70">At least 10 characters.</p></div>
    <div class="flex gap-3"><button class="btn btn-dark">Save</button><a class="btn btn-outline" href="{{ route('admin.users.index') }}">Cancel</a></div>
</form>
@endsection
