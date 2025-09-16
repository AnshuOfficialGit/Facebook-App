<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\FriendRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $users = User::count();
        $requests = FriendRequest::where('receiver_id', Auth::user()->id)->where('accepted', 0)->count();
         $friends = $request->user()->friends->count();;

        return view('backend.pages.dashboard.dashboard',compact('users','requests','friends'));
    }
    public function profile()
    {
        $user = User::where('id', auth()->user()->id)->first();
        return view('backend.pages.profile.details', compact('user'));
    }
    public function update(Request $request)
    {
        $user = auth()->user();
        $data = $request->validate([
            'name' => 'required|string|max:255',
        ]);
        $user->update($data);
        return redirect()->back()->with('success', 'Profile updated successfully.');
    }



}
