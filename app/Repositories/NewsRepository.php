<?php

namespace App\Repositories;


use App\Models\News;

use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;


class NewsRepository
{
    public function getAllNews($request)
    {
        $pg = false;
        $orderBy = 'created_at';
        $orderByType = "DESC";
        if ($request->has('paginate')) {
            $pg = $request->get('paginate') == 1 ? true : false;
        }
        $per_page = $request->has('per_page') ? $request->per_page : 10;
        $filter = $request->has('filter') ? $request->filter : "";
        if ($request->has('orderBy') && $request->orderBy != null) {
            $orderBy = $request->orderBy;
        }
        if ($request->has('orderByType') && $request->orderByType != null) {
            $orderByType = $request->orderByType;
        }
        $news = new Collection();
        $news = News::where(function ($q) use ($filter,$request) {
                $q->where('name', 'LIKE', '%' . $filter . '%');
                if($request->status){
                    $q->where('status',$request->status );
                }
                 if($request->type_media){
                     $q->where('type_media',$request->type_media );
                 }
            })->where('status', 'ACTIVE')
            ->orderBy($orderBy, $orderByType);
        if ($pg) {
            $news = $news->paginate($per_page);
        } else {
            $news = $news->get();
        }
        return $news;

    }

    public function getNewsById($NewsId)
    {
        return News::findOrFail($NewsId);
    }

    public function deleteNews($NewsId)
    {
        DB::transaction(function () use ($NewsId) {
            News::destroy($NewsId);
        });
    }

    public function createNews($request)
    {
        try {
            $positionExist = News::where('position', $request->position)->first();
            DB::transaction(function () use ($request,$positionExist) {
                if ($positionExist) {
                    $listExist = News::all();
                    $positionExist->position = count($listExist) + 1;
                    $positionExist->save();
                }
                $news = new News();
                $news->name = $request->name;
                $news->description = $request->description;
                if ($request->has('instagram')) {
                    $news->instagram = $request->instagram;
                }
                if ($request->has('facebook')) {
                    $news->facebook = $request->facebook;
                }
                if ($request->has('twitter')) {
                    $news->twitter = $request->twitter;
                }
                if ($request->has('tiktok')) {
                    $news->tiktok = $request->tiktok;
                }
                if ($request->has('image')) {
                    $image = $request->image;
                    $name = Str::uuid()->toString() . '.' . $image->getClientOriginalExtension();
                    $image->move(base_path('/public/images/news/'), $name); // your folder path
                    $news->image = env('APP_URL') . '/images/news/' . $name;
                    /*if ($request->input('type_media') === 'VIDEO') {
                        $nameTh = Str::uuid()->toString() . '.' . 'jpeg';
                        // Assuming $videoPath is the path to your video file
                        $videoPath = public_path('images/news/' . $name);
                        $thumbnailPath = public_path('images/news/' . $nameTh);

                        $ffmpegPath = env('FFMPEG_URL');

                        $ffprobePath = env('FFPROBE_URL');

                        $ffmpeg = FFMpeg::create([
                            'ffmpeg.binaries' => $ffmpegPath,
                            'ffprobe.binaries' => $ffprobePath,
                        ]);

                        $video = $ffmpeg->open($videoPath);

                        $frame = $video->frame(TimeCode::fromSeconds(5));

                        $frame->save($thumbnailPath);
                    }*/
                }
            if ($request->has('thumbnail')) {
                $image = $request->thumbnail;
                $name = Str::uuid()->toString() . '.' . $image->getClientOriginalExtension();
                $image->move(base_path('/public/images/news/'), $name); // your folder path
                $news->thumbnail = env('APP_URL') . '/images/news/' . $name;

            }

                if ($request->has('type_media')) {
                    $news->type_media = $request->type_media;
                }
                if ($request->has('video_url')) {
                    $news->video_url = $request->video_url;
                }
                if ($request->has('status')) {
                    $news->status = $request->status;
                }
                if ($request->has('position')) {
                    $news->position = $request->position;
                }
                $news->save();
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

    public function updateNews($NewsId, $request)
    {
        $news = News::find($NewsId);
        $positionExist = News::where('position', $request->position)->first();
        DB::transaction(function () use ($news, $request,$positionExist) {
            if ($positionExist) {
                $positionExist->position = $news->position;
                $positionExist->save();
            }
            $news->name = $request->name;
            $news->description = $request->description;
            if ($request->has('instagram')) {
                $news->instagram = $request->instagram;
            }
            if ($request->has('facebook')) {
                $news->facebook = $request->facebook;
            }
            if ($request->has('twitter')) {
                $news->twitter = $request->twitter;
            }
            if ($request->has('tiktok')) {
                $news->tiktok = $request->tiktok;
            }
            if ($request->has('image')) {
                $image = $request->image;
                $name = Str::uuid()->toString() . '.' . $image->getClientOriginalExtension();
                $image->move(base_path('/public/images/news/'), $name); // your folder path
                $news->image = env('APP_URL') . '/images/news/' . $name;
            }
            if ($request->has('thumbnail')) {
                $image = $request->thumbnail;
                $name = Str::uuid()->toString() . '.' . $image->getClientOriginalExtension();
                $image->move(base_path('/public/images/news/'), $name); // your folder path
                $news->thumbnail = env('APP_URL') . '/images/news/' . $name;
            }
            if ($request->has('type_media')) {
                $news->type_media = $request->type_media;
            }
            if ($request->has('video_url')) {
                $news->video_url = $request->video_url;
            }
            if ($request->has('status')) {
                $news->status = $request->status;
            }
            if ($request->has('position')) {
                $news->position = $request->position;
            }
            $news->save();
        });
        return $news;

    }
}
