<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit(Request $request){
        $user = $request->user();

        return view('profile.edit', compact('user'));
    }

    public function update(Request $request){
        $request->validate([
            'profile_name' => 'required|max:255',
            'profile_email' => 'required|email|max:255|unique:users,email,'.$request->user()->id,

            'current_password' => 'nullable|required_with:profile_password|current_password',
            'profile_password' => 'nullable|min:8|confirmed'
        ]);

        $user = $request->user();

        $user->update([
            'name' => $request->profile_name,
            'email' => $request->profile_email
        ]);

        if($request->profile_password){
            $user->update(['password' => $request->profile_password]);
        }

        return redirect('/profile')->with('success', __('messages.profile_updated'));
    }
}