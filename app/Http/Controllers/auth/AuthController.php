<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use App\Http\Resources\FrontOffice\UserResource;
use App\Models\Reset;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\BaseModel\Result;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    /**
     * Create a new AuthController instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth:api', ['except' => ['login', 'register','signInWithSocial', 'resetRequest', 'resetPassword'
            ,'verifyCode']]);
    }

    /**
     * Get a JWT via given credentials.
     *
     * @return string
     */
    public function login(Request $request)
    {
        //validate incoming request
        $this->validate($request, [
            'email' => 'required|string',
            'password' => 'required|string',
        ]);

        $credentials = $request->only(['email', 'password']);

        $fieldType = filter_var($request->email, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $user = User::where($fieldType, $request->email)->first();

        if (!$token = Auth::attempt([
            $fieldType => $credentials['email'],
            'password' => $credentials['password']
        ])) {
            if (!$user) {
                return response()->json(['error' => 'user not found'], 401);

            } else {
                return response()->json(['error' => 'wrong password'], 401);

            }
        }
        if ($user->status == 'ACTIVE') {
            return $this->respondWithToken($token, $user);
        } else {
            return response()->json(['error' => 'user not active'], 401);
        }
    }


    public function signInWithSocial(Request $request)
    {
        $this->validate($request, [
            'credential' => 'required'
        ]);
        $res = new Result();
        $user = false;
        $payload = false;
        $uid = false;
        $verifiedIdToken = false;
        $email = false;
        try {

            switch ($request->credential['providerId']) {
                case 'google.com':
                    //    dd($request->credential['providerId']);
                    /**********************************************/
                    $auth = app('firebase.auth');
                    // Retrieve the Firebase credential's token
                    $idTokenString = $request->credential['idToken'];
                    try { // Try to verify the Firebase credential token with Google

                        $verifiedIdToken = $auth->verifyIdToken($idTokenString);

                    } catch (\InvalidArgumentException $e) { // If the token has the wrong format

                        return response()->json([
                            'message' => 'Unauthorized - Can\'t parse the token: ' . $e->getMessage()
                        ], 401);

                    } catch (InvalidToken $e) { // If the token is invalid (expired ...)

                        return response()->json([
                            'message' => 'Unauthorized - Token is invalide: ' . $e->getMessage()
                        ], 401);

                    }

                    // Retrieve the UID (User ID) from the verified Firebase credential's token
                    $uid = $verifiedIdToken->claims()->get('sub');
                    $email = $verifiedIdToken->claims()->get('email');
                    $user = User::where('social', 'like', '%' . $uid . '%')->first();
                    if (!$user) {
                        $user = User::where('email', $email)->first();
                    }
                    /**********************************************/
                    break;
                default:
                    $fb = new Facebook\Facebook([
                        'app_id' => '615083823624561',
                        'app_secret' => 'f556cf9c889d554a22c8a41f05eb3270',
                        'default_graph_version' => 'v2.10',
                    ]);
                    $payload = $fb->get('/me?fields=id,name,email', $request->token)->getDecodedBody();
                    $verifiedIdToken = $payload;
                    if ($payload) {
                        $userid = $payload['id'];
                        if (isset($payload['email'])) {
                            $email = $payload['email'];
                            $user = User::where('email', $payload['email'])->first();
                        } else {
                            $user = User::where('social', 'like', '%' . $request->token . '%')->orWhere('social', 'like', '%' . ($payload['id'] ?? $userid) . '%')->first();
                        }
                    } else {
                        $res->fail('google token invalid');
                        return new JsonResponse($res, $res->code);
                    }
            }

            $new_user = new User();
            if ($user) {
                if($request->has('fcm')) {
                    $user->fcm = $request->fcm;
                }
                $token = JWTAuth::fromUser($user);
                $user->remember_token = $token;
                $user->save();
                if ($user->status == 'ACTIVE') {
                    return $this->respondWithToken($token, $user);
                } else {
                    return response()->json(['error' => 'user not active'], 401);
                }
            } else {
                // create a new user
                if($request->provider == 'facebook'){
                    $new_user->email = isset($payload['email']) ? $payload['email'] : ($payload['id'] ? $payload['id'] : 'inconnu');
                }else{
                    $new_user->email = $email ? $email : 'inconnu';
                }
                $new_user->social = json_encode([
                    $request->credential['providerId'] => [
                        'id' => $uid ?? null,
                        'token' => $verifiedIdToken
                    ]
                ]);
                if($request->has('fcm')) {
                    $new_user->fcm =  $request->fcm;
                }
                if($request->provider != 'facebook') {
                    $tmpName = explode(' ', $verifiedIdToken->claims()->get('name'));
                    $new_user->firstname = $verifiedIdToken->claims()->get('name') ? $tmpName[0] :  'inconnu';
                    $new_user->lastname = $verifiedIdToken->claims()->get('name') ? (count($tmpName) > 1 ? $tmpName[1] : $tmpName[0]) : 'inconnu';
                }else{
                    $tmpName = explode(' ', $verifiedIdToken['name']);
                    $new_user->firstname = $verifiedIdToken['name'] ? $tmpName[0] :  'inconnu';
                    $new_user->lastname =  $verifiedIdToken['name'] ? (count($tmpName) > 1 ? $tmpName[1] : $tmpName[0]) : 'inconnu';
                }

                $new_user->status = 'ACTIVE';
                $new_user->diploma_id = $request->diploma_id;
                $new_user->save();
                $token = JWTAuth::fromUser($new_user);
                $new_user->remember_token = $token;
                $new_user->assignRole('student');
                $new_user->update();

                return $this->respondWithToken($token, $new_user);

            }

            $res->fail(json_encode($payload));
            return new JsonResponse($res, $res->code);
        } catch (\Exception $exception) {
            $res->fail($exception);
            return new JsonResponse($res, $res->code);
        }
    }

    /**
     * Get the authenticated User.
     *
     * @return string
     */
    public function register(Request $request)
    {
        $this->validate($request, [
            'firstname' => 'required',
            'lastname' => 'required',
            'email' => 'required|string|unique:users',
            'password' => 'required',
            'role' => 'required',
            'username' => 'required|string|unique:users',
            'diploma_id' => 'required|exists:diplomas,id',
        ]);
        try {
            DB::transaction(function () use ($request) {
                // Your database operations here
                $user = new User();
                $user->firstname = $request->firstname;
                $user->lastname = $request->lastname;
                $user->username = $request->username;
                $user->email = $request->email;
                $user->status = "ACTIVE";
                $user->password = Hash::make($request->password);
                if ($request->diploma_id) {
                    $user->diploma_id = $request->diploma_id;
                }
                if ($request->has('image')) {
                    $image = $request->image;
                    $name = Str::uuid()->toString() . '.' . $image->getClientOriginalExtension();
                    $image->move(base_path('/public/images/users/'), $name); // your folder path
                    $user->image = env('APP_URL') . '/images/users/' . $name;
                }
                $user->save();
                $user->assignRole($request->role);
                $user->verify_token = random_int(100000, 999999);
                Mail::send("verify", ['verify_token' => $user->verify_token, 'id' => $user->id], function ($message) use ($user) {
                    $message->to($user->email)->subject("verify account");
                });
                $user->save();
            });
            // Transaction was successful
            $message = "register completed successfully!";
        } catch (QueryException $e) {
            // Exception thrown due to a database error
            $message = "Database error occurred: " . $e->getMessage();
        } catch (\Exception $e) {
            // Other exceptions thrown within the transaction
            $message = $e->getMessage();
        }

// Return the message
        return response()->json([
            'entity' => 'user',
            'action' => 'register',
            'result' => $message
        ], 201);
    }

    public function verify($id, $verify_token)
    {
        $user = User::find($id);
        if ($user->verify_token == $verify_token) {
            $user->status = "ACTIVE";
            $user->save();
        } else {
            return response()->json([
                'entity' => 'User',
                'action' => 'all',
                'result' => 'failed',
                'data' => "wrong token"
            ], 401);
        }
        return response()->json([
            'entity' => 'User',
            'action' => 'all',
            'result' => 'success',
            'data' => new UserResource($user)
        ], 200);
    }

    /**
     * Get the authenticated User.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function me()
    {
        return response()->json(auth()->user());
    }

    /**
     * Log the user out (Invalidate the token).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout()
    {
        auth()->logout();

        return response()->json(['message' => 'Successfully logged out']);
    }

    /**
     * Refresh a token.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function refresh()
    {
        return $this->respondWithToken(auth()->refresh());
    }

    /**
     * Forget Password.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function resetRequest(Request $request)
    {
        $this->validate($request, [
            'email' => 'required|exists:users',
        ]);

        $user = User::whereEmail($request->post('email'))->first();

        $reset = new Reset();
        $reset->user_id = $user->id;
        $reset->code = random_int(100000, 999999);
        $reset->save();
        Mail::send("mail", ['code' => $reset->code], function ($message) use ($user) {
            $message->to($user->email)->subject("Reset password");
        });
        return response()->json([
            'entity' => 'reset',
            'action' => 'reset password request',
            'result' => 'reset password code has been generated'
        ], 201);
    }

    public function verifyCode(Request $request)
    {
        $this->validate($request, [
            'code' => 'required|exists:resets',
            'email' => 'required|exists:users',
        ]);

        $reset = Reset::where('code', $request->post('code'))->first();
        $user = User::whereEmail($request->post('email'))->first();

        if ($reset->user_id == $user->id) {
            if ($reset->status && !($reset->created_at < Carbon::parse('-3 hours'))) {
                return response()->json([
                    'entity' => 'users',
                    'action' => 'verify code',
                    'result' => 'success'
                ], 200);
            } else {
                return response()->json([
                    "error" => [
                        "code" => 422,
                        "message" => "code has been expired "
                    ]
                ], 422);
            }
        } else {
            return response()->json([
                "error" => [
                    "code" => 422,
                    "message" => "code or email doesnt match"
                ]
            ], 422);
        }
    }

    public function resetPassword(Request $request)
    {
        $this->validate($request, [
            'email' => 'required|exists:users',
            'password' => 'required|confirmed',
        ]);

        $user = User::whereEmail($request->post('email'))->first();
        $user->password = Hash::make($request->post('password'));
        $user->save();
        $olders = Reset::where('user_id', $user->id)->get();
        foreach ($olders as $older) {
            $older->status = false;
            $older->save();
        }
        return response()->json([
            'entity' => 'users',
            'action' => 'reset password',
            'result' => 'success'
        ], 200);
    }
}
