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
        $request->session()->put('searchcompo', $request->has('searchcompo') ? $request->get('searchcompo') : ($request->session()->has('searchcompo') ? $request->session()->get('searchcompo') : ''));

       $compositions = new composition();

       $compositions = $compositions->where('compo_name', 'like', '%' . $request->session()->get('searchcompo') . '%')


       ->paginate(8);
      //Ending Searching code
          if ($request->ajax())
              return view('compositions.index', compact('compositions','access_pages','sub_type'));//display all records
          else
              return view('compositions.ajax', compact('compositions','access_pages','sub_type'));//display searching records
      }

      public function create(Request $request) //function for creating composition
      {
        \Artisan::call('cache:clear');
          //return redirect()->back()->with('status','Cache Cleared!');
          if ($request->isMethod('get'))
              return view('compositions.form');
          else {

            /*  on submit insert the record in composition table*/
            DB::insert('insert into compositions (compo_name,cumin,cumax,znmin,znmax,snmin,snmax,pbmin,pbmax,nimin,nimax,femin,femax,pmin,pmax,almin,almax,
            mnmin,mnmax,bimin,bimax,simin,simax,Arsmin,Arsmax,smin,smax,density)
                                          values(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
                                          [$request->compo_name,$request->cumin,$request->cumax,$request->znmin,$request->znmax,
                                          $request->snmin,$request->snmax,$request->pbmin,$request->pbmax,$request->nimin,$request->nimax,
                                          $request->femin,$request->femax,$request->pmin,$request->pmax,$request->almin,$request->almax,
                                          $request->mnmin,$request->mnmax,$request->bimin,$request->bimax,$request->simin,$request->simax,
                                          $request->Arsmin,$request->Arsmax,$request->smin,$request->smax,$request->density]);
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
          /*
          Update records
*/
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
            $compositions->save();
            return response()->json([
                'fail' => false,
                'redirect_url' => url('composition')
            ]);
        }//end update function else
    }//end update function

  }//end controller
