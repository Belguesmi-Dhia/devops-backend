<?php

namespace App\Repositories;

use App\Events\MessageEvent;
use App\Jobs\MessageJob;
use App\Models\File;
use App\Models\Group;
use App\Models\Message;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Foundation\Bus\DispatchesJobs;

class GroupRepository
{
    use DispatchesJobs;

    public function all($request)
    {
        $query = Group::query();

        // Check if a search parameter is provided
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where('name', 'like', '%' . $search . '%');
        }
        if ($request->paginate) {
            $groups = $query->paginate($request->per_page ?? 10);
        } else {
            $groups = $query->get();
        }
        return $groups;
    }

    public function list($request)
    {
        $user = Auth::user();
        $query = Group::query();
        $other = [];
        $existingGroupIds = $user->groups->pluck('id')->toArray();
        $recommendations = Group::whereNotIn('id', $existingGroupIds)
            ->where('diploma_id', $user->diploma_id)
            ->withCount('users') // Count the number of users in each group
            ->orderByDesc('users_count') // Order by the number of users in descending order
            ->take(4) // Limit to 4 recommendations
            ->get();
        // Check if a search parameter is provided
        if ($request->search) {
            $search = $request->input('search');
            $query->where('name', 'like', '%' . $search . '%');
            $other = Group::where('name', 'like', '%' . $search . '%')
                ->whereDoesntHave('users', function ($userQuery) use ($user) {
                    $userQuery->where('user_id', $user->id);
                })->get();

        }

        $query->whereHas('users', function ($userQuery) use ($user) {
            $userQuery->where('user_id', $user->id)
                ->where('group_user.status', 'ACTIVATED')
                ->orWhere('group_user.status', 'PENDING'); // Specify the pivot table name
        });

        $groups = $query->get();
        return [
            'user_groups' => $groups,
            'recommendations' => $recommendations,
            'others' => $other
        ];
    }

    public function userGroup(Group $group)
    {
        $user = Auth::user();

        // Check if the user is in relation with the specified group
        if ($user->groups->contains($group)) {
            $currentStatus = $group->users()->find($user->id)->pivot->status;
            if ($currentStatus == 'ACTIVATED') {
                // Only update 'last_seen' if the current status is not 'ACTIVATED'
                $group->users()->updateExistingPivot($user->id, [
                    'last_seen' => now()
                ]);
                return ["group" => $group, "inGroup" => true , "user_status" => $currentStatus];
            } else {
                // Status is already 'ACTIVATED', return a message
               // return response()->json(['message' => 'Cannot see messages. Status is already ' . $currentStatus], 403);
                return ["group" => $group, "inGroup" => false ,"user_status" => $currentStatus];
            }
        } else {
            // User is not in relation with the specified group
           // return response()->json(['message' => 'User is not in relation with this group.'], 403);
            return ["group" => $group, "inGroup" => false,"user_status" => false ];
        }
    }


    public function find($id)
    {
        return Group::findOrFail($id);
    }

    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {
            $group = new Group();
            $group->name = $data['name'];
            $group->description = $data['description'];
            $group->status = $data['status'];
            $group->user_id = $data['user_id'];
            if ($data['diploma_id']) {
                $group->diploma_id = $data['diploma_id'];
            }
            if ($data['subject_id']) {
                $group->subject_id = $data['subject_id'];
            }
            if ($data['image']) {
                $image = $data['image'];
                $name = Str::uuid()->toString() . '.' . $image->getClientOriginalExtension();
                $image->move(base_path('/public/images/groups/'), $name); // your folder path
                $group->image = env('APP_URL') . '/images/groups/' . $name;
            }
            $group->save();
            $user = Auth::user();
            $group->users()->attach($user, [
                'status' => 'ACTIVATED'
            ]);
            return $group;
        });
    }

    public function update(Group $group, array $data)
    {
        return DB::transaction(function () use ($group, $data) {
            $group->name = $data['name'];
            $group->description = $data['description'];
            $group->status = $data['status'];
            $group->user_id = $data['user_id'];
            if ($data['diploma_id']) {
                $group->diploma_id = $data['diploma_id'];
            }
            if ($data['subject_id']) {
                $group->subject_id = $data['subject_id'];
            }
            if ($data['image']) {
                $image = $data['image'];
                $name = Str::uuid()->toString() . '.' . $image->getClientOriginalExtension();
                $image->move(base_path('/public/images/groups/'), $name); // your folder path
                $group->image = env('APP_URL') . '/images/groups/' . $name;
            }
            $group->save();

            return $group;
        });
    }

    public function userJoin(Group $group)
    {
        $user = Auth::user();
        $group->users()->attach($user, [
            'status' => 'PENDING'
        ]);

        return $group;

    }

    public function userLeave(Group $group)
    {
        $user = Auth::user();
        $group->users()->detach($user);

        return $group;

    }

    public function addMember(Group $group, $user_ids)
    {
        foreach ($user_ids as $id) {
            $user = User::find($id);
            $group->users()->attach($user, [
                'status' => 'ACTIVATED'
            ]);
        }
        return $group;
    }

    public function deleteMember(Group $group, $user)
    {
        $group->users()->detach($user);
        return $group;
    }

    public function updateUserStatus(Group $group, User $user, $status)
    {
        return DB::transaction(function () use ($group, $user, $status) {
            $group->setStatusForUser($user, $status);

            return $group;
        });
    }

    public function delete(Group $group)
    {
        return DB::transaction(function () use ($group) {
            $group->delete();
        });
    }

    public function createMessage(array $data)
    {
        $user = Auth::user();
        $group = Group::find($data['group_id']);
        return DB::transaction(function () use ($data, $user, $group) {
            $message = new Message();
            if(isset($data['message'])) {
                $message->message = $data['message'];
            }
            $message->group_id = $data['group_id'];
            $message->user_id = Auth::user()->id;
            $message->save();
            if(isset($data['files'])) {
                foreach ($data['files'] as $file) {
                    $fl = new File();
                    $name = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
                    $file->move(base_path('/public/images/files/'), $name); // your folder path
                    $fl->path = env('APP_URL') . '/images/files/' . $name;
                    $fl->message_id = $message->id;
                    $fl->save();
                }
            }
            if(isset($data['image'])) {
                // Assuming $base64_encoded_file_data contains your base64 encoded file content
                //$base64_parts = explode(';', $data['image']);
                //$base64_parts = explode('/', $base64_parts[0]);
                //$file_extension = $base64_parts[1];
                $file_data = base64_decode($data['image']);
                $name = Str::uuid()->toString() . '.png' ;

                $file_path = public_path() .'/images/files/' . $name; // Adjust the path as necessary

                file_put_contents($file_path, $file_data);

                $fl = new File();
                $fl->path = env('APP_URL') . '/images/files/' . $name;
                $fl->message_id = $message->id;
                $fl->save();
            }
                //event(new MessageEvent($group, $data['message'], $user));
            $this->dispatch(new MessageJob($group, $message, $user));

            return $message;
        });
    }

    public function deleteMessage(Message $message)
    {
        return DB::transaction(function () use ($message) {
            $message->delete();
        });
    }

    public function isMute($request, Group $group)
    {
        $userId = Auth::user()->id;
        return DB::transaction(function () use ($group, $userId, $request) {
            $group->users()->updateExistingPivot($userId, ['is_mute' => $request->is_mute]);
        });
    }

    public function groupMembers(Group $group, $perPage = 10, $page = 1, $paginate = 0, $search)
    {
        $query = $group->users(); // Start with the base query
        // Apply search if a search term is provided
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('firstname', 'like', '%' . $search . '%')
                    ->orWhere('lastname', 'like', '%' . $search . '%');
            });
        }

        // Check if pagination is requested
        if ($paginate == 1) {
            $groupMembers = $query->paginate($perPage, ['*'], 'page', $page);
        } else {
            $groupMembers = $query->get();
        }

        return $groupMembers;
    }

    public function membersNotInGroup(Group $group, $perPage = 10, $page = 1, $paginate = 0, $search)
    {

        $usersWithoutGroup = User::whereDoesntHave('groups', function ($query) use ($group) {
            $query->where('group_id', $group->id);
        })
            ->whereHas('roles', function ($query) {
                $query->where('name', 'student');
            });
        if ($search) {
            $usersWithoutGroup->where(function ($q) use ($search) {
                $q->where('firstname', 'like', '%' . $search . '%')
                    ->orWhere('lastname', 'like', '%' . $search . '%');
            });
        }

        if ($paginate == 1) {
            $groupMembers = $usersWithoutGroup->paginate($perPage, ['*'], 'page', $page);
        } else {
            $groupMembers = $usersWithoutGroup->get();
        }
        return $groupMembers;
    }

}
