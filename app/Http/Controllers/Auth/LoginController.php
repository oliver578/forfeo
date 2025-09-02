<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Manager;
use App\Models\Partner;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function login()
    {
        if (Auth::guard('web')->check()) {
            return redirect()->route('dashboard.index'); // Pour User
        }

        if (Auth::guard('partners')->check()) {
            return redirect()->route('partner.index'); // Pour Partner
        }

        if (Auth::guard('clients')->check()) {
            return redirect()->route('client.index'); // Pour Client
        }
        if (Auth::guard('managers')->check()) {
            return redirect()->route('manager.index'); // Pour Manager
        }

        return view('auth.login');
    }


    public function loginPost(Request $request)
    {
        $email = $request->get('email');
        $type = null;

        $models = [
            User::class,
            Partner::class,
            Client::class,
            Manager::class,
        ];

        $found = [];

        foreach ($models as $model) {
            if ($model::where('email', $email)->exists()) {
                $found[] = $model;
            }
        }

        if (count($found) === 1) {
            $type = $found[0];
        } else {
            return back()->withErrors([
                'email' => 'Invalid credentials.',
            ])->withInput();
        }

        $credentials = $request->only('email', 'password');

        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required']
        ]);

        $guard = match ($type) {
            Client::class => 'clients',
            Partner::class => 'partners',
            Manager::class => 'managers',
            default => 'web',
        };

        if (Auth::guard($guard)->attempt($credentials)) {
            $request->session()->regenerate();
            return match ($guard) {
                'clients' => redirect()->route('client.index'),
                'partners' => redirect()->route('partner.index'),
                'managers' => redirect()->route('manager.index'),
                default => redirect()->route('dashboard.index'),
            };
        }

        return back()->withErrors([
            'email' => 'Identifiants invalides.',
        ])->withInput();
    }

    public function logout(Request $request)
    {
        $guard = match ($request->input('type')) {
            'client' => 'clients',
            'partner' => 'partners',
            'manager' => 'managers',
            default => 'web',
        };

        Auth::guard($guard)->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
