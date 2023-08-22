<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use DB;
use Session;
use Redirect;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\lead_module;
use Mail;
use Auth;
/*
        This controller is created for displaying the all lead records
        the functionality of this page are:
        -Create item record
        -Edit or  delete the item records
        -also we can serarch any field wise records


      Developer :1) Jagruti Gohel


@copyright of Super Metal Indurstries

*/
class lead_ModuleController extends Controller {
  public function index(Request $request)
      {
        \Artisan::call('cache:clear');
        $lead_modules= DB::table('lead_modules')
                     ->where('status','!=','junk lead')
                     ->where('status','!=','converted lead')
                     ->paginate(8);
         $full_lead_modules = DB::table('lead_modules')
                      ->where('status','!=','junk lead')
                      ->where('status','!=','converted lead')
                      ->get();
        $full_product = DB::table('lead_modules')
                     ->where('status','!=','junk lead')
                     ->where('status','!=','converted lead')
                     ->groupBy('product')
                     ->get();
       $full_source = DB::table('lead_modules')
                    ->where('status','!=','junk lead')
                    ->where('status','!=','converted lead')
                    ->groupBy('source')
                    ->get();
           //Ending Searching code
          // echo "<script>alert('$request->submit')</script>";
        /*  $user_party = DB::table('users')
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
        /*  if ($request->ajax())
              return view('lead_modules.index', compact('lead_modules','access_pages','sub_type'));//display all records which are not junk lead or converted lead
          else
          */
          if($request->isMethod('get'))
          {
            $date = $person = $company = $email = $product = $source = $status = $assignperson = '';
              return view('lead_modules.ajax', compact('lead_modules','full_lead_modules','full_source','full_product' , 'date' ,'person' , 'company' ,'email' , 'product' , 'source', 'status' , 'assignperson' ));
          }
          else
          {
            
            $lead_modules= DB::table('lead_modules')
                         ->where('status','!=','junk lead')
                         ->where('status','!=','converted lead');
                         $date = $request->searchdate;
                         $person = $request->searchpname;
                         $company = $request->searchcname;
                         $email = $request->searchemail;
                         $product = $request->searchpro;
                         $source = $request->searchsou;
                         $status = $request->searchsta;
                         $assignperson = $request->searchassign;
            if($request->submit == 'Display')
            {
              if($request->searchdate != '')
              {
                $lead_modules->where('Date', 'like', '%' . $request->searchdate . '%');
              }
              if($request->searchpname != '')
              {
                $lead_modules->where('person_name', 'like', '%' . $request->searchpname . '%');
              }
              if($request->searchcname != '')
              {
                $lead_modules->where('company_name', 'like', '%' . $request->searchcname . '%');
              }
              if($request->searchemail != '')
              {
                $lead_modules->where('email_id', 'like', '%' . $request->searchemail . '%');
              }

              if($request->searchpro != '')
              {
                $lead_modules->where('product', 'like', '%' . $request->searchpro . '%');
                $lead_modules->whereOr('otherproduct', 'like', '%' . $request->searchpro . '%');
              }
              if($request->searchsou != '')
              {
                $lead_modules->where('source', 'like', '%' . $request->searchsou . '%');
                $lead_modules->whereOr('othersource', 'like', '%' . $request->searchsou . '%');
              }
              if($request->searchsta != '')
              {
                $lead_modules->where('status', 'like', '%' . $request->searchsta . '%');
              }
              if($request->searchassign != '')
              {
                $lead_modules->where('assign', 'like', '%' . $request->searchassign . '%');
              }
              $lead_modules = $lead_modules->paginate(8);
             return view('lead_modules.ajax', compact('date','person','company','email','product','source','status','assignperson','lead_modules','full_lead_modules','full_source','full_product'));
            }



            if($request->submit == 'Clear selection')
            {
            /*  $date = "";
              $person = "";
              $company = "";
              $email = "";
              $product = "";
              $source = "";
              $status = "";
              $assignperson = "";*/
              echo "<script>
                             window.location.replace('/lead_module');
                   </script>";
            }
          }



      }

        public function create(Request $request)//function for creating lead
        {
          if ($request->isMethod('get'))
              return view('lead_modules.form');
          else {
            /*
              on submit insert the record in lead_modules table
*/
              $lead_modules = new lead_module();
              $lead_modules->Date = $request->Date;
              $lead_modules->person_name = $request->person_name;
              $lead_modules->company_name = $request->company_name;
              $lead_modules->ph_no = $request->ph_no;
              $lead_modules->email_id = $request->email_id;
              $lead_modules->address = $request->address;
              $lead_modules->product = $request->product;
              $lead_modules->source = $request->source;
              if($request->product == 'no')
              {
                $lead_modules->otherproduct = $request->otherproduct;
              }
              $lead_modules->source = $request->source;
              if($request->source == 'no')
              {
                $lead_modules->othersource = $request->othersource;
              }
              $lead_modules->status = $request->status;
              $lead_modules->assign = $request->assign;
              $lead_modules->save();
              return response()->json([
                  'fail' => false,
                  'redirect_url' => url('lead_module')
              ]);
          }
      }

      public function delete($id)// delete the record
      {
          lead_module::destroy($id);
          //return redirect('/lead_module');
      }

      public function update(Request $request, $id) // update the record
    {
        if ($request->isMethod('get'))
            return view('lead_modules.form', ['lead_module' => lead_module::find($id)]);
        else {
/*
         $this->validate($request,[
              'person_name' => 'required',
              'email_id'=>'required|email_id',
              'company_name' => 'required',
              'ph_no' => 'required|regex:/(01)[0-9]{9}/',
          ]);

*/
            $lead_modules = lead_module::find($id);
            $lead_modules->Date = $request->Date;
            $lead_modules->person_name = $request->person_name;
            $lead_modules->company_name = $request->company_name;
            $lead_modules->ph_no = $request->ph_no;
            $lead_modules->email_id = $request->email_id;
            $lead_modules->address = $request->address;
            $lead_modules->product = $request->product;
            if($request->product == 'no')
            {
              $lead_modules->otherproduct = $request->otherproduct;
            }
            $lead_modules->source = $request->source;
            if($request->source == 'no')
            {
              $lead_modules->othersource = $request->othersource;
            }
            $lead_modules->status = $request->status;
            $lead_modules->assign = $request->assign;
            $lead_modules->save();
            return response()->json([
                'fail' => false,
                'redirect_url' => url('lead_module')
            ]);
        }
    }

    public function email(Request $request) // send email on email id link click
     {
         if ($request->isMethod('get'))
             return view('lead_modules.custom_email');
         else {

               if($request->to_email == "")
               {
                 echo "<script>alert('Please Enter Email Id ')
                                window.location.replace('/lead_module');
                      </script>";
               }
               if (!filter_var($request->to_email, FILTER_VALIDATE_EMAIL))
               {
                 echo "<script>alert('Please Enter Valid Email Id ')
                                window.location.replace('/lead_module');
                      </script>";
               }
             $data=array(
               'to_email'=>$request->to_email,
               'messages'=>$request->message,
               'subject'=>$request->subject,
               'a_file'=>$request->a_file
             );

             Mail::send('lead_modules.msg_body',$data,function($message) use ($data)
             {
               //var_dump($message);
               $message->to($data['to_email']);
               $message->subject($data['subject']);
               //$message->from('crmteam.smi@gmail.com');
               $message->from('info@supermetalind.com');
               $message->attach($data['a_file']->getRealPath(),array(
                 'as'=>'Attachment' . $data['a_file']->getClientOriginalExtension())
               );

             });

             return redirect::to('/lead_module');
         }
     }
  }
