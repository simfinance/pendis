<?php

namespace App\Http\Controllers\Auth;

use DB;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = "home";
    protected $maxAttempts = 3;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function username()
    {
        return 'user';
    }

    public function login(Request $request)
    {
        $this->validateLogin($request);

        if (auth()->attempt(['user' => $request->user, 'password' => $request->password]))
        {
            return redirect()->intended('home');
        }
        else
        {

            if ($this->hasTooManyLoginAttempts($request))
            {

                $key = $this->throttleKey($request);
                $rateLimiter = $this->limiter();


                $limit = [3 => 10, 5 => 30];
                $attempts = $rateLimiter->attempts($key);

                if($attempts >= 5)
                {
                    $rateLimiter->clear($key);;
                }

                if(array_key_exists($attempts, $limit)){
                    $this->decayMinutes = $limit[$attempts];
                }

                $this->incrementLoginAttempts($request);

                $this->fireLockoutEvent($request);

                DB::table('users')->where('user', $request->user)->update(['password' => 'blocked']);

                return $this->sendLockoutResponse($request);

            }

            $messages = [
                'user.required' => 'Username Harus Diisi!',
                'password.required' => 'Password Harus Diisi!'
            ];
            
            $validatedData = $request->validate([
                'user' => 'required|string',
                'password' => 'required|string',
            ], $messages);

            $this->incrementLoginAttempts($request);
            return $this->sendFailedLoginResponse($request);
        }

    }
}
