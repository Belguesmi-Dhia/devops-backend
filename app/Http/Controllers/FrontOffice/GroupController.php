<?php

namespace App\Http\Controllers\FrontOffice;

use App\Http\Controllers\Controller;
use App\Http\Resources\FrontOffice\Group\GroupListMessagesResource;
use App\Http\Resources\FrontOffice\Group\GroupMessagesResource;
use App\Http\Resources\FrontOffice\Group\GroupMessagesUserNotInResource;
use App\Http\Resources\FrontOffice\Group\GroupResource;
use App\Http\Resources\FrontOffice\Group\MessageResource;
use App\Models\Group;
use App\Models\Message;
use App\Models\User;
use App\Repositories\GroupRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GroupController extends Controller
{
    protected $groupRepository;

    public function __construct(GroupRepository $groupRepository)
    {
        $this->groupRepository = $groupRepository;
        $this->middleware('role:student');

    }

    public function index(Request $request)
    {
        $groups = $this->groupRepository->all($request);

        return response()->json(['data' => GroupResource::collection($groups)]);
    }
    public function userGroups(Request $request)
    {
        $groups = $this->groupRepository->list($request);
        return response()->json(['user_groups' => GroupListMessagesResource::collection($groups['user_groups']),
            'recommendations' => GroupListMessagesResource::collection($groups['recommendations']),'others' => GroupListMessagesResource::collection($groups['others'])]);
    }
    public function userGroup($id)
    {
        $group = $this->groupRepository->find($id);

        $grp = $this->groupRepository->userGroup($group);
       // if ($grp instanceof Group) {
            if($grp['inGroup']) {
                return response()->json(['data' => new GroupMessagesResource($grp['group']) ,'user_status' => $grp['user_status']]);
            }else{
                return response()->json(['data' => new GroupMessagesUserNotInResource($grp['group']),'user_status' => $grp['user_status']]);
            }
      /*  } elseif ($grp instanceof \Illuminate\Http\JsonResponse) {
            // Extract the content from the JsonResponse and access the "message" key
            $content = json_decode($grp->getContent(), true);
            $message = $content['message'] ?? null;
            if($message == 'User is not in relation with this group.'){
                return response()->json(['data' => new GroupMessagesUserNotInResource($group)]);
            }
            return response()->json(['message' => $message], 403);
        } else {
            return response()->json(['message' => $grp], 403);
        }*/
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
    public function userJoin($id)
    {
        $group = $this->groupRepository->find($id);

        $data = $this->groupRepository->userJoin($group);

        return response()->json(['message' => 'user joined group successfully','data' => new GroupResource($data)]);
    }
    public function userLeave($id)
    {
        $group = $this->groupRepository->find($id);

        $data = $this->groupRepository->userLeave($group);

        return response()->json(['message' => 'user leaved group successfully']);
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
    public function createMessage(Request $request)
    {
        $request->validate([
            'group_id' => 'required|exists:groups,id',
            //'message' => 'required|string',
        ]);
        $data = $this->groupRepository->createMessage($request->all());

        return response()->json(['message' => 'user send message successfully','data' => new MessageResource($data)]);
    }
    public function deleteMessage($id)
    {
        $message = Message::find($id);
        if($message->user_id == Auth::user()->id) {
            $this->groupRepository->deleteMessage($message);

            return response()->json(['message' => 'user delete message successfully']);
        }else{
            return response()->json(['message' => 'You are not authorized to delete this message.'], 403);

        }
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
    public function mute(Request $request , $id)
    {
        $group = $this->groupRepository->find($id);

        try {
            $this->groupRepository->isMute($request,$group);

            return response()->json(['message' => 'Group muted successfully']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error muted group'], 500);
        }
    }
}
