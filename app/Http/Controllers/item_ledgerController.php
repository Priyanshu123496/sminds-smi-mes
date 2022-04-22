<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use DB;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\item_ledger;
use Auth;
/*
        This controller is created for displaying the all item records
        the functionality of this page are:
        -Create item record
        -Edit or  delete the item records
        -also we can serarch any field wise records


      Developer :1) Jagruti Gohel


@copyright of Super Metal Indurstries

*/
class item_ledgerController extends Controller {
  public function index(Request $request)
      {

        error_reporting(0);
        /*seraching code start */
        $request->session()->put('searchpro', $request->has('searchpro') ? $request->get('searchpro') : ($request->session()->has('searchpro') ? $request->session()->get('searchpro') : ''));
        $request->session()->put('searchcomposition', $request->has('searchcomposition') ? $request->get('searchcomposition') : ($request->session()->has('searchcomposition') ? $request->session()->get('searchcomposition') : ''));
        $request->session()->put('searchsize_mm', $request->has('searchsize_mm') ? $request->get('searchsize_mm') : ($request->session()->has('searchsize_mm') ? $request->session()->get('searchcsize_mm') : ''));
        $request->session()->put('searchsize_th', $request->has('searchsize_th') ? $request->get('searchsize_th') : ($request->session()->has('searchsize_th') ? $request->session()->get('searchsize_th') : ''));
        $request->session()->put('searchguage', $request->has('searchguage') ? $request->get('searchguage') : ($request->session()->has('searchguage') ? $request->session()->get('searchguage') : ''));

       $item_ledgers = new item_ledger();

       $item_ledgers = $item_ledgers->where('pro_id', 'like', '%' . $request->session()->get('searchpro') . '%');
       $item_ledgers = $item_ledgers->where('composition', 'like', '%' . $request->session()->get('searchcomposition') . '%');
       $item_ledgers = $item_ledgers->where('size_mm', 'like', '%' . $request->session()->get('searchsize_mm') . '%');
       $item_ledgers = $item_ledgers->where('size_th', 'like', '%' . $request->session()->get('searchsize_th') . '%');
       $item_ledgers = $item_ledgers->where('SWG', 'like', '%' . $request->session()->get('searchguage') . '%')
      // ->orderBy($request->session()->get('field'), $request->session()->get('sort'))
           ->paginate(8);
      //Ending Searching code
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

     // $access_pages = $access_pages->paginate(4);
      foreach ($access_pages as $key => $value)
      {
        // code...
        $sub_type[]=$access_pages[$key]->sub_type;
      }
          if ($request->ajax())
              return view('item_ledgers.index', compact('item_ledgers','access_pages','sub_type'));//display all records
          else
              return view('item_ledgers.ajax', compact('item_ledgers','access_pages','sub_type'));//display searching records
      }

      public function create(Request $request) //function for creating item ledger
      {
        $compo=DB::table('compositions')
               ->get();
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
          if ($request->isMethod('get'))
              return view('item_ledgers.form',compact('compo','access_pages','sub_type'));
          else {
            /*  on submit insert the record in item_ledger table*/
              $item_ledgers = new item_ledger();
              $item_ledgers->pro_id ='pro_'.$request->composition.'_'.$request->size_mm;
              $item_ledgers->composition = $request->composition;
              $item_ledgers->size_mm = $request->size_mm;
              $item_ledgers->size_th = $request->size_th;
              $item_ledgers->SWG = $request->SWG;
              $item_ledgers->save();
              return response()->json([
                  'fail' => false,
                  'redirect_url' => url('item_ledger')
              ]);
          }
      }

      public function delete($id)//delete the record from item_ledger
      {
          item_ledger::destroy($id);
          //return redirect('/item_ledger');
      }

      public function update(Request $request,$id) // for updating the record
    {
      $compo=DB::table('compositions')
             ->get();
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
        if ($request->isMethod('get'))
            return view('item_ledgers.form',compact('compo','access_pages','sub_type'),['item_ledger' => item_ledger::find($id)]);
        else {
          /*
          Update records
*/
            $item_ledgers = item_ledger::find($id);
            $item_ledgers->pro_id ='pro_'.$request->composition.'_'.$request->size_mm;
            $item_ledgers->composition = $request->composition;
            $item_ledgers->size_mm = $request->size_mm;
            $item_ledgers->size_th = $request->size_th;
            $item_ledgers->SWG = $request->SWG;
            $item_ledgers->save();
            return response()->json([
                'fail' => false,
                'redirect_url' => url('item_ledger')
            ]);
        }
    }
}//end controller
