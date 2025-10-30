<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Client') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">

                <form method="POST" action="" class="space-y-6">
                    @csrf

                    <div class="mt-4">
                        <x-label for="name" value="Client Name" />
                        <x-input id="name" class="block mt-1 w-full" type="text" name="name" required />
                    </div>
                    <div class="mt-4">
                        <x-label for="email" value="Client Email" />
                        <x-input id="email" class="block mt-1 w-full" type="email" name="email" required
                            autofocus />
                    </div>


                    <div class="mt-4">
                        <x-label for="password" value="Password" />
                        <x-input id="password" class="block mt-1 w-full" type="text" name="password" required />
                    </div>

                    <input type="submit" value="Invite Client" name="submit"
                        class="px-4 py-2 bg-gray-800 border text-white" />


                </form>

            </div>
        </div>
    </div>
</x-app-layout>
