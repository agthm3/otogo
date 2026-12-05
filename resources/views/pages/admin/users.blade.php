@extends('layouts.admin-tailwind')

@section('title', 'Akun & Role — Otogo')
@section('header', 'Manajemen Akun & Role')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
            <tr>
                <th class="px-4 py-3">Nama</th>
                <th class="px-4 py-3">Email</th>
                <th class="px-4 py-3">Role Saat Ini</th>
                <th class="px-4 py-3">Ubah Role</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach ($users as $user)
                <tr>
                    <td class="px-4 py-3 font-semibold text-slate-900">{{ $user->name }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $user->email }}</td>
                    <td class="px-4 py-3">
                        @forelse ($user->roles as $role)
                            <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 mr-1">{{ $role->name }}</span>
                        @empty
                            <span class="text-xs text-slate-400">Belum ada role</span>
                        @endforelse
                    </td>
                    <td class="px-4 py-3">
                        <form action="{{ route('admin.users.roles', $user) }}" method="POST" class="flex flex-wrap items-center gap-3">
                            @csrf
                            @foreach ($roles as $roleName)
                                <label class="inline-flex items-center gap-1 text-xs text-slate-700">
                                    <input type="checkbox" name="roles[]" value="{{ $roleName }}" {{ $user->hasRole($roleName) ? 'checked' : '' }} class="rounded border-slate-300 text-emerald-600">
                                    {{ $roleName }}
                                </label>
                            @endforeach
                            <button type="submit" class="px-3 py-1 rounded-lg bg-emerald-600 text-white text-xs font-semibold">Simpan</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $users->links() }}
</div>
@endsection
