<?php
namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Models\ShortUrl;
use App\Models\User;
use Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Session;

class UserController extends Controller
{
    /*
     * Show the login form
     */
    public function login()
    {
        return view('user.login');
    }

    /*
     * user login
     */
    public function userLogin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'    => 'required|email|exists:users,email,deleted_at,NULL',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        try {
            $user = User::where('email', $request->email)->first();
            if (! $user) {
                return back()->withErrors(['email' => 'Email address does not exist.'])->withInput();
            }
            if (! Hash::check($request->password, $user->password)) {
                return back()->withErrors(['password' => 'Incorrect password.'])->withInput();
            }
            Session::put('user_id', $user->id);
            if ($user->role_id == 1) {
                return redirect()->route('super.admin.dashboard');
            } else if ($user->role_id == 2) {
                return redirect()->route('client.admin.dashboard');
            } else if ($user->role_id == 3) {
                return redirect()->route('member.admin.dashboard');
            } else {
                return redirect()->route('login');
            }
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Something went wrong. Please try again.']);
        }
    }

    public function logout()
    {
        try {
            session()->flush();
            return redirect()->route('login');
        } catch (\Exception $e) {
            return redirect()->route('login');
        }
    }

    public function getHitUrl($id)
    {
        try {
            $shortUrl = ShortUrl::find($id);
            if (!$shortUrl) {
                return redirect()->route('login');
            }
            $shortUrl->update(['clicks' => $shortUrl->clicks + 1,]);
            return redirect()->away($shortUrl->short_code);
        } catch (\Exception $e) {
            return redirect()->route('login');
        }
    }
}
