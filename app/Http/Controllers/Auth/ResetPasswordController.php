<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\ResetsPasswords;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

class ResetPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset requests
    | and uses a simple trait to include this behavior. You're free to
    | explore this trait and override any methods you wish to tweak.
    |
    */

    use ResetsPasswords;

    /**
     * Where to redirect users after resetting their password.
     *
     * @var string
     */
    protected $redirectTo = '/';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    public function showResetForm($email, $token = null)
    {
        return view('auth.passwords.reset')->with(
            ['token' => $token, 'email' => $email]
        );
    }
    public function reset1(Request $request)
    {
        $this->validate($request, $this->rules(), $this->validationErrorMessages());
        //  csrf token , token , email, password , c-passoword
        // modifier le mot de passe , resets-passwords ( gerer le champ pour l'utilisation )

        // Here we will attempt to reset the user's password. If it is successful we
        // will update the password on an actual user model and persist it to the
        // database. Otherwise we will parse the error and return the response.

        $password = \App\Password::where('email',$request->input('email'))->orderByDesc('created_at')->first();
        $response = Password::INVALID_TOKEN;
        if($password){
            $user= User::where('email',$request->input('email'))->first();
            if($user){
                if(Hash::check($request->input('token'),$password->token)){
                    $this->resetPassword($user, $request->input('password'));
                    $response=Password::PASSWORD_RESET;
                }
            }else{
                $response = Password::INVALID_USER;
            }
        }

        /* $response = $this->broker()->reset(
             $this->credentials($request), function ($user, $password) {
             $this->resetPassword($user, $password);
         }
         );*/

        // If the password was successfully reset, we will redirect the user back to
        // the application's home authenticated view. If there is an error we can
        // redirect them back to where they came from with their error message.
        return $response == Password::PASSWORD_RESET
            ? $this->sendResetResponse($response)
            : $this->sendResetFailedResponse($request, $response);
    }
}
