<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit()
    {
        $profile = auth()->user()->merchantProfile;
        return view('merchant.profile', compact('profile'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string'],
            'contact' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
        ]);

        auth()->user()->merchantProfile()->updateOrCreate(
            ['user_id' => auth()->id()],
            $validated
        );

        return redirect()->route('merchant.profile.edit')
            ->with('success', 'Profil katering berhasil disimpan.');
    }
}