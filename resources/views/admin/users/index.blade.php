<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-xl text-gray-800 uppercase tracking-widest">
            {{ __('System Administration') }}
        </h2>
        <p class="text-[10px] text-gray-400 font-bold uppercase">Control user access levels and roles.</p>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-[2rem] border border-gray-100 p-8">
                <table class="w-full text-sm text-left text-gray-500">
                    <thead class="text-[10px] text-gray-400 uppercase bg-gray-50/50">
                        <tr>
                            <th class="px-6 py-4 font-black">User Details</th>
                            <th class="px-6 py-4 font-black">Current Role</th>
                            <th class="px-6 py-4 font-black text-right">Assign New Role</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($users as $user)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="px-6 py-4">
                                <div class="font-black text-gray-900">{{ $user->name }}</div>
                                <div class="text-[11px] text-gray-400">{{ $user->email }}</div>
                            </td>
                            <td class="px-6 py-4">
                                @foreach($user->getRoleNames() as $role)
                                    <span class="px-3 py-1 bg-indigo-50 text-indigo-600 rounded-full text-[10px] font-black uppercase">
                                        {{ $role }}
                                    </span>
                                @endforeach
                            </td>
                            <td class="px-6 py-4 text-right">
                            @if(auth()->id() !== $user->id)
                                <form action="{{ route('admin.users.updateRole', $user->id) }}" method="POST" class="flex items-center justify-end gap-2">
                                    @csrf @method('PATCH')
                                    <select name="role" class="text-[11px] font-bold uppercase border-gray-200 rounded-lg focus:ring-indigo-500 py-1">
                                        @foreach($roles as $role)
                                            <option value="{{ $role->name }}" {{ $user->hasRole($role->name) ? 'selected' : '' }}>
                                                {{ $role->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="bg-black text-white px-3 py-1.5 rounded-lg text-[10px] font-black uppercase hover:bg-gray-800 transition">
                                        Update
                                    </button>
                                </form>
                            @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>