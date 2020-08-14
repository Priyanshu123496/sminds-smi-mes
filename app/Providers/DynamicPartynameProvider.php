<?php
namespace App\Providers;
use  App\sundry_debtor;
use Illuminate\Support\ServiceProvider;
class DynamicPartynameProvider extends ServiceProvider
{
  public function boot()
  {
    view()->composer('*',function($view)
    {
        $view->with('partyname_array',sundry_debtor::orderBy('party_name')->get());
    }
  );
  }
}
