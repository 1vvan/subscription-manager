<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateSettingsRequest;
use App\Http\Resources\UserResource;

class SettingsController extends Controller
{
    public function update(UpdateSettingsRequest $request): UserResource
    {
        $data = $request->validated();
        if (isset($data['currency'])) {
            $data['currency'] = strtoupper($data['currency']);
        }
        $request->user()->update($data);
        return new UserResource($request->user()->fresh());
    }
}
