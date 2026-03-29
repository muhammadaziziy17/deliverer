<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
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

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ],[
            'name.required' => 'Ism maydoni to`ldirilmagan',
            'name.max' => 'Ism maydoni qiymati :max dan oshib ketdi',
            'email.unique' => 'Bu email band',
            'email.string' => 'Email maydoni noto`g`ri to`ldirilmagan',
            'email.required' => 'Email maydoni to`ldirilmagan',
            'email.max' => 'Email maydoni qiymati :max dan oshib ketdi',
            'password.required' => 'Parol maydoni to`ldirilmagan',
            'password.string' => 'Parol maydoni noto`g`ri to`ldirilgan',
            'password.min' => 'Parol maydoni eng kamida :min ta belgidan iborat bo`lishi kerak',
            'password.confirmed' => 'Parol tasdiqlanmadi'
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
    }
}
