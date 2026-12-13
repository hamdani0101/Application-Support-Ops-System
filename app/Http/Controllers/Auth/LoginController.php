<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class LoginController extends Controller implements HasMiddleware
{

    public static function middleware(): array
    {
        return [
            new Middleware('guest:web', except: ['logout'])
        ];
    }

    public function login(Request $request)
    {
        $request->validate([
            'account' => ['required', 'regex:/^(?:[a-zA-Z0-9_]{3,16}|[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,})$/i'],
            'password' => ['required'],
        ]);

        try{
            $type = 'username';
            if(str_contains($request->account, '@')){
                $type = 'email';
            }

            $remember_me = false;
            if(isset($request->remember_me)){
                $remember_me = true;
            }

            if(Auth::guard('web')->attempt([$type => $request->account, 'password' => $request->password], $remember_me)){
                return redirect('dashboard');
            }else{
                return redirect()->back()->with('error', ucwords($type).' Or Password Salah. Silahkan Coba Lagi');
            }

        }catch(\Exception $e){
            return redirect()->back()->with('error', 'Terjadi Kesalahan pada sistem.');
        }
    }


    public function logout(Request $request)
    {
        if(Auth::guard('web')->logout()){
            return redirect('home');
        }else{
            return redirect()->back();
        }
    }


}
