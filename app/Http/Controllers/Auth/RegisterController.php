<?php

namespace App\Http\Controllers\Auth;

use App\Actions\Fortify\CreateNewClient;
use App\Actions\Fortify\CreateNewManager;
use App\Actions\Fortify\CreateNewPartner;
use App\Actions\Fortify\CreateNewUser;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Models\Client;
use App\Models\Manager;
use App\Models\Partner;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\MessageBag;
use Illuminate\Validation\ValidationException;

class RegisterController extends Controller
{
    public function register()
    {
        return view('auth.register');
    }
    public function registerPost(Request $request)
    {
        $input = $request->all();

        $email = $input['email'] ?? null;

        $alreadyExists = User::where('email', $email)->exists()
            || Manager::where('email', $email)->exists()
            || Partner::where('email', $email)->exists()
            || Client::where('email', $email)->exists();

        if ($alreadyExists) {
            $errors = new MessageBag(['email' => 'This email address is already taken.']);
            throw ValidationException::withMessages($errors->toArray());
        }

        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'confirmed', 'min:8'],
            'type' => ['required', 'in:user,client,partner,manager'],
        ])->validate();


        if ($input['type'] === 'client')
            event(new Registered(app(CreateNewClient::class)->create($input)));
        else if ($input['type'] === 'partner')
            event(new Registered(app(CreateNewPartner::class)->create($input)));
        else if ($input['type'] === 'manager')
            event(new Registered(app(CreateNewManager::class)->create($input)));
        else
            event(new Registered(app(CreateNewUser::class)->create($input)));


        // Authentification automatique après l'enregistrement
        if ($input['type'] === 'client') {
            $client = Client::where('email', $input['email'])->first();
            auth('clients')->login($client);
        } elseif ($input['type'] === 'partner') {
            $partner = Partner::where('email', $input['email'])->first();
            auth('partners')->login($partner);
        } elseif ($input['type'] === 'manager') {
            $manager = Manager::where('email', $input['email'])->first();
            auth('managers')->login($manager);
        } else {
            $user = User::where('email', $input['email'])->first();
            auth('web')->login($user);
        }

        // Redirection personnalisée
        return match ($input['type']) {
            'partner' => redirect()->route('partner.index'),
            'client' => redirect()->route('client.index'),
            'manager' => redirect()->route('manager.index'),
            default => redirect()->route('dashboard.index'),
        };
    }
}
