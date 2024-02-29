<?php

namespace App\Repositories;


use App\Models\Diploma;
use App\Models\News;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;


class DiplomaRepository
{
    public function getAlldiploma($request)
    {
        $pg = false;
        if ($request->has('paginate')) {
            $pg = $request->get('paginate') == 1 ? true : false;
        }
        $per_page = $request->has('per_page') ? $request->per_page : 10;
        $filter = $request->has('filter') ? $request->filter : "";
        $diplomas = new Collection();
        $diplomas = Diploma::where(function ($q) use ($filter) {
                $q->where('name', 'LIKE', '%' . $filter . '%');
            });
        if ($pg) {
            $diplomas = $diplomas->paginate($per_page);
        } else {
            $diplomas = $diplomas->get();
        }
        return $diplomas;

    }

}
