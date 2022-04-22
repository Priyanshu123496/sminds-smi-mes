<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use DB;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\page;
use Auth;
/*
not used
        This controller is created for displaying the all header pages
        the functionality of this page are:
        -add new page detail
        -Edit or  delete the page records


      Developer :1) Jagruti Gohel


@copyright of Super Metal Indurstries

*/
class pageController extends Controller {
  public function index(Request $request)
      {
          \Artisan::call('cache:clear');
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
        if($request->isMethod('get'))
        {
          $pages = DB::table('pages')->paginate(8);
         // $pages = $pages->paginate(6);
          
          return view('page.ajax', compact('sub_type','pages','access_pages','sub_type'));
        }
        else
        {
          if($request->submit == 'Clear Selection')
          {
          echo "<script>window.location.replace('/page')</script>";

          }
          $pname = $request->searchname;

          $pages = DB::table('pages');

          if($pname != '')
          {
            $pages->where('page_name','like','%'.$pname.'%');
          }
          $pages = $pages->paginate(8);

         // $pages = $pages->paginate(6);

          return view('page.ajax', compact('sub_type','pages','pname','package','access_pages'));
        }//end else

      }

      public function create(Request $request)//create new page record
      {

          if ($request->isMethod('get'))
              return view('page.form');
          else {
              $pages = new page();
              $pages->page_name = $request->page_name;
              $pages->Basic = $request->Basic;
              $pages->Advance = $request->Advance;
              $pages->Super_Advance = $request->Super_Advance;
              $pages->sub_type = $request->sub_type;
              $pages->URL = $request->URL;
              $pages->save();
              return response()->json([
                  'fail' => false,
                  'redirect_url' => url('page')
              ]);
          }
      }

      public function delete($id)//delete record
      {
          page::destroy($id);
          return redirect('/page');
      }

      public function update(Request $request, $id)// update record
    {
        if ($request->isMethod('get'))
            return view('page.form', ['page' =>page::find($id)]);
        else {
            $pages = page::find($id);
            $pages->page_name = $request->page_name;
            $pages->Basic = $request->Basic;
            $pages->Advance = $request->Advance;
            $pages->Super_Advance = $request->Super_Advance;
            $pages->sub_type = $request->sub_type;
            $pages->URL = $request->URL;
            $pages->save();
            return response()->json([
                'fail' => false,
                'redirect_url' => url('page')
            ]);
        }
    }
}// end controller
