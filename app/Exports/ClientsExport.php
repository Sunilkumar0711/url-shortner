<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use App\Models\Client;
use Carbon\Carbon;

class ClientsExport implements FromCollection
{
    /**
     * @return \Illuminate\Support\Collection
     */

    protected $filter;

    public function __construct($filter)
    {
        $this->filter = $filter;
    }


    public function collection()
    {
        $clients = Client::withCount(['users', 'hitUrls', 'shortUrls'])
            ->where('user_id', auth()->id());

        switch ($this->filter) {
            case 'today':
                $clients->whereDate('created_at', Carbon::today());
                break;
            case 'last_week':
                $clients->whereBetween('created_at', [Carbon::now()->subWeek(), Carbon::now()]);
                break;
            case 'last_month':
                $clients->whereMonth('created_at', Carbon::now()->subMonth()->month);
                break;
            case 'this_month':
            default:
                $clients->whereMonth('created_at', Carbon::now()->month);
                break;
        }

        return $clients->get(['name', 'email', 'users_count', 'short_urls_count', 'hit_urls_count']);
    }

    public function headings(): array
    {
        return [
            'Name',
            'Email',
            'Users Count',
            'Total Generated URLs',
            'Total URL Hits',
        ];
    }
}
