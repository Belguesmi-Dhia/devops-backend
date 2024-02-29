<?php

namespace App\Repositories;

use App\Models\Favorite;
use App\Models\Follower;
use App\Models\Like;
use App\Models\Media;
use App\Models\Mediafile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MediaRepository
{
    public function all()
    {
        $medias = Media::orderBy('created_at', 'DESC')->get();
        return $medias;
    }

    public function getMediaListForAuthUser($request)
    {
        $authUserId = Auth::user()->id;

        // Retrieve the IDs of users that the authenticated user is following
        $followingIds = Follower::where('user_id', $authUserId)
            ->pluck('follower_id');
        // Retrieve media posted by users that the authenticated user is following
        $followingMediaQuery = Media::whereIn('user_id', $followingIds)
            ->orderBy('created_at', 'DESC');
        // Retrieve the remaining media items (not posted by users that the authenticated user is following)
        $remainingMediaQuery = Media::whereNotIn('user_id', $followingIds)
            //->orWhere('user_id', $authUserId) // Include media posted by the authenticated user
            ->orderBy('created_at', 'DESC');
        if($request->filter){
            $followingMediaQuery = Media::whereIn('user_id', $followingIds)
                ->where('description', 'LIKE', '%' . $request->filter . '%')->orderBy('created_at', 'DESC');
            $remainingMediaQuery = Media::whereNotIn('user_id', $followingIds)
                //->orWhere('user_id', $authUserId) // Include media posted by the authenticated user
                ->where('description', 'LIKE', '%' . $request->filter . '%')
                ->orderBy('created_at', 'DESC');
        }
        // Conditionally apply pagination
        if ($request->paginate == 1) {
            $followingMedia = $followingMediaQuery->paginate($request->per_page ?? 10); // You can change 10 to your desired pagination size
            $remainingMedia = $remainingMediaQuery->paginate($request->per_page ?? 10); // You can change 10 to your desired pagination size
        } else {
            $followingMedia = $followingMediaQuery->get();
            $remainingMedia = $remainingMediaQuery->get();
        }
        // Combine the two sets of media items
        $allMedia = $followingMedia->concat($remainingMedia);
        $paginationData = [];
        if ($request->paginate == 1) {
            $following = Media::whereIn('user_id', $followingIds)->get();
            $remaining = Media::whereNotIn('user_id', $followingIds)->get();
            $allMediaCount = $following->count() + $remaining->count();
            $perPage = $request->per_page ?? 10;
            $current_page = $request->page ?? 1;

            if ($perPage > 0) {
                $lastPage = ceil($allMediaCount / $perPage);
            } else {
                $lastPage = 1; // Set default last page to 1 if perPage is 0 or not set
            }

// Ensure the current page is within the valid range
            $current_page = max(1, min($current_page, $lastPage));
            $paginationData = [
                'count' => count($allMedia),
                'per_page' => $request->per_page ?? 10,
                'current_page' =>$current_page ?? 1,
                'last_page' => $lastPage
            ];
        }
        return ['data' => $allMedia, 'pagination' => $paginationData];
    }

    public function find($id)
    {
        return Media::findOrFail($id);
    }

    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {
            $media = new Media();
            $media->type = $data['type'];
            $media->user_id = $data['user_id'];
            if (isset($data['group_id'])) {
                $media->group_id = $data['group_id'];
            }
            if (isset($data['description'])) {
                $media->description = $data['description'];
            }
            $media->save();
            foreach ($data['file'] as $file){
                $name = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
                $file->move(base_path('/public/images/medias/'), $name); // your folder path
                $mediafile = new Mediafile();
                $mediafile->path = env('APP_URL') . '/images/medias/' . $name;
                $mediafile->media_id = $media->id;
                $mediafile->save();
            }

            return $media;
        });
    }

    public function update(Media $media, array $data)
    {
        return DB::transaction(function () use ($media, $data) {
            $media->file = $data['file'];
            $media->type = $data['type'];
            $media->user_id = $data['user_id'];
            if (isset($data['group_id'])) {
                $media->group_id = $data['group_id'];
            }
            // Handle file updating
            if ($data['file']) {
                $file = $data['file'];
                $name = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
                $file->move(base_path('/public/images/medias/'), $name); // your folder path
                $media->file = env('APP_URL') . '/images/medias/' . $name;
            }

            $media->save();

            return $media;
        });
    }

    public function addToFavorits(Media $media)
    {
        $user = Auth::user();
        $favorite = new Favorite();
        $favorite->user_id = $user->id;
        $favorite->media_id = $media->id;
        $favorite->save();
    }

    public function removeFavorits(Media $media)
    {
        $user = Auth::user();
        Favorite::where('user_id', $user->id)->where('media_id', $media->id)->delete();
    }

    public function myFavorits()
    {
        $user = Auth::user();
        $favorites = Favorite::where('user_id', $user->id)->pluck('media_id');
        $medias = Media::whereIn('id', $favorites)->orderBy('created_at', 'DESC')->get();
        return $medias;
    }

    public function addLike(Media $media)
    {
        $user = Auth::user();
        $like = new Like();
        $like->user_id = $user->id;
        $like->media_id = $media->id;
        $like->save();
    }

    public function removeLike(Media $media)
    {
        $user = Auth::user();
        Like::where('user_id', $user->id)->where('media_id', $media->id)->delete();
    }

    public function delete(Media $media)
    {
        return DB::transaction(function () use ($media) {
            // Delete associated file if it exists
            $mediafiles = Mediafile::where('media_id',$media->id)->get();
            foreach ($mediafiles as $file) {
                $filePath = $file->path;
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
                $mediafiles->delete();
            }

            $media->delete();
        });
    }
}
