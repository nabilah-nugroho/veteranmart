<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use App\Http\Resources\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountController extends Controller
{
    /**
     * API: GET /api/me
     */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user();

        if (! $user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        return response()->json([
            'data' => new UserResource($user),
        ]);
    }

    /**
     * API: PATCH /api/me
     */
    public function updateMe(UpdateProfileRequest $request): JsonResponse
    {
        $user = $request->user();

        if (! $user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $validated = $request->safe()->only([
            'name',
            'phone',
            'faculty',
            'study_program',
        ]);

        $user->fill($validated);
        $user->save();

        return response()->json([
            'message' => 'Perubahan berhasil disimpan.',
            'data' => new UserResource($user->fresh()),
        ]);
    }

    /**
     * Web View: Halaman Profil Saya (/profile)
     */
    public function show(Request $request): View
    {
        return view('profile.show', [
            'title' => 'Profil Saya · VeteranMart',
            'user' => $request->user(),
        ]);
    }

    /**
     * Web View: Halaman Edit Profil (/profile/edit)
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'title' => 'Edit Profil · VeteranMart',
            'user' => $request->user(),
        ]);
    }

    /**
     * Web Fallback Submit: PATCH /profile
     */
    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $user = $request->user();

        $user->fill($request->safe()->only([
            'name',
            'phone',
            'faculty',
            'study_program',
        ]));
        $user->save();

        return redirect()
            ->route('profile.show')
            ->with('success', 'Perubahan berhasil disimpan.');
    }
}