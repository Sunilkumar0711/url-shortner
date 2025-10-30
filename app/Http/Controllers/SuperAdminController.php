<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Client;
use App\Models\ShortUrl;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ClientsExport;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class SuperAdminController extends Controller
{

    public function index(Request $request)
    {
        $filter = $request->get('filter', 'this_month');


        $clients = Client::withCount(['users', 'hitUrls', 'shortUrls'])
            ->where('user_id', auth()->id());


        switch ($filter) {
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


        $clients = $clients->get();


        return view('dashboard', [
            'clients' => $clients,
            'filter' => $filter,
        ]);
    }

    public function invite(Request $request)
    {



        // dd('Super Admin Dashboard');
        return view('admin.client.invite-client');
    }


    public function inviteStore(Request $request)
    {
        // Validate the request data
        $request->validate([
            'email' => 'required|email|unique:users,email',
            'name' => 'required|string|max:255',
        ]);


        $client = new Client();
        $client->name = $request->input('name');
        $client->email = $request->input('email');
        $client->user_id = auth()->id();
        $client->save();



        $member = new User();
        $member->name = $request->input('name');
        $member->email = $request->input('email');
        $member->current_team_id  =  auth()->id();
        $member->password = $request->input('password');
        $member->company_id = $client->id;
        $member->save();

        $user = User::find($member->id);


        $user->assignRole('Admin');



        return redirect()->route('super.dashboard')->with('success', 'Client invited successfully!');
    }



    public function download(Request $request)
    {
        $filter = $request->get('filter', 'this_month');
        return Excel::download(new ClientsExport($filter), 'clients.xlsx');
    }
}
