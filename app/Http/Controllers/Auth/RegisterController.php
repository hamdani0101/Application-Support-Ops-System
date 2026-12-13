<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use App\Models\User;

class RegisterController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('guest:web')
        ];
    }

    public function register(Request $request)
    {
        $request->validate([
            'username' => ['required', 'unique:users'],
            'email' => ['required', 'unique:users'],
            'password' => ['required', 'password'],
        ]);

        try{
            $created = User::created([
                'username' => $request->username,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            if($created){
                return redirect()->back()->with('success', 'silahkan verifikasi email anda.');
            }else{
                return redirect()->back()->with('error', 'Terjadi Kesalahan sistem');
            }
        }catch(\Exception $e){
            return redirect()->back()->with('error', 'Terjadi Kesalahan sistem');
        }
    }
}
