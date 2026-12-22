<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Concert as ConcertModel;
use App\Models\Order as OrderModel;
use App\Models\User as UserModel;

class UserController extends Controller
{
    public function index(){
        $users = UserModel::all();

        return view('admin.users.index', compact('users'));
    }

    public function create(){
        return view('admin.users.create');
    }

    public function process(Request $request){
        $request->validate([
            'user_name' => 'required|max:255',
            'user_email' => 'required|email|max:255|unique:users,email',
            'user_password' => 'required|min:8',
            'user_role' => 'required|in:admin,organizer,customer'
        ]);

        UserModel::create([
            'name' => $request->user_name,
            'email' => $request->user_email,
            'password' => $request->user_password,
            'role' => $request->user_role
        ]);

        return redirect('/admin/user')->with('success', __('messages.data_created'));
    }

    public function edit($id){
        $user = UserModel::findOrFail($id);

        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request){
        $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'user_name' => 'required|max:255',
            'user_email' => 'required|email|max:255|unique:users,email,'.$request->user_id,
            'user_password' => 'nullable|min:8',
            'user_role' => 'required|in:admin,organizer,customer'
        ]);

        $user = UserModel::findOrFail($request->user_id);

        $user->update([
            'name' => $request->user_name,
            'email' => $request->user_email,
            'role' => $request->user_role
        ]);

        // password kosong berarti ga diganti
        if($request->user_password){
            $user->update(['password' => $request->user_password]);
        }

        return redirect('/admin/user')->with('success', __('messages.data_updated'));
    }

    public function delete(Request $request, $id){
        if($id == $request->user()->id
            || ConcertModel::where('user_id',$id)->exists()
            || OrderModel::where('user_id',$id)->exists()){
            return redirect('/admin/user')->with('error', __('messages.data_in_use'));
        }

        UserModel::where('id',$id)->delete();

        return redirect('/admin/user')->with('success', __('messages.data_deleted'));
    }
}