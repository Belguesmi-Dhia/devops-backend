<?php

namespace App\Http\Controllers\FrontOffice;

use App\Http\Controllers\Controller;
use App\Repositories\MediaRepository;
use App\Http\Resources\FrontOffice\Media\MediaResource;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    protected $mediaRepository;

    public function __construct(MediaRepository $mediaRepository)
    {
        $this->mediaRepository = $mediaRepository;
        $this->middleware('role:student');

    }

    public function index()
    {
        $medias = $this->mediaRepository->all();

        return response()->json(['data' => MediaResource::collection($medias)],200);

    }
    public function getMediaListForAuthUser(Request $request)
    {
        $medias = $this->mediaRepository->getMediaListForAuthUser($request);


        return response()->json([
            'entity' => 'Media',
            'action' => 'all',
            'result' => 'success',
            'data' => MediaResource::collection($medias['data']),
            'paginator' => $medias['pagination'],
        ], 200);
    }
    public function store(Request $request)
    {

        $request->validate([
            'file' => 'required',
            'type' => 'required|in:IMAGE,VIDEO,PDF',
            'user_id' => 'required|exists:users,id',
        ]);


            $media = $this->mediaRepository->create($request->all());

            return response()->json(['message' => 'Media created successfully', 'data' => new MediaResource($media)],200);

    }

    public function show($id)
    {
        $media = $this->mediaRepository->find($id);

        return response()->json(['data' => new MediaResource($media)],200);

    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'type' => 'in:IMAGE,VIDEO,PDF',
            'user_id' => 'exists:users,id',

        ]);
        try {

            $media = $this->mediaRepository->find($id);
            $media = $this->mediaRepository->update($media, $request->all());

            return response()->json(['message' => 'Media updated successfully', 'data' => new MediaResource($media)],200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error updating Media'], 500);
        }
    }
    public function addFavorite($id)
    {
        $media = $this->mediaRepository->find($id);
        $this->mediaRepository->addToFavorits($media);

        return response()->json(['message' => 'Media added to favorites successfully'],200);
    }
    public function removeFavorite($id)
    {
        $media = $this->mediaRepository->find($id);
        $this->mediaRepository->removeFavorits($media);

        return response()->json(['message' => 'Media removed favorites successfully'],200);
    }
    public function myFavorite()
    {
        $medias = $this->mediaRepository->myFavorits();

        return response()->json(['data' => MediaResource::collection($medias)],200);
    }
    public function addLike($id)
    {
        $like = $this->mediaRepository->find($id);
        $this->mediaRepository->addLike($like);

        return response()->json(['message' => 'Media added to favorites successfully'],200);
    }
    public function removeLike($id)
    {
        $like = $this->mediaRepository->find($id);
        $this->mediaRepository->removeLike($like);

        return response()->json(['message' => 'Media removed favorites successfully'],200);
    }
    public function destroy($id)
    {
        $media = $this->mediaRepository->find($id);
        $this->mediaRepository->delete($media);

        return response()->json(['message' => 'Media deleted successfully'],200);
    }
}
