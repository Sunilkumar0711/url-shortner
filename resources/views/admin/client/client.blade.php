<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 mb-4 d-flex justify-between">
                <a href="{{ route('member.short.link') }}" class="text-blue-500 hover:text-blue-700">Generate short
                    URL</a>

            </div>

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">

                <table id="" class="display" style="width:100%">
                    <thead>
                        <tr>

                            <th>Short Url</th>
                            <th>Long Url</th>
                            <th> Hits </th>
                            <th> User Name </th>
                            <th> Created At </th>


                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($urls as $item)
                            <tr class="text-center">
                                <td>
                                    <a href="{{ route('short.redirect', $item->short_code) }}" target="_blank">
                                        {{ route('short.redirect', $item->short_code) }}
                                    </a>

                                </td>
                                <td>
                                    <a href="{{ $item->original_url }}" target="_blank">
                                        {{ Str::limit($item->original_url, 50) }}
                                    </a>
                                </td>
                                <td>{{ $item->clicks ?? 0 }}</td>
                                <td>{{ $item->user->name ?? 'N/A' }}</td>
                                <td>{{ $item->created_at->format('d M Y') }}</td>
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
