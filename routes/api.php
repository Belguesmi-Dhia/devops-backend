<?php

use App\Http\Controllers\auth\AuthController;
use App\Http\Controllers\BackOffice\ChapterController;
use App\Http\Controllers\BackOffice\DiplomaController;
use App\Http\Controllers\BackOffice\FlashcardController;
use App\Http\Controllers\BackOffice\NewsController;
use App\Http\Controllers\BackOffice\QcmController;
use App\Http\Controllers\BackOffice\SheetController;
use App\Http\Controllers\BackOffice\SubjectController;
use App\Http\Controllers\BackOffice\UserController;
use App\Http\Controllers\FrontOffice\DiplomaController as FrontDiplomaController;
use App\Http\Controllers\FrontOffice\SubjectController as FrontSubjectController;
use App\Http\Controllers\FrontOffice\ChapterController as FrontChapterController;
use App\Http\Controllers\FrontOffice\QcmController as FrontQcmController;
use App\Http\Controllers\FrontOffice\FlashcardController as FrontFlashcardController;
use App\Http\Controllers\FrontOffice\SheetController as FrontSheetController;
use App\Http\Controllers\FrontOffice\NewsController as FrontNewsController;
use App\Http\Controllers\FrontOffice\AnnaleController as FrontAnnaleController;
use App\Http\Controllers\FrontOffice\OfficialDateController as FrontDateController;
use App\Http\Controllers\FrontOffice\PcgController as FrontPcgController;
use App\Http\Controllers\FrontOffice\RecurringThemeController as FrontRecurringThemeController;
use App\Http\Controllers\FrontOffice\ExamenController as FrontExamenController;
use App\Http\Controllers\FrontOffice\SubscriptionController as FrontSubscriptionController;
use App\Http\Controllers\FrontOffice\UserController as FrontUserController;
use App\Http\Controllers\StripeWebhookController ;
use App\Http\Controllers\StripeController;
use App\Http\Middleware\ApiRateLimitMiddleware;
use App\Http\Controllers\FrontOffice\GroupController as FrontGroupController;
use App\Http\Controllers\BackOffice\GroupController;
use App\Http\Controllers\CsvFileController;
use App\Http\Controllers\FrontOffice\MediaController as FrontMediaController;
use App\Http\Controllers\FrontOffice\CommentController as FrontCommentController;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/
\Illuminate\Support\Facades\Broadcast::routes();
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::group([
    'middleware' => 'api',
    'prefix' => 'auth'

], function ($router) {
    Route::post('code', [AuthController::class, 'verifyCode']);
    Route::post('login', [AuthController::class, 'login']);
    Route::post('social_login', [AuthController::class, 'signInWithSocial']);
    Route::post('register', [AuthController::class, 'register']);
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('refresh', [AuthController::class, 'refresh']);
    Route::post('me', [AuthController::class, 'me']);
    Route::post('forget', [AuthController::class, 'resetRequest']);
    Route::post('reset', [AuthController::class, 'resetPassword']);
    Route::get('verify/{id}/{verify_token}', [AuthController::class, 'verify']);

});
/*
* BACK OFFICE
*/
Route::group(['namespace' => 'BackOffice', 'prefix' => 'backoffice'], function ($router) {
    Route::group(['prefix' => 'users'], function ($router) {
        Route::post('/', [UserController::class, 'index']);
        Route::post('/save', [UserController::class, 'store']);
        Route::get('/show/{userId}', [UserController::class, 'show']);
        Route::post('/update/{userId}', [UserController::class, 'update']);
        Route::delete('/delete/{userId}', [UserController::class, 'destroy']);
        Route::post('/change_password/{userId}', [UserController::class, 'updatePW']);
        Route::post('/change_status/{userId}', [UserController::class, 'changeStatus']);
    });
    Route::group(['prefix' => 'qcm'], function ($router) {
        Route::post('/', [QcmController::class, 'index']);
        Route::post('/list', [QcmController::class, 'list']);
        Route::post('/save', [QcmController::class, 'store']);
        Route::get('/show/{id}', [QcmController::class, 'show']);
        Route::post('/update/{id}', [QcmController::class, 'update']);
        Route::post('/update/answer/{id}', [QcmController::class, 'updateQcmAnswer']);
        Route::post('/add/answer/', [QcmController::class, 'addQcmAnswer']);
        Route::delete('/delete/{id}', [QcmController::class, 'destroy']);
        Route::delete('/delete/answer/{id}', [QcmController::class, 'deleteQcmAnswer']);
    });
    Route::group(['prefix' => 'flashcard'], function ($router) {
        Route::post('/', [FlashcardController::class, 'index']);
        Route::post('/list', [FlashcardController::class, 'list']);
        Route::post('/save', [FlashcardController::class, 'store']);
        Route::get('/show/{id}', [FlashcardController::class, 'show']);
        Route::post('/update/{id}', [FlashcardController::class, 'update']);
        Route::delete('/delete/{id}', [FlashcardController::class, 'destroy']);
    });
    Route::group(['prefix' => 'news'], function ($router) {
        Route::post('/', [NewsController::class, 'index']);
        Route::post('/save', [NewsController::class, 'store']);
        Route::get('/show/{id}', [NewsController::class, 'show']);
        Route::post('/update/{id}', [NewsController::class, 'update']);
        Route::delete('/delete/{id}', [NewsController::class, 'destroy']);
    });
    Route::group(['prefix' => 'diplomas'], function ($router) {
        Route::post('/', [DiplomaController::class, 'index']);
    });
    Route::group(['prefix' => 'subjects'], function ($router) {
        Route::post('/', [SubjectController::class, 'index']);
    });
    Route::group(['prefix' => 'chapters'], function ($router) {
        Route::post('/', [ChapterController::class, 'index']);
    });
    Route::group(['prefix' => 'sheets'], function ($router) {
        Route::post('/', [SheetController::class, 'index']);
        Route::post('/save', [SheetController::class, 'store']);
        Route::get('/show/{id}', [SheetController::class, 'show']);
        Route::post('/update/{id}', [SheetController::class, 'update']);
        Route::delete('/delete/{id}', [SheetController::class, 'destroy']);
        Route::post('/price/save', [SheetController::class, 'createPrices']);
        Route::post('/price/update/{id}', [SheetController::class, 'updatePrices']);
        Route::delete('/price/delete/{id}', [SheetController::class, 'deletePrices']);
    });
    Route::group(['prefix' =>'groups'],function ($router) {
        Route::post('/', [GroupController::class, 'index']);
        Route::post('/save', [GroupController::class, 'store']);
        Route::get('/{group}', [GroupController::class, 'show']);
        Route::post('/{group}/update', [GroupController::class, 'update']);
        Route::post('/{group}/join/status', [GroupController::class, 'updateUserStatus']);
        Route::delete('/{group}', [GroupController::class, 'destroy']);
        Route::post('/{group}/members/add', [GroupController::class, 'addMember']);
        Route::delete('/{group}/members/delete', [GroupController::class, 'deleteMember']);
        Route::post('/{group}/members/', [GroupController::class, 'members']);
        Route::post('/{group}/members/list', [GroupController::class, 'membersNotInGroup']);
    });

    });
/*
* FRONT OFFICE
*/
Route::group(['namespace' => 'FrontOffice', 'prefix' => 'frontoffice'], function ($router) {
    Route::group(['prefix' => 'diplomas'], function ($router) {
        Route::post('/', [FrontDiplomaController::class, 'index']);
    });
    Route::group(['prefix' => 'subjects'], function ($router) {
        Route::post('/', [FrontSubjectController::class, 'index']);
    });
    Route::group(['prefix' => 'chapters'], function ($router) {
        Route::post('/', [FrontChapterController::class, 'index']);
    });
    Route::group(['prefix' => 'qcms'], function ($router) {
        Route::post('/', [FrontQcmController::class, 'index']);
        Route::get('/{id}', [FrontQcmController::class, 'show']);
        Route::post('/list', [FrontQcmController::class, 'list']);
        Route::post('/user/list', [FrontQcmController::class, 'listUserAnswers']);
        Route::post('/answer', [FrontQcmController::class, 'createUserAnswer']);
        Route::post('/user/death', [FrontQcmController::class, 'listUserAnswersQcmDeath']);
        Route::post('/user/hazard', [FrontQcmController::class, 'listUserAnswersQcmHazard'])->middleware(ApiRateLimitMiddleware::class); // Apply the rate limiting middleware
    });
    Route::group(['prefix' => 'flashcards'], function ($router) {
        Route::post('/', [FrontFlashcardController::class, 'index']);
        Route::get('/{id}', [FrontFlashcardController::class, 'show']);
        Route::post('/list', [FrontFlashcardController::class, 'list']);
        Route::post('/answer', [FrontFlashcardController::class, 'createUserAnswer']);
        Route::post('/answer/update', [FrontFlashcardController::class, 'updateUserAnswer']);
        Route::post('/user/list', [FrontFlashcardController::class, 'listUserAnswers']);

    });
    Route::group(['prefix' => 'sheets'], function ($router) {
        Route::post('/', [FrontSheetController::class, 'index']);
        Route::get('/{id}', [FrontSheetController::class, 'show']);
        Route::post('/buy', [FrontSheetController::class, 'buySheet']);
        Route::post('/user', [FrontSheetController::class, 'getAllUserSheet']);
    });
    Route::group(['prefix' => 'news'], function ($router) {
        Route::post('/', [FrontNewsController::class, 'index']);
        Route::get('/{id}', [FrontNewsController::class, 'show']);
    });
    Route::group(['prefix' => 'annales'], function ($router) {
        Route::get('/', [FrontAnnaleController::class, 'index']);
    });
    Route::group(['prefix' => 'official_date'], function ($router) {
        Route::get('/', [FrontDateController::class, 'index']);
    });
    Route::group(['prefix' => 'pgc'], function ($router) {
        Route::get('/', [FrontPcgController::class, 'index']);
    });
    Route::group(['prefix' => 'recurring_theme'], function ($router) {
        Route::get('/', [FrontRecurringThemeController::class, 'index']);
    });
    Route::group(['prefix' => 'examens'], function ($router) {
        Route::post('/save', [FrontExamenController::class, 'create']);
        Route::post('/answer', [FrontExamenController::class, 'createReponse']);
        Route::post('/add/answer', [FrontExamenController::class, 'createExamenReponses']);
        Route::post('/get', [FrontExamenController::class, 'listReponses']);
        Route::get('/{id}', [FrontExamenController::class, 'get']);
    });
    Route::group(['prefix' => 'subscriptions'], function ($router) {
        Route::post('/save', [FrontSubscriptionController::class, 'create']);
        Route::get('/is_subscribed ', [FrontSubscriptionController::class, 'is_subscribed']);
    });

    Route::group(['prefix' => 'users'], function ($router) {
        Route::post('/update/{userId}', [FrontUserController::class, 'update']);
        Route::get('/stats', [FrontUserController::class, 'userStat']);
    });
    Route::post('/stripe/webhook', [StripeWebhookController::class,'handleWebhook']);

    Route::group(['prefix' =>'groups'],function ($router) {
        Route::post('/', [FrontGroupController::class, 'index']);
        Route::post('/list', [FrontGroupController::class, 'userGroups']);
        Route::post('/save', [FrontGroupController::class, 'store']);
        Route::get('/{group}', [FrontGroupController::class, 'show']);
        Route::get('/{group}/user_group', [FrontGroupController::class, 'userGroup']);
        Route::post('/{group}/update', [FrontGroupController::class, 'update']);
        Route::post('/{group}/join', [FrontGroupController::class, 'userJoin']);
        Route::post('/{group}/leave', [FrontGroupController::class, 'userLeave']);
        Route::post('/{group}/join/status', [FrontGroupController::class, 'updateUserStatus']);
        Route::delete('/{group}', [FrontGroupController::class, 'destroy']);
        Route::post('/messages/save', [FrontGroupController::class, 'createMessage']);
        Route::post('/messages/{group}/is_mute', [FrontGroupController::class, 'mute']);
        Route::delete('messages/{message}/delete', [FrontGroupController::class, 'deleteMessage']);

    });
    Route::group(['prefix' =>'medias'],function ($router) {
        Route::post('/', [FrontMediaController::class, 'index']);
        Route::post('/list', [FrontMediaController::class, 'getMediaListForAuthUser']);
        Route::post('/save', [FrontMediaController::class, 'store']);
        Route::get('/{media}', [FrontMediaController::class, 'show']);
        Route::post('/{media}/update', [FrontMediaController::class, 'update']);
        Route::post('/{media}/favorite', [FrontMediaController::class, 'addFavorite']);
        Route::post('/{media}/favorite/remove', [FrontMediaController::class, 'removeFavorite']);
        Route::get('/favorite/list', [FrontMediaController::class, 'myFavorite']);
        Route::post('/{media}/like', [FrontMediaController::class, 'addLike']);
        Route::post('/{media}/like/remove', [FrontMediaController::class, 'removeLike']);
        Route::post('/comments/', [FrontCommentController::class, 'index']);
        Route::post('/comments/{comment}/like', [FrontCommentController::class, 'likeComment']);
        Route::post('/comments/{comment}/like/remove', [FrontCommentController::class, 'removeLikeComment']);
        Route::post('/comments/save', [FrontCommentController::class, 'store']);
        Route::post('/comments/{comment}/update', [FrontCommentController::class, 'update']);
        Route::delete('/comments/{comment}/', [FrontCommentController::class, 'destroy']);
        Route::delete('/{media}', [FrontMediaController::class, 'destroy']);
    });
    Route::group(['prefix' => 'followers'], function ($router) {
        Route::post('/save', [FrontUserController::class, 'follower']);
        Route::delete('/remove ', [FrontUserController::class, 'removeFollower']);
        Route::get('/list ', [FrontUserController::class, 'getFollowersForUser']);
    });
});

Route::get('/stripe/find-or-create-customer', [StripeController::class, 'findOrCreateCustomer']);
Route::get('/stripe/', [StripeController::class, 'getSubscriptionStripe']);
Route::get('/stripe/{id}', [StripeController::class, 'getSubscriptionStripeById']);

Route::post('/csv/qcm', [CsvFileController::class, 'importDataFromCSV']);
Route::post('/csv/flash_card', [CsvFileController::class, 'importFlashCardsFromCSV']);

