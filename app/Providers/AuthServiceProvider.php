<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        'App\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();
        Gate::define('isAdmin' , function($user){
            //if($user->email === 'crmteam.smi@gmail.com')  //Anjali Omkar:29-06-2023:use new email id 
            if($user->email === 'info@supermetalind.com')
               {
                  return true;
               }
            else
               {
                  return false;
               }   

        });

        //
    }
}
