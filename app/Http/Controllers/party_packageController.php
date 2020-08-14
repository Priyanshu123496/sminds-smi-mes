<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use DB;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\party_package;
use Auth;
/*
not used 
        This controller is created for assigning package to party


      Developer :1) Jagruti Gohel


@copyright of Super Metal Indurstries

*/
class party_packageController extends Controller {
  public function index(Request $request)
      {
        $user_party = DB::table('users')
                    ->where('name',Auth::user()->name)
                  ->pluck('company_name');

        $party_package = DB::table('party_packages')
                        ->where('party_name',$user_party[0])
                        ->pluck('package');

        $access_pages = DB::table('pages');
        if($party_package[0] == 'Basic')
        {
          $access_pages->where('Basic','yes');
        }
        if($party_package[0] == 'Advance')
        {
          $access_pages->where('Advance','yes');
        }
        if($party_package[0] == 'Super_Advance')
        {
          $access_pages->where('Super_Advance','yes');
        }

        $access_pages=$access_pages->get();
        foreach ($access_pages as $key => $value)
        {
          // code...
          $sub_type[]=$access_pages[$key]->sub_type;
        }
          \Artisan::call('cache:clear');
        if($request->isMethod('get'))
        {
          $party_packages = DB::table('party_packages')
                    ->get();
          return view('party_package.ajax', compact('sub_type','party_packages','access_pages'));
        }
        else
        {
          if($request->submit == 'Clear Selection')
          {
          echo "<script>window.location.replace('/party_package')</script>";

          }
          $pname = $request->searchname;
          $package =  $request->searchpackage;

          $party_packages = DB::table('party_packages');

          if($pname != '')
          {
            $party_packages->where('party_name','like','%'.$pname.'%');
          }
          if($package != '')
          {
            $party_packages->where('package','like','%'.$package.'%');
          }

          $party_packages = $party_packages->get();
          return view('party_package.ajax', compact('sub_type','party_packages','pname','package','gst','access_pages'));
        }//end else

      }

      public function create(Request $request)//create new party record
      {

          if ($request->isMethod('get'))
              return view('party_package.form');
          else {
              $party_packages = new party_package();
              $party_packages->party_name = $request->party_name;
              $party_packages->package = $request->package;
              $party_packages->save();
              return response()->json([
                  'fail' => false,
                  'redirect_url' => url('party_package')
              ]);
          }
      }

      public function delete($id)//delete record
      {
          party_package::destroy($id);
          return redirect('/party_package');
      }

      public function update(Request $request, $id)// update record
    {
        if ($request->isMethod('get'))
            return view('party_package.form', ['party_package' =>party_package::find($id)]);
        else {
            $party_packages = party_package::find($id);
            $party_packages->party_name = $request->party_name;
            $party_packages->package = $request->package;
            $party_packages->save();
            return response()->json([
                'fail' => false,
                'redirect_url' => url('party_package')
            ]);
        }
    }
}//end controller
