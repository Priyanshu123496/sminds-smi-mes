<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use DB;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\composition;
use Auth;
/*
        This controller is created for displaying the all compositions
        the functionality of this page are:
        -add new composition record
        -Edit or  delete the composition records

      Developer :1) Jagruti Gohel


@copyright of Super Metal Indurstries

*/
class compositionController extends Controller {
  //record dispay of composition
  public function index(Request $request)
      {
        error_reporting(0);
        $flag=0;
        /*seraching code start */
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
      //   $request->session()->put('searchcompo', $request->has('searchcompo') ? $request->get('searchcompo') : ($request->session()->has('searchcompo') ? $request->session()->get('searchcompo') : ''));

      //  $compositions = new composition();

      //  $compositions = $compositions->where('compo_name', 'like', '%' . $request->session()->get('searchcompo') . '%')


      //  ->paginate(8);

      $search_compositions = DB::table('compositions')
                            ->get();

      $compositions = DB::table('compositions')
                      ->paginate(8);

      //Ending Searching code
          if ($request->isMethod('get'))
              {
                return view('compositions.ajax', compact('search_compositions' ,'compositions','access_pages','sub_type'));//display all records
              }             
          else
              {
                //dd($request);
                $compositions = DB::table('compositions');

                if (!empty(request('searchcompo'))) {
                    $compositions->where('compo_name', 'like', '%' . request('searchcompo') . '%');
                }

                $compositions = $compositions->paginate(8);

                return view('compositions.index', compact('search_compositions' ,'compositions','access_pages','sub_type'));//display searching records
              }
              
      }

      public function create(Request $request) //function for creating composition
      {
        \Artisan::call('cache:clear');
          //return redirect()->back()->with('status','Cache Cleared!');
          if ($request->isMethod('get'))
              return view('compositions.form');
          else {

            //dd($request);
            $cu_required = $request->cu_required === "on" ? 1 : 0;
            $zn_required = $request->zn_required === "on" ? 1 : 0;
            $sn_required = $request->sn_required === "on" ? 1 : 0;
            $pb_required = $request->pb_required === "on" ? 1 : 0;
            $ni_required = $request->ni_required === "on" ? 1 : 0;
            $fe_required = $request->fe_required === "on" ? 1 : 0;
            $p_required = $request->p_required === "on" ? 1 : 0;
            $al_required = $request->al_required === "on" ? 1 : 0;
            $mn_required = $request->mn_required === "on" ? 1 : 0;
            $bi_required = $request->bi_required === "on" ? 1 : 0;
            $si_required = $request->si_required === "on" ? 1 : 0;
            $as_required = $request->as_required === "on" ? 1 : 0;
            $s_required = $request->s_required === "on" ? 1 : 0;

         
            $cu_per = !empty($request->cu_per) && $request->cu_per > 0 ? $request->cu_per : 0;
            $zn_per = !empty($request->zn_per) && $request->zn_per > 0 ? $request->zn_per : 0;
            $sn_per = !empty($request->sn_per) && $request->sn_per > 0 ? $request->sn_per : 0;
            $pb_per = !empty($request->pb_per) && $request->pb_per > 0 ? $request->pb_per : 0;
            $ni_per = !empty($request->ni_per) && $request->ni_per > 0 ? $request->ni_per : 0;
            $fe_per = !empty($request->fe_per) && $request->fe_per > 0 ? $request->fe_per : 0;
            $p_per  = !empty($request->p_per) && $request->p_per > 0 ? $request->p_per : 0;
            $al_per = !empty($request->al_per) && $request->al_per > 0 ? $request->al_per : 0;
            $bi_per = !empty($request->bi_per) && $request->bi_per > 0 ? $request->bi_per : 0;
            $si_per = !empty($request->si_per) && $request->si_per > 0 ? $request->si_per : 0;
            $as_per = !empty($request->as_per) && $request->as_per > 0 ? $request->as_per : 0;
            $s_per  = !empty($request->s_per) && $request->s_per > 0 ? $request->s_per : 0;
            $mn_per =  !empty($request->mn_per) && $request->mn_per > 0 ? $request->mn_per : 0;

            /*  on submit insert the record in composition table*/
            DB::insert('insert into compositions (compo_name,cumin,cumax,znmin,znmax,snmin,snmax,pbmin,pbmax,nimin,nimax,femin,femax,pmin,pmax,almin,almax,
            mnmin,mnmax,bimin,bimax,simin,simax,Arsmin,Arsmax,smin,smax,density,cu_required, cu, zn_required, zn_per, sn_required, sn_per, pb_required, pb_per, ni_required, ni_per, 
            fe_required, fe_per, p_required, p_per, al_required, al_per, mn_required, mn_per, bi_required, bi_per, 
            si_required, si_per, Ars_required, Ars_per, s_required, s_per)
                                          values(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
                                          [$request->compo_name,$request->cumin,$request->cumax,$request->znmin,$request->znmax,
                                          $request->snmin,$request->snmax,$request->pbmin,$request->pbmax,$request->nimin,$request->nimax,
                                          $request->femin,$request->femax,$request->pmin,$request->pmax,$request->almin,$request->almax,
                                          $request->mnmin,$request->mnmax,$request->bimin,$request->bimax,$request->simin,$request->simax,
                                          $request->Arsmin,$request->Arsmax,$request->smin,$request->smax,$request->density,
                                          $cu_required, $cu_per, $zn_required, $zn_per, $sn_required, $sn_per, $pb_required, $pb_per, $ni_required, $ni_per,
                                          $fe_required, $fe_per, $p_required, $p_per, $al_required, $al_per, $mn_required, $mn_per, $bi_required, $bi_per,
                                          $si_required, $si_per, $as_required, $as_per, $s_required, $s_per]);
            
            return response()->json([
                  'fail' => false,
                  'redirect_url' => url('composition')
              ]);
          }//end else
      }//end create function

      public function delete($id)//delete the record from composition
      {
          composition::destroy($id);
          return redirect('/composition');
      }//end delete function

  public function update(Request $request,$id) // for updating the record
    {
      \Artisan::call('cache:clear');

        if ($request->isMethod('get'))
            return view('compositions.form', ['composition' => composition::find($id)]);
        else {
          
           
            $cu_required = $request->cu_required === "on" ? 1 : 0;
            $zn_required = $request->zn_required === "on" ? 1 : 0;
            $sn_required = $request->sn_required === "on" ? 1 : 0;
            $pb_required = $request->pb_required === "on" ? 1 : 0;
            $ni_required = $request->ni_required === "on" ? 1 : 0;
            $fe_required = $request->fe_required === "on" ? 1 : 0;
            $p_required = $request->p_required === "on" ? 1 : 0;
            $al_required = $request->al_required === "on" ? 1 : 0;
            $mn_required = $request->mn_required === "on" ? 1 : 0;
            $bi_required = $request->bi_required === "on" ? 1 : 0;
            $si_required = $request->si_required === "on" ? 1 : 0;
            $as_required = $request->as_required === "on" ? 1 : 0;
            $s_required = $request->s_required === "on" ? 1 : 0;

         
            $cu_per = !empty($request->cu_per) && $request->cu_per > 0 ? $request->cu_per : 0;
            $zn_per = !empty($request->zn_per) && $request->zn_per > 0 ? $request->zn_per : 0;
            $sn_per = !empty($request->sn_per) && $request->sn_per > 0 ? $request->sn_per : 0;
            $pb_per = !empty($request->pb_per) && $request->pb_per > 0 ? $request->pb_per : 0;
            $ni_per = !empty($request->ni_per) && $request->ni_per > 0 ? $request->ni_per : 0;
            $fe_per = !empty($request->fe_per) && $request->fe_per > 0 ? $request->fe_per : 0;
            $p_per  = !empty($request->p_per) && $request->p_per > 0 ? $request->p_per : 0;
            $al_per = !empty($request->al_per) && $request->al_per > 0 ? $request->al_per : 0;
            $bi_per = !empty($request->bi_per) && $request->bi_per > 0 ? $request->bi_per : 0;
            $si_per = !empty($request->si_per) && $request->si_per > 0 ? $request->si_per : 0;
            $as_per = !empty($request->as_per) && $request->as_per > 0 ? $request->as_per : 0;
            $s_per  = !empty($request->s_per) && $request->s_per > 0 ? $request->s_per : 0;
            $mn_per =  !empty($request->mn_per) && $request->mn_per > 0 ? $request->mn_per : 0;

            $compositions = composition::find($id);
            $compositions->compo_name =$request->compo_name;
            $compositions->cumin = $request->cumin;
            $compositions->cumax = $request->cumax;
            $compositions->znmin = $request->znmin;
            $compositions->znmax = $request->znmax;
            $compositions->snmin =$request->snmin;
            $compositions->snmax = $request->snmax;
            $compositions->pbmin = $request->pbmin;
            $compositions->pbmax = $request->pbmax;
            $compositions->nimin = $request->nimin;
            $compositions->nimax =$request->nimax;
            $compositions->femin = $request->femin;
            $compositions->femax = $request->femax;
            $compositions->pmin = $request->pmin;
            $compositions->pmax = $request->pmax;
            $compositions->almin = $request->almin;
            $compositions->almax = $request->almax;
            $compositions->mnmin =$request->mnmin;
            $compositions->mnmax = $request->mnmax;
            $compositions->bimin = $request->bimin;
            $compositions->bimax = $request->bimax;
            $compositions->simin = $request->simin;
            $compositions->simax =$request->simax;
            $compositions->Arsmin = $request->Arsmin;
            $compositions->Arsmax = $request->Arsmax;
            $compositions->smin = $request->smin;
            $compositions->smax = $request->smax;
            $compositions->density = $request->density;

            $compositions->cu_required = $cu_required;
            $compositions->cu = $cu_per;
            $compositions->zn_required = $zn_required;
            $compositions->zn_per = $zn_per;
            $compositions->sn_required = $sn_required;
            $compositions->sn_per = $sn_per;
            $compositions->pb_required = $pb_required;
            $compositions->pb_per = $p_per;
            $compositions->ni_required = $ni_required;
            $compositions->ni_per = $ni_per;
            $compositions->fe_required = $fe_required;
            $compositions->fe_per = $fe_per;
            $compositions->p_required = $p_required;
            $compositions->p_per = $p_per;
            $compositions->al_required = $al_required;
            $compositions->al_per = $al_per;
            $compositions->mn_required = $mn_required;
            $compositions->mn_per = $mn_per;
            $compositions->bi_required = $bi_required;
            $compositions->bi_per = $bi_per;
            $compositions->si_required = $si_required;
            $compositions->si_per = $si_per;
            $compositions->Ars_required = $as_required;
            $compositions->Ars_per = $as_per;
            $compositions->s_per = $s_per;
            $compositions->s_required = $s_required;



           
            $compositions->save();
            exit;
            return response()->json([
                'fail' => false,
                'redirect_url' => url('composition')
            ]);
        }//end update function else
    }//end update function

  }//end controller
