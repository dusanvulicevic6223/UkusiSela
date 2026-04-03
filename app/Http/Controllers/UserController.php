<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterUserRequest;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $user = session()->get('user');
        return view('pages.profile', compact('user'));
    }

    public function update(Request $request)
    {
        $sessionUser = session()->get('user');

        if (!$sessionUser) {
            return redirect()->route('login')->with('error', 'Niste ulogovani.');
        }
        $user = User::find($sessionUser->id);
        if ($user) {
            $user->phone = $request->input('phone');
            $user->address = $request->input('address');
            $user->save();
            session()->put('user', $user);

            return redirect()->back()->with('success', 'Podaci su uspešno sačuvani!');
        }
        return redirect()->back()->with('error', 'Korisnik nije pronađen.');
    }

    public function delete()
    {
        $userData = session()->get('user');

        if ($userData) {
            $user =User::find($userData->id);

            if ($user) {
                $user->delete();
                session()->forget('user');
                session()->flush();

                return redirect()->route('home')->with('success', 'Vaš profil je obrisan.');
            }
        }
        return redirect()->route('login')->with('error', 'Greška pri brisanju profila.');
    }
}
