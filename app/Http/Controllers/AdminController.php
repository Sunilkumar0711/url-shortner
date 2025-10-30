<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ShortUrl;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class AdminController extends Controller
{
    public function index(Request $request)
    {

        // dd(auth()->user());

        $urls = ShortUrl::where('user_id', auth()->id())->get();

        $admins = User::with(['roles', 'hitUrls'])->withCount('shortUrls')
            ->where('current_team_id', auth()->id())
            ->get()
            ->map(function ($user) {
                $user->total_clicks = $user->hitUrls->sum('clicks');
                return $user;
            });


        // dd($urls, $admins->toArray());



        return view('admin.dashboard', [
            'urls' => $urls,
            'members' => $admins,
        ]);
    }


    public function shortLink(Request $request)
    {

        return view('admin.short-link');
    }


    public function shortLinkStore(Request $request)
    {

        dd('s');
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



        $role = Auth()->user()->roles[0]['name'];

        // dd($data);



        return redirect()->route(strtolower($role) . '.dashboard')
            ->with('success', 'Short link generated successfully!');
    }


    public function redirectShortLink(Request $request, $slug)
    {
        // dd('Redirecting...');
        $slug = request()->route('slug');
        // dd($slug);

        $shortUrl = ShortUrl::where('short_code', $slug)->firstOrFail();

        $shortUrl->increment('clicks');

        return redirect($shortUrl->original_url);
    }



    public function invite(Request $request)
    {

        $roles = Role::where('name', '!=', 'SuperAdmin')->pluck('name', 'id');
        return view('admin.invite-member', [
            'roles' => $roles,
        ]);
    }



    public function inviteStore(Request $request)
    {
        // dd('Inviting Member...', $request->all());
        // Validate the request data
        $request->validate([
            'email' => 'required|email|unique:users,email',
            'name' => 'required|string|max:255',
        ]);

        $member = new User();
        $member->name = $request->input('name');
        $member->email = $request->input('email');
        $member->current_team_id  =  auth()->id();
        $member->company_id = auth()->user()->company_id;
        $member->password = 'Admin#123'; // Generate a random password
        // $member->password = bcrypt(Str::random(10)); // Generate a random password
        $member->save();

        $user = User::find($member->id);


        $user->assignRole($request->input('role'));





        return redirect()->route('admin.invite.member')->with('success', 'Member invited successfully!');
    }
}
