<?php

namespace App\Http\Controllers\BackOffice;

use App\Http\Controllers\Controller;
use App\Http\Resources\BackOffice\UserResource;
use App\Http\Resources\FrontOffice\Group\GroupResource;
use App\Models\User;
use App\Repositories\GroupRepository;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    protected $groupRepository;

    public function __construct(GroupRepository $groupRepository)
    {
        $this->groupRepository = $groupRepository;
        $this->middleware('role:admin');

    }

    public function index(Request $request)
    {
        $groups = $this->groupRepository->all($request);

        return response()->json([
            'entity' => 'Group',
            'action' => 'all',
            'result' => 'success',
            'data' => $request->paginate == 1 ? GroupResource::collection($groups->items()) : GroupResource::collection($groups),
            'paginator' => $request->paginate == 1 ? $this->getPagination($groups) : []
        ], 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        try {
            $group = $this->groupRepository->create($request->all());

            return response()->json(['message' => 'Group created successfully', 'data' => new GroupResource($group)]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error creating group'], 500);
        }
    }

    public function show($id)
    {
        $group = $this->groupRepository->find($id);

        return response()->json(['data' => new GroupResource($group)]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $group = $this->groupRepository->find($id);

        try {
            $updatedGroup = $this->groupRepository->update($group, $request->all());

            return response()->json(['message' => 'Group updated successfully', 'data' => new GroupResource($updatedGroup)]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error updating group'], 500);
        }
    }
    public function updateUserStatus($id,Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'status' => 'required|in:PENDING,ACTIVATED,BLOCKED,DISABLED',
        ]);
        $group = $this->groupRepository->find($id);
        $user = User::find($request->user_id);
        $data = $this->groupRepository->updateUserStatus($group,$user,$request->status);

        return response()->json(['message' => 'user joined group successfully','data' => new GroupResource($data)]);
    }
    public function destroy($id)
    {
        $group = $this->groupRepository->find($id);

        try {
            $this->groupRepository->delete($group);

            return response()->json(['message' => 'Group deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error deleting group'], 500);
        }
    }
    public function addMember($id,Request $request)
    {
        $request->validate([
            'user_id' => 'required',
        ]);
        $group = $this->groupRepository->find($id);
        //$user = User::find($request->user_id);

        $this->groupRepository->addMember($group,$request->user_id);

        return response()->json(['message' => 'user joined group successfully']);
    }
    public function deleteMember($id,Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);
        $group = $this->groupRepository->find($id);
        $user = User::find($request->user_id);
        $this->groupRepository->deleteMember($group,$user);

        return response()->json(['message' => 'user deleted from group successfully']);
    }
    public function members($id,Request $request)
    {
        $group = $this->groupRepository->find($id);
        $members = $this->groupRepository->groupMembers($group,$request->perPage,$request->page,$request->paginate,$request->search);

        return response()->json([
            'entity' => 'Group',
            'action' => 'all',
            'result' => 'success',
            'data' => $request->paginate == 1 ? UserResource::collection($members->items()) : UserResource::collection($members),
            'paginator' => $request->paginate == 1 ? $this->getPagination($members) : []
        ], 200);
    }
    public function membersNotInGroup($id,Request $request)
    {
        $group = $this->groupRepository->find($id);
        $members = $this->groupRepository->membersNotInGroup($group,$request->perPage,$request->page,$request->paginate,$request->search);

        return response()->json([
            'entity' => 'Group',
            'action' => 'all',
            'result' => 'success',
            'data' => $request->paginate == 1 ? UserResource::collection($members->items()) : UserResource::collection($members),
            'paginator' => $request->paginate == 1 ? $this->getPagination($members) : []        ], 200);
    }
}
