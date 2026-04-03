<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterUserRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;


class RegisterController extends BaseController
{
    public function store(RegisterUserRequest $request) {
        try {
            $user = new User();
            $user->name = $request->name;
            $user->lastname=$request->lastname;
            $user->address=$request->address;
            $user->phone = $request->phone;
            $user->email = $request->email;
            $user->password = Hash::make($request->password);
            $user->save();

            return redirect()->route("loginPage")->with('success', 'Uspešna registracija!');
        }catch (\Exception $e) {
            return back()
                ->withInput()
                ->withErrors(['error' => 'Došlo je do greške pri upisu u bazu'.$e->getMessage()]);
        }
    }
}
