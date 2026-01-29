<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;


class AuthController extends Controller
{
    public function index(): View
    {
        return view('auth.login');
    }

    /**
     * Write code on Method
     *
     * @return response()
     */
    public function registration(): View
    {
        return view('auth.register', [
            'roles' => Role::where('id', '!=', 1)->get()
        ]);
    }

    /**
     * Write code on Method
     *
     * @return response()
     */
    public function doLogin(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            if (! $user->is_approved) {
                Auth::logout();
                return redirect()->back()->withError('Your account is waiting on administrator approval.');
            }
            Auth::login($user);
            return redirect("dashboard")->withSuccess('Great! You have Successfully loggedin');
        }

        return redirect("login")->withError('Oppes! Invalid credentials');
    }

    /**
     * Write code on Method
     *
     * @return response()
     */
    public function register(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|max:8',
            'role_id' => 'required|exists:roles,id',
        ]);

        $data = $request->all();
        $user = $this->create($data);

        if (! $user->is_approved) {
            Auth::logout();
            return redirect()->back()->withError('Your account is waiting on administrator approval.');
        }
        Auth::login($user);

        return redirect("dashboard")->withSuccess('Great! You have Successfully loggedin');
    }

    /**
     * Write code on Method
     *
     * @return response()
     */
    public function dashboard()
    {
        if (Auth::check()) {
            return view('dashboard');
        }

        return redirect("login")->withSuccess('Opps! Access not allowed');
    }

    /**
     * Write code on Method
     *
     * @return response()
     */
    public function create(array $data)
    {
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password'])
        ]);


        $user->roles()->attach($data['role_id']);
        return $user;
    }

    /**
     * Write code on Method
     *
     * @return response()
     */
    public function logout(): RedirectResponse
    {
        Session::flush();
        Auth::logout();

        return Redirect('login');
    }
}
