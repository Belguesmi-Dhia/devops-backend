<?php

namespace App\Http\Controllers\FrontOffice;

use App\Http\Controllers\Controller;
use App\Http\Resources\FrontOffice\UserResource;
use App\Http\Resources\FrontOffice\UserSimpleResource;
use App\Models\Follower;
use App\Models\User;
use Illuminate\Http\Request;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    private UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
        $this->middleware('role:student');
    }

    public function show(Request $request)
    {
        $userId = $request->userId;

        $user = $this->userRepository->getUserById($userId);

        return response()->json([
            'entity' => 'user',
            'action' => 'show',
            'result' => 'success',
            'data' => new UserResource($user)
        ], 200);
    }

    public function update($id,Request $request)
    {
        $this->userRepository->updateUser($id, $request);

        return response()->json([
            'entity' => 'user',
            'action' => 'update',
            'result' => 'success'
        ], 200);
    }
    public function updatePW($id,Request $request)
    {
        $user = User::findOrFail($id);
        //validate incoming request
        $this->validate($request, [
            'old_password' => 'required',
            'new_password' => 'required|confirmed|different:old_password'
        ]);
        if (Hash::check($request->old_password, $user->password) == false) {
            return response()->json([
                'entity' => 'user',
                'action' => 'ChangePw',
                'result' => 'failed',
                'message' => 'wrong old password'
            ], 409);
        }
        $this->userRepository->updatePWUser($id, $request);

        return response()->json([
            'entity' => 'user',
            'action' => 'update',
            'result' => 'success'
        ], 200);
    }
    public function destroy(Request $request)
    {
        $userId = $request->userId;

        $this->userRepository->deleteUser($userId);

        return response()->json([
            'entity' => 'user',
            'action' => 'delete',
            'result' => 'success'
        ], 200);
    }
    public function follower(Request $request)
    {
        $user = Auth::user();
        $follow = Follower::where('user_id',$user->id)->where('follower_id',$request->follower_id)->first();
        if(!$follow) {
            $this->userRepository->follower($request,$user);
        }else{
            return response()->json(['message' => 'User is already being followed.'], 409);
        }

        return response()->json([
            'entity' => 'user',
            'action' => 'follower',
            'result' => 'success',

        ], 200);
    }
    public function removeFollower(Request $request)
    {

        $this->userRepository->removeFollower($request);

        return response()->json([
            'entity' => 'user',
            'action' => 'removeFollower',
            'result' => 'success'
        ], 200);
    }
    public function getFollowersForUser()
    {

       $users = $this->userRepository->getFollowersForUser();

        return response()->json([
            'entity' => 'user',
            'action' => 'getFollowersForUser',
            'result' => 'success',
            'data' =>  UserSimpleResource::collection($users)

        ], 200);
    }
    public function userStat()
    {

        $stats = $this->userRepository->userStat();

        return response()->json([
            'entity' => 'user',
            'action' => 'userStat',
            'result' => 'success',
            'data' =>  $stats

        ], 200);
    }
}
