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
                  ->paginate(8);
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
       //dd($request);
               $compo = DB::table('compositions')->get();

               $size_conversions = DB::table('size_conversions') // added by anjali Omkar:24/02/2022 :jira SMI96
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
              return view('size_list.form',compact('access_pages','sub_type' , 'size_conversions')); // added by anjali Omkar:24/02/2022 :jira SMI96
          else {
               //dd($request);
               /* on submit insert the record in size_list table */              

                // added by anjali Omkar:24/02/2022 :jira SMI96 :starts here     
               $sizetype =  $request->sizetype;
               $sizeguage  = '';
               $sizeguagew = '';
               $SIZEMM  = '';  $SIZEMMW = '';  $sizeguage   = '';
               $SIZETH  = '';  $SIZETHW = '';  $sizeguagew  = '';

               if($sizetype == 'TH' || $sizetype == 'MM')
                 {
                      $size  = $request->size; 
                      $sizew = $request->sizew;

                      if($sizetype == 'MM')
                        { 
                            //thickness/diameter values
                            $SIZEMM =  $size;
                            $SIZETH =  $SIZEMM * 39.3700787402;
                            $SIZETH =  round($SIZETH , 2);

                            //width values
                            if($request->radioshape == 'Shape' )
                            {
                            $SIZEMMW =  $sizew;
                            $SIZETHW =  $SIZEMMW * 39.3700787402;
                            $SIZETHW =  round($SIZETHW , 2);
                            }

                        }
                        else
                        {
                            //thickness/diameter values  thou to mm: thou * 0.0254 = …. mm
                            $SIZETH =  $size;
                            $SIZEMM =  $SIZETH * 0.0254;
                            $SIZEMM =  round($SIZEMM , 2);

                            //width values
                            if($request->radioshape == 'Shape' )
                            {
                            $SIZETHW =  $sizew;
                            $SIZEMMW =  $SIZETHW * 0.0254;
                            $SIZEMMW =  round($SIZEMMW , 2);
                            }

                        }
                        
                 }
               else
                 {
                      $sizeguage  =  $request->sizeguage;
                      $sizeguagew =  $request->sizeguagew;

                        //thickness/diameter
                      $sizeconversionsdata1 =  DB::table('size_conversions')
                                              ->select('MInMM', 'MInTH')
                                              ->where('id',  $sizeguage)
                                              ->get();
                      $SIZETH = round($sizeconversionsdata1[0]->MInTH,2);
                      $SIZEMM = round($sizeconversionsdata1[0]->MInMM , 2);    
                      
                      //width values
                      if($request->radioshape == 'Shape' )
                      {
                      $sizeconversionsdata2 =  DB::table('size_conversions')
                                              ->select('MInMM', 'MInTH')
                                              ->where('id',  $sizeguagew)
                                              ->get();
                      $SIZETHW  = round($sizeconversionsdata2[0]->MInTH,2);
                      $SIZEMMW  = round($sizeconversionsdata2[0]->MInMM , 2); 
                      }   
                 } 

                 $size_lists = new size_list();
                 $size_lists->shape     = $request->radioshape;  
                 $size_lists->sizetype  = $sizetype;
                 $size_lists->size_mm   = $SIZEMM; //$SIZEMMW size_mmw $sizetype
                 $size_lists->size_mmw  = $SIZEMMW;
                 $size_lists->size_th   = $SIZETH;
                 $size_lists->size_thw  = $SIZETHW;
                 $size_lists->SWG       = $sizeguage;
                 $size_lists->SWGw      = $sizeguagew;

                 $size_lists->save();
                 return response()->json([
                  'fail' => false,
                  'redirect_url' => url('/size_list')   // added by anjali Omkar:24/02/2022 :jira SMI96 :ends here 
              ]);

             /* $size_lists = new size_list(); // old code commented by anjali Omkar:24/02/2022 :jira SMI96 :starts here 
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
              ]); */     // old code commented by anjali Omkar:24/02/2022 :jira SMI96 :ends here 
          }
      }

      public function delete($id)//delete the record from size_list
      {
         size_list::destroy($id); 
        //  return redirect('/size_list');
      }

      public function update(Request $request,$id) // for updating the record
    {
              $size_conversions = DB::table('size_conversions')  // added by anjali Omkar:24/02/2022 :jira SMI96 
              ->get();

              $size_lists = DB::table('size_lists')
                            ->where('id',$id)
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
            return view('size_list.update',compact('access_pages','sub_type' , 'size_conversions'),['size_lists' => size_list::find($id)]);  // added by anjali Omkar:24/02/2022 :jira SMI96 
        else {
          //   Update records
           // added by anjali Omkar:24/02/2022 :jira SMI96 starts here   
          $size_lists = size_list::find($id);
          $size_lists->shape = $request->radioshape;
          $sizetype =  $request->sizetype;

          $sizeguage  = '';
          $sizeguagew = '';
          $SIZEMM  = '';  $SIZEMMW = '';  $sizeguage   = '';
          $SIZETH  = '';  $SIZETHW = '';  $sizeguagew  = '';

          if($sizetype == 'TH' || $sizetype == 'MM')
            {
                 $size  = $request->size; 
                 $sizew = $request->sizew;

                 if($sizetype == 'MM')
                   { 
                       //thickness/diameter values
                       $SIZEMM =  $size;
                       $SIZETH =  $SIZEMM * 39.3700787402;
                       $SIZETH =  round($SIZETH , 2);

                       //width values
                       if($request->radioshape == 'Shape' )
                       {
                       $SIZEMMW =  $sizew;
                       $SIZETHW =  $SIZEMMW * 39.3700787402;
                       $SIZETHW =  round($SIZETHW , 2);
                       }

                   }
                   else
                   {
                       //thickness/diameter values  thou to mm: thou * 0.0254 = …. mm
                       $SIZETH =  $size;
                       $SIZEMM =  $SIZETH * 0.0254;
                       $SIZEMM =  round($SIZEMM , 2);

                       //width values
                       if($request->radioshape == 'Shape' )
                       {
                       $SIZETHW =  $sizew;
                       $SIZEMMW =  $SIZETHW * 0.0254;
                       $SIZEMMW =  round($SIZEMMW , 2);
                       }

                   }
                   
            }
          else
            {
                 $sizeguage  =  $request->guazesizehidden ;
                 $sizeguagew =  $request->guazesizewhidden;

                   //thickness/diameter
                 $sizeconversionsdata1 =  DB::table('size_conversions')
                                         ->select('MInMM', 'MInTH')
                                         ->where('id',  $sizeguage)
                                         ->get();
                 $SIZETH = round($sizeconversionsdata1[0]->MInTH,2);
                 $SIZEMM = round($sizeconversionsdata1[0]->MInMM , 2);    
                 
                 //width values
                 if($request->radioshape == 'Shape' )
                 {
                 $sizeconversionsdata2 =  DB::table('size_conversions')
                                         ->select('MInMM', 'MInTH')
                                         ->where('id',  $sizeguagew)
                                         ->get();
                 $SIZETHW  = round($sizeconversionsdata2[0]->MInTH,2);
                 $SIZEMMW  = round($sizeconversionsdata2[0]->MInMM , 2); 
                 }   
            } 

                $size_lists->size_mm   = $SIZEMM; //$SIZEMMW size_mmw
                $size_lists->sizetype  = $sizetype;
                $size_lists->size_mmw  = $SIZEMMW;
                $size_lists->size_th   = $SIZETH;
                $size_lists->size_thw  = $SIZETHW;
                $size_lists->SWG       = $sizeguage;
                $size_lists->SWGw      = $sizeguagew;   // added by anjali Omkar:24/02/2022 :jira SMI96 ends here   

                $size_lists->save();
            return response()->json([
                'fail' => false,
                'redirect_url' => url('size_list')
            ]);


            /*    // old code by anjali Omkar:24/02/2022 :jira SMI96 starts here   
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
           
            
            $size_lists->save();
            return response()->json([
                'fail' => false,
                'redirect_url' => url('size_list')
            ]); */ // old code by anjali Omkar:24/02/2022 :jira SMI96 ends here  
        }
    }
}//end controller
