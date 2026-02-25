<?php

namespace App\Http\Controllers\User;

use App\Exceptions\BadRequestException;
use App\Exceptions\NotFoundException;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\UserAddCreatorRequest;
use App\Http\Resources\User\UserGetContentResource;
use App\Http\Resources\User\UserGetCreatorResource;
use App\Http\Resources\User\UserListContentResource;
use App\Http\Resources\User\UserListCreatorResource;
use App\Models\Content;
use App\Models\Creator;
use Illuminate\Support\Facades\Auth;

class UserCreatorController extends Controller
{
    public function index()
    {
        $allCreators = Auth::user()->creators->all();
        return UserListCreatorResource::collection($allCreators);
    }

    public function show(string $creatorGuid)
    {
        $creator = Creator::whereGuid($creatorGuid)->first();
        if ($creator) {
            return new UserGetCreatorResource($creator)->jsonSerialize();
        }
        throw new NotFoundException(__('messages.user-not-found'));
    }

    public function showContentList(string $creatorGuid)
    {
        $creator = Creator::whereGuid($creatorGuid)->first();
        if ($creator) {
            $paginated = $creator->contents()->paginate(10);
            $contents = UserListContentResource::collection($paginated->items())->jsonSerialize();
            return [
                'data' => $contents,
                'count' => $paginated->count(),
                'current_page' => $paginated->currentPage(),
                'page_count' => $paginated->lastPage()
            ];
        }
        throw new NotFoundException(__('messages.user-not-found'));
    }

    public function showContent(string $contentGuid)
    {
        $content = Content::whereGuid($contentGuid)->first();
        if ($content) {
            return new UserGetContentResource($content);
        }
        throw new NotFoundException(__('messages.content-not-found'));
    }

    public function store(UserAddCreatorRequest $request)
    {
        $user = Auth::user();
        $creatorsCount = $user->creators_count;
        if ($creatorsCount >= 5) {
            throw new BadRequestException(__('messages.followings-count-exceeded'));
        }
        $creator = Creator::whereGuid($request->creator_id)->first();
        if ($creator) {

            if (!$user->creators()->where('creators.id', $creator->id)->exists()) {
                $user->creators()->attach($creator->id);
                return response()->noContent();
            }
            throw new BadRequestException(__('messages.already-followed'));
        }
        throw new NotFoundException(__('messages.user-not-found'));
    }

    public function delete(string $creatorId)
    {
        $user = Auth::user();

        $creator = $user->creators()->where('creators.guid', $creatorId)->first();

        if (!is_null($creator)) {
            $user->creators()->detach($creator->id);
            return response()->noContent();
        }
        throw new BadRequestException(__('messages.user-not-found'));
    }
}
