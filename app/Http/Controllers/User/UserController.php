<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Mail\AddFriendEmail;
use App\Models\FriendRequest;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class UserController extends Controller
{
    /**
     * Code for You may know
     */
    public function index()
    {
        $userId = Auth::user()->id;

        /**
         * This below query is fetching the friends data of authenticated Users.
         */
        $friendIds = DB::table('friend_user')
            ->where('user_id', $userId)
            ->orWhere('friend_id', $userId)
            ->get()
            ->map(function ($item) use ($userId) {
                return $item->user_id == $userId ? $item->friend_id : $item->user_id;
            })
            ->toArray();

        /**
         * The Below query is to get the sent friend request
         */
        $sentRequests = FriendRequest::where('sender_id', $userId)
            ->where('accepted', 0)
            ->pluck('receiver_id')
            ->toArray();

        /**
         * the below query is used to fetch the users which are not friends, send requests and excluding self.
         */
        $users = User::where('id', '!=', $userId)
            ->whereNotIn('id', $friendIds)
            ->orderBy('id', 'desc')
            ->get();

        return view('backend.pages.users.list', compact('users', 'sentRequests'));
    }
    /**
     * Code for My Friends List
     */
    public function myFriends(Request $request)
    {
        /**
         * The below query is used to get the users who are my friends we have pass the users for that purpose.
         */
        $friends = $request->user()->friends;
        return view('backend.pages.users.my-friends', compact('friends'));
    }

    /**
     * Code for Add Friend
     */
    public function addFriend(User $receiver)
    {
        /**
         * This code is used to Send the Friend request to the list of registered Users.
         */
        DB::beginTransaction();
        try {
            FriendRequest::create([
                'sender_id' => Auth::user()->id,
                'receiver_id' => $receiver->id,
            ]);

            $data = [
                'recipient_name' => $receiver->name,
                'sender_name' => Auth::user()->name,
                'action_url' => url('admin/users/requests')
            ];
             DB::commit();

            Mail::to($receiver->email)->send(new AddFriendEmail($data));
            return back()->with('success', 'Friend request send successfully!');

        } catch (Exception $ex) {
            DB::rollBack();
            return back()->with('error', 'Something went wrong!!');
        }
    }
    /**
     * Code for getting all the request sent by other users
     */
    public function allRequest()
    {
        /**
         * The below query is used to get the request sent by other users here only request are visible whose status is 0 means not accepted yet.
         */
        $requests = FriendRequest::with('users')->where('receiver_id', Auth::user()->id)->where('accepted', 0)->orderBy('id', 'desc')->get();

        return view('backend.pages.users.request', compact('requests'));
    }
    /**
     * Code for Accepting the reuqest sent by users
     */
    public function acceptReuqest($id)
    {
        DB::beginTransaction();
        try {
            $request = FriendRequest::findOrFail($id);
            /** Find the request via Id  */
            $request->accepted = true;
            $request->save();
            /** Update the records */
            auth()->user()->friends()->attach($request->sender_id);
            /** LoggedIn users added as friend */
            User::find($request->sender_id)->friends()->attach(Auth::user()->id);
            DB::commit();
            return back()->with('success', 'Friend request accepted!');
        } catch (Exception $ex) {
            DB::rollBack();
            return back()->with('error', 'Something went wrong!!');
        }
    }


     public function showProfile($id)
    {
        $currentUser = auth()->user();
        $friendUser = User::findOrFail($id);

        // Get all friends of current user
        $currentUserFriends = $currentUser->allFriends()->pluck('id')->toArray();

        // Get all friends of the visited friend
        $friendUserFriends = $friendUser->allFriends()->pluck('id')->toArray();

        // Find intersection (mutual friends)
        $mutualFriendIds = array_intersect($currentUserFriends, $friendUserFriends);

        // Fetch mutual friends' user records
        $mutualFriends = User::whereIn('id', $mutualFriendIds)->get();

        return view('backend.pages.profile.show', compact('friendUser', 'mutualFriends'));
    }
}
