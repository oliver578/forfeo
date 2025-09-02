<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\CreateNewClient;
use App\Actions\Fortify\CreateNewManager;
use App\Actions\Fortify\CreateNewPartner;
use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Fortify;

class AuthServiceProvider extends ServiceProvider
{
    public function boot()
    {
        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::createUsersUsing(CreateNewPartner::class);
        Fortify::createUsersUsing(CreateNewClient::class);
        Fortify::createUsersUsing(CreateNewManager::class);
    }
}