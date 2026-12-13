@extends('layouts.app')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Staff Management</h1>
        <p class="text-sm text-slate-500 mt-1">Create staff accounts and manage access roles</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Create Staff Form --}}
        <div class="bg-white p-5 rounded-lg shadow border border-slate-200 h-fit">
            <h2 class="text-lg font-semibold mb-4">Add Staff Account</h2>
            <form action="{{ route('staff.store') }}" method="POST" class="space-y-3 text-sm">
                @csrf

                <div>
                    <label class="block font-medium mb-1">Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="w-full border rounded px-3 py-2" required>
                </div>

                <div>
                    <label class="block font-medium mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="w-full border rounded px-3 py-2" required>
                </div>

                <div>
                    <label class="block font-medium mb-1">Role</label>
                    <select name="role" class="w-full border rounded px-3 py-2 bg-white" required>
                        <option value="receptionist" @selected(old('role') === 'receptionist')>Receptionist</option>
                        <option value="housekeeping" @selected(old('role') === 'housekeeping')>Housekeeping</option>
                        <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                    </select>
                </div>

                <div>
                    <label class="block font-medium mb-1">Password</label>
                    <input type="password" name="password" class="w-full border rounded px-3 py-2" required>
                </div>

                <div>
                    <label class="block font-medium mb-1">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="w-full border rounded px-3 py-2" required>
                </div>

                <button type="submit" class="w-full bg-sky-600 hover:bg-sky-700 text-white font-medium py-2 rounded">
                    Create Staff
                </button>
            </form>
        </div>

        {{-- Staff List & Role Switcher --}}
        <div class="lg:col-span-2 bg-white rounded-lg shadow border border-slate-200 overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 uppercase text-xs">
                    <tr>
                        <th class="p-3.5">Name</th>
                        <th class="p-3.5">Email</th>
                        <th class="p-3.5">Role</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach ($staffMembers as $member)
                        <tr class="hover:bg-slate-50">
                            <td class="p-3.5 font-medium text-slate-900">{{ $member->name }}</td>
                            <td class="p-3.5 text-slate-600">{{ $member->email }}</td>
                            <td class="p-3.5">
                                <form action="{{ route('staff.role', $member) }}" method="POST" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="role" class="border rounded px-2 py-1 text-xs bg-white">
                                        <option value="admin" @selected($member->role === 'admin')>admin</option>
                                        <option value="receptionist" @selected($member->role === 'receptionist')>receptionist</option>
                                        <option value="housekeeping" @selected($member->role === 'housekeeping')>housekeeping</option>
                                    </select>
                                    <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white px-2.5 py-1 rounded text-xs">
                                        Save
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection