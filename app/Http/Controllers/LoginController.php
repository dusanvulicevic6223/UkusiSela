<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Models\Cart;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class LoginController extends BaseController
{
    function login(LoginRequest $request){
        try {
            $email = $request->input("email");
            $password = $request->input("password");

            $user = User::where("email", $email)->first();

            if (!$user || !Hash::check($password, $user->password)) {
                return redirect()->back()->with("error", "Pogrešan email ili lozinka.");
            }

            auth()->login($user);

            session()->put("user", $user);
            session()->save();

            if ($user->is_admin) {
                return redirect()->route('admin.home.index');
            }

            return redirect()->route("home");

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Greška: ' . $e->getMessage()]);
        }
    }
    function logout(){
        session()->remove("user");
        return redirect()->route("home");
    }
}
