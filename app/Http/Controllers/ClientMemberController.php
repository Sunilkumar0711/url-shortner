<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ShortUrl;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class ClientMemberController extends Controller
{

    public function index(Request $request)
    {

        // dd(auth());


        // dd(Auth()->user()->roles[0]['name']);

        $urls = ShortUrl::where('user_id', auth()->id())->get();

        $admins = User::with('roles')->get();

        // dd($urls, $admins->toArray());

        return view('admin.client.client', [
            'urls' => $urls,
            'members' => $admins,

        ]);
    }



    public function shortLink(Request $request)
    {
// dd('d');
        return view('admin.client.short-link');
    }


    public function shortLinkStore(Request $request)
    {
        // Validate the request data
        $request->validate([
            'url' => 'required|url',
        ]);

        $shortCode = Str::random(12);

        $data = new ShortUrl();
        $data->original_url = $request->input('url');
        $data->short_code = $shortCode;
        $data->user_id = auth()->id();
        $data->company_id = auth()->user()->company_id;
        $data->save();


        // Auth()->user()->roles[0]['name']


        $role = Auth()->user()->roles[0]['name'];

        // dd($data);



        return redirect()->route(strtolower($role) . '.dashboard')
            ->with('success', 'Short link generated successfully!');
    }
}
