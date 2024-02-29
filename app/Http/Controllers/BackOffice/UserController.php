<?php

namespace App\Http\Controllers\BackOffice;

use App\Http\Controllers\Controller;
use App\Http\Resources\BackOffice\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    private UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
        $this->middleware('role:admin');
    }

    public function index(Request $request)
    {
        $users = $this->userRepository->getAllUsers($request);

        return response()->json([
            'entity' => 'user',
            'action' => 'all',
            'result' => 'success',
            'data' => $request->paginate == 1 ? UserResource::collection($users->items()) : UserResource::collection($users),
            'paginator' => $request->paginate == 1 ? $this->getPagination($users) : []
        ], 200);
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'firstname' => 'required',
            'lastname' => 'required',
            'email' => 'required|string|unique:users',
            'password' => 'required',
            'roles' => 'required',
            'username' => 'string|unique:users',
            'diploma_id' => 'required|exists:diplomas,id',

        ]);

        $user = $this->userRepository->createUser($request);

        return response()->json([
            'entity' => 'user',
            'action' => 'store',
            'result' => 'success'
        ], 200);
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
        $user = User::find($id);
        $this->validate($request, [
            'firstname' => 'required',
            'lastname' => 'required',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'username' => 'string|unique:users,username,'.$user->id,
            'diploma_id' => 'required|exists:diplomas,id',

        ]);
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
    public function changeStatus($id,Request $request)
    {
        $user = User::findOrFail($id);
        //validate incoming request
        $this->validate($request, [
            'status' => 'required|in:ACTIVE,PENDING,DISABLED'
        ]);
        $this->userRepository->changeUserStatus($id, $request);

        return response()->json([
            'entity' => 'user',
            'action' => 'changeStatus',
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
}
