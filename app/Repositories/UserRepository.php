<?php

namespace App\Repositories;

use App\Models\Favorite;
use App\Models\Follower;
use App\Models\Like;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserRepository
{
    public function getAllUsers($request)
    {
        $pg = false;
        if ($request->has('paginate')) {
            $pg = $request->get('paginate') == 1 ? true : false;
        }
        $per_page = $request->has('per_page') ? $request->per_page : 10;
        $filter = $request->has('filter') ? $request->filter : "";
        $users = new Collection();
        $users = User:: with("roles")->whereHas("roles", function ($q) use ($request) {
            $q->whereIn("name", $request->roles);
        })
            ->where(function ($q) use ($filter) {
                $q->where('firstname', 'LIKE', '%' . $filter . '%')
                    ->where('lastname', 'LIKE', '%' . $filter . '%');
            });
        if ($pg) {
            $users = $users->paginate($per_page);
        } else {
            $users = $users->get();
        }
        return $users;

    }

    public function getUserById($UserId)
    {
        return User::findOrFail($UserId);
    }

    public function deleteUser($UserId)
    {
        DB::transaction(function () use ($UserId) {
            User::destroy($UserId);
        });
    }

    public function createUser($request)
    {
        try {
            DB::transaction(function () use ($request) {
                // Your database operations here
                $user = new User();
                $user->firstname = $request->firstname;
                $user->lastname = $request->lastname;
                $user->email = $request->email;
                $user->password = Hash::make($request->password);
                if($request->username){
                    $user->username = $request->username;
                }
                if($request->diploma_id){
                    $user->diploma_id = $request->diploma_id;
                }
                if ($request->has('image')) {
                    $image = $request->image;
                    $name = Str::uuid()->toString() . '.' . $image->getClientOriginalExtension();
                    $image->move(base_path('/public/images/users/'), $name); // your folder path
                    $user->image = env('APP_URL') . '/images/users/' . $name;
                }
                $user->save();
                foreach ($request->roles as $role) {
                    $user->assignRole($role);
                }                // If an error occurs, throw an exception
            });
            // Transaction was successful
            $message = "Transaction completed successfully!";
        } catch (QueryException $e) {
            // Exception thrown due to a database error
            $message = "Database error occurred: " . $e->getMessage();
        } catch (\Exception $e) {
            // Other exceptions thrown within the transaction
            $message = $e->getMessage();
        }
        return $message;
    }

    public function updateUser($UserId, $request)
    {
        $user = User::find($UserId);
        DB::transaction(function () use ($user, $request) {
            $request->firstname ? $user->firstname = $request->firstname : null;
            $request->lastname ? $user->lastname = $request->lastname : null;
            $request->email ? $user->email = $request->email : null;
            if($request->username){
                $user->username = $request->username;
            }
            if($request->diploma_id){
                $user->diploma_id = $request->diploma_id;
            }
            if ($request->has('image')) {
                $image = $request->image;
                $name = Str::uuid()->toString() . '.' . $image->getClientOriginalExtension();
                $image->move(base_path('/public/images/users/'), $name); // your folder path
                $user->image = env('APP_URL') . '/images/users/' . $name;
            }
            $user->save();
            return $user;
        });
    }

    public function updatePWUser($UserId, $request)
    {
        $user = User::find($UserId);
        DB::transaction(function () use ($user, $request) {
            $user->password = Hash::make($request->new_password);
            $user->save();
            return $user;
        });
    }

    public function changeUserStatus($UserId, $request)
    {
        $user = User::find($UserId);
        DB::transaction(function () use ($user, $request) {
            $user->status = $request->status;
            $user->save();
            return $user;
        });
    }
    public function follower($request,$user)
    {
        $follow = new Follower();
        DB::transaction(function () use ($user, $request,$follow) {
            $follow->user_id = $user->id;
            $follow->follower_id = $request->follower_id;
            $follow->save();
            return $follow;
        });
    }
    public function removeFollower($request)
    {
        $user = Auth::user();
        $follow = Follower::where('user_id',$user->id)->where('follower_id',$request->follower_id)->first();
        if($follow) {
            $follow->delete();
        }
    }
    public function getFollowersForUser()
    {
        $user = Auth::user();

        $followers = Follower::with('follower')->where('user_id', $user->id)->get();
        return $followers->pluck('follower');
    }
    public function userStat()
    {
        $user = Auth::user();
        $suivies = Follower::where('user_id', $user->id)->count();
        $abonnements = Follower::where('follower_id', $user->id)->count();
        $likes =  Like::where('user_id',$user->id)->count();
        return ['suivies' => $suivies,'abonnements'=>$abonnements,'likes'=>$likes];
    }
}
