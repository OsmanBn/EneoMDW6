<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Controllers\MailController;
use App\User;
use App\Password;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class ForgotPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset emails and
    | includes a trait which assists in sending these notifications from
    | your application to your users. Feel free to explore this trait.
    |
    */

    use SendsPasswordResetEmails;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    public function sendNoMailResponse($email)
    {
        return redirect(route('mailsent'))
            ->with('error', "L'adresse $email est introuvable");
    }

    public function sendResetLinkEmail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email'
        ]);

        if ($validator->fails()) {
            return $this->sendNoMailResponse('');
        }
        $user = User::query()->where('email', $request->email)->get();
        if ($user->isEmpty()){
            return $this->sendNoMailResponse($request->email);
        }
        $user = $user[0];
        $token = str_random('64');
        Password::create(['email' => $user->email, 'token' => Hash::make($token), 'created_at' => now()]);
        new MailController([
            'matricule' =>$user->matricule,
            'email' => $user->email,
            'name' => $user->name,
            'password' => \config('app.password'),
            'plateforme' =>url('/'),
            'link' => url('password/reset/' . $user->email . '/' . $token)
        ],'confirm');
        return redirect(route('mailsent'))->with('success', 'Un mail avec les instructions vous a été envoyé à cette adresse ' . $user->email);
    }
    public function showLinkRequestForm()
    {
        return view('auth.passwords.email');
    }

    public function mailSent()
    {
        return view('auth.passwords.mailsent');
    }
}
