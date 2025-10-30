<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 mb-4 d-flex justify-between">
                <x-section-title title="Clients" description="">
                    <x-slot name="aside">
                        <a href="{{ route('super.invite.client') }}" class="text-blue-500 hover:text-blue-700">Invite</a>
                    </x-slot>
                </x-section-title>
            </div>

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                <x-section-title title="Generated Short URLs" description="">
                    <x-slot name="aside">
                        <form action="{{route('super.dashboard')}}" method="GET" id="filterForm" class="inline-flex space-x-2">
                            <select name="filter" id="filter" class="border rounded-md px-2 py-1 text-sm">
                                <option value="this_month" {{ @$filter == 'this_month' ? 'selected' : '' }}>This Month
                                </option>
                                <option value="last_month" {{ @$filter == 'last_month' ? 'selected' : '' }}>Last Month
                                </option>
                                <option value="last_week" {{ @$filter == 'last_week' ? 'selected' : '' }}>Last Week
                                </option>
                                <option value="today" {{ @$filter == 'today' ? 'selected' : '' }}>Today</option>
                            </select>

                            <button type="submit" class="bg-blue-500 px-3 py-1 rounded hover:bg-blue-600">
                                View
                            </button>

                            <a href="{{ route('clients.download', ['filter' => @$filter]) }}"
                                class="bg-blue-500  px-3 py-1 rounded hover:bg-blue-600">
                                Download
                            </a>
                        </form>
                    </x-slot>
                </x-section-title>

                <table id="" class="display" style="width:100%">
                    <thead>
                        <tr>
                            {{-- <th>Id</th> --}}

                            <th>Name</th>
                            <th>Email</th>
                            <th>Users </th>
                            <th>Total Generated Urls </th>
                            <th>Total Urls Hits </th>

                        </tr>
                    </thead>

                    <tbody>
                        @foreach (@$clients as $item)
                            <tr class="text-center">
                                {{-- <td>{{ $item->id }}</td> --}}
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->email }}</td>
                                <td>{{ $item->users_count }}</td>
                                <td>{{ $item->short_urls_count }}</td>
                                <td>{{ $item->hit_urls_count }}</td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <br />



            </div>
        </div>
    </div>

    <script>
        /* Initialization of datatables */
        $(document).ready(function() {
            $('table.display').DataTable();
        });
    </script>
</x-app-layout>
