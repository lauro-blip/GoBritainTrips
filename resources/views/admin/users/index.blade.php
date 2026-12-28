@extends('layouts.admin')
@section('title', 'Users')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3"><h1 class="!text-3xl">Users and roles</h1><a class="btn btn-primary" href="{{ route('admin.users.create') }}">Add user</a></div>
<div class="card mt-6 overflow-x-auto"><table class="w-full text-left text-sm">
    <thead class="bg-surface-alt"><tr><th class="px-4 py-3">Name</th><th>Email</th><th>Username</th><th>Role</th><th class="hidden md:table-cell">Last sign-in</th><th class="pr-4 text-right">Actions</th></tr></thead>
    <tbody>@foreach($users as $u)
        <tr class="border-t border-brand/10"><td class="px-4 py-3">{{ $u->name }}@if($u->id === auth('admin')->id()) <span class="text-xs">(you)</span>@endif</td><td>{{ $u->email }}</td><td>{{ $u->username ?: '-' }}</td>
            <td><span class="rounded-full bg-surface-alt px-2.5 py-0.5 text-xs font-semibold text-brand">{{ $u->roleLabel() }}</span></td>
            <td class="hidden whitespace-nowrap md:table-cell">{{ $u->last_login_at?->diffForHumans() ?: 'Never' }}</td>
            <td class="py-3 pr-4"><div class="flex justify-end gap-2"><a class="btn btn-outline !min-h-9 !px-3 !py-1" href="{{ route('admin.users.edit', $u) }}">Edit</a>
                <form method="POST" action="{{ route('admin.users.destroy', $u) }}" data-confirm="Remove this user?">@csrf @method('DELETE')<button class="btn !min-h-9 !px-3 !py-1 border border-danger text-danger hover:bg-danger hover:text-white">Delete</button></form></div></td></tr>
    @endforeach</tbody></table></div>
<div class="card mt-6 p-5 sm:p-6"><h2 class="!text-xl">What each role can do</h2>
    <dl class="mt-3 grid gap-3 text-sm sm:grid-cols-2">@foreach(\App\Support\AdminRoles::ROLES as $r)<div><dt class="font-semibold">{{ $r['label'] }}</dt><dd class="text-ink/80">{{ $r['description'] }}</dd></div>@endforeach</dl></div>
@endsection
