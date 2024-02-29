<?php

namespace App\Http\Controllers;

use App\Http\Resources\PermissionResource;
use App\Http\Resources\RoleResource;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
    public function respondWithToken($token, $user): \Illuminate\Http\JsonResponse
    {
        return response()->json([
            'id' => $user->id ?? "",
            'email' => $user->email ?? "",
            'firstname' => $user->firstname ?? "",
            'lastname' => $user->lastname ?? "",
            'diploma_id' => $user->diploma_id ?? "",
            'image' => $user->image ?? "",
            'roles' => RoleResource::collection($user->roles) ?? "",
            'permissions' => PermissionResource::collection($user->getAllPermissions()) ?? "",
            'token' => $token ?? "",
            'token_type' => 'bearer',
            'expires_in' => null
        ], 200);
    }

    public function getPagination($obj)
    {
        return [
            'count' => $obj->count(),
            'total' => $obj->total(),
            'per_page' => $obj->perPage(),
            'current_page' => $obj->currentPage(),
            'last_page' => $obj->lastPage(),
        ];
    }
}
