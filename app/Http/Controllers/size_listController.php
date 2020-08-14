<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use DB;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\size_list;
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
class size_listController extends Controller {
  public function index(Request $request)
      {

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
      foreach ($access_pages as $key => $value)
      {
        // code...
        $sub_type[]=$access_pages[$key]->sub_type;
      }
      $shape = $request->searchshape;
      $sizemm = $request->searchsize_mm;
      $sizeth = $request->searchsize_th;
      $sizegauge =  $request->searchguage;

      $size_lists = DB::table('size_lists');
      if($shape != '')
      {
        $size_lists->where('shape',$shape);
      }
      if($sizemm != '')
      {
        $size_lists->where('size_mm',$sizemm);
        $size_lists->Orwhere('size_mmw',$sizemm);
      }
      if($sizeth != '')
      {
        $size_lists->where('size_th',$sizeth);
        $size_lists->Orwhere('size_thw',$sizeth);
      }
      if($sizegauge != '')
      {
        $size_lists->where('SWG',$sizegauge);
        $size_lists->Orwhere('SWGw',$sizegauge);
      }
      $final_shape_lists = $size_lists->GroupBy('shape')
                        ->get();
      $final_mm_lists = $size_lists->GroupBy('size_mm')
                        ->get();
      $final_th_lists = $size_lists->GroupBy('size_th')
                        ->get();


      //print_r($final_guage_lists);
     $size_lists =$size_lists->orderBy('id','ASC')
                  ->paginate(6);
                  $final_guage_lists = DB::table('size_lists')
                                      ->GroupBy('SWG')->get();
                                      // print_r($final_guage_lists);
     if($request->isMethod('get'))
     {
       return view('size_list.ajax', compact('sizegauge','sizeth','sizemm','final_shape_lists','final_mm_lists','final_th_lists','final_guage_lists','size_lists','access_pages','sub_type'));//display searching records
     }
     else
     {
       // code...
       return view('size_list.ajax', compact('sizegauge','sizeth','sizemm','final_shape_lists','final_mm_lists','final_th_lists','final_guage_lists','size_lists','access_pages','sub_type'));//display searching records
     }

      }

      public function create(Request $request) //function for creating new size
      {
  /*      $compo=DB::table('compositions')
               ->get();*/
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
              return view('size_list.form',compact('access_pages','sub_type'));
          else {
            /*  on submit insert the record in size_list table*/
              $size_lists = new size_list();
              $size_lists->shape = $request->radioshape;
              $size_lists->size_mm = $request->size_mm;
              $size_lists->size_th = $request->size_th;

              if($request->SWG == '')
              {
                $request->SWG = 0;
              }
              if($request->size_mmw == '')
              {
                $request->size_mmw = 0;
              }
              if($request->size_thw == '')
              {
                $request->size_thw = 0;
              }
              if($request->SWGw == '')
              {
                $request->SWGw = 0;
              }
              $size_lists->SWG = $request->SWG;
              $size_lists->size_mmw = $request->size_mmw;
              $size_lists->size_thw = $request->size_thw;
              $size_lists->SWGw = $request->SWGw;
              $size_lists->save();
              return response()->json([
                  'fail' => false,
                  'redirect_url' => url('size_list')
              ]);
          }
      }

      public function delete($id)//delete the record from size_list
      {
         size_list::destroy($id);
        //  return redirect('/size_list');
      }

      public function update(Request $request,$id) // for updating the record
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
        if ($request->isMethod('get'))
            return view('size_list.form',compact('access_pages','sub_type'),['size_list' => size_list::find($id)]);
        else {
          /*
          Update records
*/
            $size_lists = size_list::find($id);
            $size_lists->shape = $request->radioshape;
            $size_lists->size_mm = $request->size_mm;
            $size_lists->size_th = $request->size_th;
            $size_lists->SWG = $request->SWG;
            if($request->size_mmw == '')
            {
              $request->size_mmw = 0;
            }
            if($request->size_thw == '')
            {
              $request->size_thw = 0;
            }
            if($request->SWGw == '')
            {
              $request->SWGw = 0;
            }
            $size_lists->size_mmw = $request->size_mmw;
            $size_lists->size_thw = $request->size_thw;
            $size_lists->SWGw = $request->SWGw;
            /*print_r($request->shape);
            print_r($request->size_mm);
            print_r($request->size_th);
            print_r($request->SWG);
            print_r($request->size_mmw);
            print_r($request->size_thw);
            print_r($request->SWGw);*/
            $size_lists->save();
            return response()->json([
                'fail' => false,
                'redirect_url' => url('size_list')
            ]);
        }
    }
}//end controller
