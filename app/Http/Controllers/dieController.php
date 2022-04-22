<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;
use DB;
use App\Http\Requests;
use Illuminate\Support\Facades\Redirect;
use Response;
use Auth;
/*
        This controller is created for maintaining die history
        the functionality of this page are:
        -add new die detail
        -keeping record of replacement die

      Developer :1) Jagruti Gohel


@copyright of Super Metal Indurstries

*/
class dieController extends Controller {
      public function index(Request $request)//display all die list which status!='delete'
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

        $sub_type=array_unique($sub_type);
        $die_inventory= DB::table('die_inventory')
                     ->where('status','!=','delete')
                     ->where('status','!=','Cracked')
                     ->paginate(6);
             if($request->isMethod('get'))
             {
               //echo"<script>alert('$request->isMethod')</script>";
              return view('die_inventory.ajax', compact('die_inventory','access_pages','sub_type'));//display all records which are not junk lead or converted lead
             }
            else
            {
              if($request->submit == 'Clear Selection')
              {
                echo "<script>window.location.replace('/die')</script>";
              }
            if($request->submit == 'Display')
            {
              $die_inventory= DB::table('die_inventory')
                           ->where('status','!=','delete')
                           ->where('status','!=','Cracked');
                  if($request->searchshape != '')
                  {
                    $die_inventory->where('shape',$request->searchshape);
                  }
                  if($request->searchdie_type != '')
                  {
                    $die_inventory->where('die_type',$request->searchdie_type);
                  }
                  if($request->searchoutersize != '')
                  {
                    $die_inventory->where('outer_size',$request->searchoutersize);
                  }
                  if($request->searchdiameter != '')
                  {
                    $die_inventory->where('diameter','<=',$request->searchdiameter);
                  }
                  if($request->searchbreadth != '')
                  {
                    $die_inventory->where('breadth',$request->searchbreadth);
                  }
                  if($request->searchstatus != '')
                  {
                    $die_inventory->where('status',$request->searchstatus);
                  }
                   $die_inventory = $die_inventory->paginate(8);
                   $shape=$request->searchshape;
                   $die_type = $request->searchdie_type;
                   $outersize=$request->searchoutersize;
                   $diameter=$request->searchdiameter;
                   $breadth=$request->searchbreadth;
                   $status=$request->searchstatus;
              return view('die_inventory.ajax', compact('die_inventory','diameter','shape','die_type','outersize','breadth','status','access_pages','sub_type'));
            }
          }
      }

      public function die_history(Request $request)//display history of die like old size converted into in which new size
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

        $sub_type=array_unique($sub_type);
        $die = $request->searchdie;
        $die_history = DB::table('die_history')
                      ->get();
        if($request->isMethod('get'))
              return view('die_inventory.history',compact('die_history','die','access_pages','sub_type'));
        else
        {
          if($request->submit == 'Clear Selection')
          {
            echo "<script>window.location.replace('/die/history')</script>";
          }
          $die_history = DB::table('die_history');
          if($request->searchdie != '')
          {
            $die_history->where('die_no',$request->searchdie);
          }
          if($request->searcholdsize != '')
          {
            $die_history->where('size',$request->searcholdsize);
          }
          if($request->searchoutdate != '')
          {
            $die_history->where('outdate',$request->searchoutdate);
          }
          if($request->searchnewsize != '')
          {
            $die_history->where('size',$request->searcholdsize);
          }
          if($request->searchoutdate != '')
          {
            $die_history->where('outdate',$request->searchoutdate);
          }
              $die_history = $die_history->get();
              $old_size = $request->searcholdsize;
              $new_size = $request->searchnewsize;
              $outdate = $request->searchoutdate;
              $indate = $request->searchindate;
              $die = $request->searchdie;
              //print_r($die_history);
              return view('die_inventory.history',compact('die_history','old_size','new_size','outdate','indate','die','access_pages','sub_type'));
        }
      }
      public function create(Request $request)//add new reocrd
      {
          if ($request->isMethod('get'))
              return view('die_inventory.form');
          else {

            DB::insert('insert into die_inventory (shape,die_type,outer_size,diameter,breadth,status)
                                          values(?,?,?,?,?,?)',[$request->shape,$request->die_type,$request->outer_size,$request->diameter,$request->breadth,$request->status]);

              return response()->json([
                  'fail' => false,
                  'redirect_url' => url('die')
              ]);
          }
      }

      public function delete($id)//delete records
      {
          DB::table('die_inventory')
          ->where('id',$id)
          ->update(['status'=>'delete']);
          //return redirect('/die');
      }

      public function update(Request $request, $id)//update records
    {
      $die_inventory = DB::table('die_inventory')
                      ->where('id',$id)
                      ->get();
        if ($request->isMethod('get'))
        {

            return view('die_inventory.form', ['die_inventory' => $die_inventory[0]]);
          }
        else {
                $die_old_size = $die_inventory[0]->diameter;
                $die_old_status = $die_inventory[0]->status;

                //insert record into die history table
                if($request->status == 'Out of House')
                {
                  DB::insert('insert into die_history(die_no,size,outdate)
                                                values(?,?,?)',[$id,$request->diameter,date('Y-m-d')]);

                }

                //update date in die_history table
                if($request->status == 'Inhouse')
                {
                  DB::table('die_history')
                    ->where('die_no',$id)
                    ->where('size',$die_old_size)
                    ->update([
                              'newsize'=>$request->diameter,
                              'indate'=> date('Y-m-d')
                    ]);

                }
                if($request->status == 'Cracked')
                {
                  DB::table('die_history')
                    ->where('die_no',$id)
                    ->where('size',$die_old_size)
                    ->update([
                              'newsize'=>'Cracked',
                              'indate'=> date('Y-m-d')
                    ]);

                }
                          DB::table('die_inventory')
                            ->where('id',$id)
                            ->update([
                              'diameter' => $request->diameter,
                              'breadth' => $request->breadth,
                              'status' => $request->status,
                              'shape' => $request->shape,
                              'die_type' => $request->die_type,
                              'outer_size' => $request->outer_size
                            ]);

            return response()->json([
                'fail' => false,
                'redirect_url' => url('die')
            ]);
        }
    }
}//end controller
