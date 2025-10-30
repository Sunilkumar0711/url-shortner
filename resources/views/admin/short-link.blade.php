<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Client') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">

                <form method="POST" action="{{route('admin.short.link.post')}}" class="space-y-6">
                    @csrf

                  

                    <div class="mt-4">
                        <x-label for="long_url" value="Long URL" />
                        <x-input id="long_url" class="block mt-1 w-full" type="url" name="url" required autofocus />
                        
                    </div>


                    <input type="submit" value="Submit" name="submit"  class="px-4 py-2 bg-gray-800 border text-white" />
                       

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
