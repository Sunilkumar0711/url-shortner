<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Invite New Team Member') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">

                <form method="POST" action="{{ route('admin.invite.member.post') }}" class="space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-end">

                        <!-- Name -->
                        <div>
                            <x-label for="name" value="Name" />
                            <x-input id="name" class="block mt-1 w-full" type="text" name="name"
                                placeholder="User Name" required />
                        </div>

                        <!-- Email -->
                        <div>
                            <x-label for="email" value="Email" />
                            <x-input id="email" class="block mt-1 w-full" type="email" name="email"
                                placeholder="ex. sample@example.com" required />
                        </div>

                        <!-- Role -->
                        <div>
                            <x-label for="role" value="Role" />
                            <select name="role" id="role"
                                class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                                @foreach ($roles as $role)
                                    <option value="{{ $role }}" {{ old('role') == $role ? 'selected' : '' }}>
                                        {{ ucfirst($role) }}
                                    </option>
                                @endforeach
                               
                            </select>
                        </div>

                    </div>

                    <!-- Submit -->
                    <div class="pt-4">
                        <button type="submit" class="px-4 py-2 bg-gray-800 border text-white">
                            Send Invitation
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
