<?php

namespace App\Http\Controllers\Auth;

use App\User;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Http\Request;
use App\Http\Requests;
use DB;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('web');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $request
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $request)
    {
        return Validator::make($request, [
            'name' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $request
     * @return \App\User
     */
    protected function create(Request $request)
    {
       $user_types_data = DB::table('user_access')
	       ->get();

      $user_data = DB::table('users')
                  ->get();
      $user_max_id = DB::table('users')
                  ->max('id');
                   //print_r($user_max_id);
      $sundry_debtor_data = DB::table('sundry_debtors')
                          ->orderBy('id')
                          ->get();
      if ($request->isMethod('get'))
          return view('users.form',compact('user_data','sundry_debtor_data' ,'user_types_data'  ));
      else
      {


        $User = new User();
        $User->id = $user_max_id + 1;
	$User->name = $request->name;
	$User->username = $request->name;
        $User->email = $request->email;
        $User->password = Hash::make($request->password);
        $User->type = $request->type;
        $User->company_name = $request->partyid;
        $User->save();


        if($request->type == 'customer')
        {
          DB::insert('insert into customerlogin (users_tbl_id,companyname,name,email,password)
                                                            values(?,?,?,?,?)',[($user_max_id + 1),$request->partyid,$request->name,$request->email,$request->password]);
        }

      }
    }

    public function index(Request $request)
    {
      $users = DB::table('users')
              ->leftjoin('sundry_debtors', 'sundry_debtors.id', '=', 'users.company_name')
              ->select('users.*', 'sundry_debtors.party_name');
      $name = $request->searchname;
      $email = $request->searchemail;
      $type = $request->searchtype;
      $cname = $request->searchcname;
       if($request->searchname != '')
       {
         $users->where('name','like','%'.$request->searchname.'%');
       }
       if($request->searchemail != '')
       {
         $users->where('email',$request->searchemail);
       }
       if($request->searchtype != '')
       {
         $users->where('type',$request->searchtype);
       }
       if($request->searchcname!= '')
       {
         $users->where('company_name',$request->searchcname);
       }
       $users = $users->paginate(4);
       $user_data = DB::table('users')
                    ->get();

                  //print_r($user_data);
      $u_name = $request->searchtname;
      $sundry_debtor_data = DB::table('sundry_debtors')                          
                          ->orderBy('id')
                          ->get();

      return view('users.ajax',compact('users','sundry_debtor_data','cname','email','name','type','user_data','u_name'));
    }

    public function delete($id)//delete records
    {
        User::destroy($id);
        DB::table('customerlogin')
          ->where('users_tbl_id',$id)
          ->delete();
        return response()->json([
            'fail' => false,
            'redirect_url' => url('user')
        ]);
    }

    public function update(Request $request, $id)//update records
    {
      $user_types_data = DB::table('user_access')
		     ->get();

      $user_data = DB::table('users')                  
                  ->get();
                  
      $sundry_debtor_data = DB::table('sundry_debtors')
                        ->orderBy('id')
                         ->get();
      $party_qry_txt = "SELECT party_name FROM sundry_debtors WHERE id = (SELECT company_name FROM users WHERE id = ".$id.")";                 
      $party_qry =  DB::select(DB::raw($party_qry_txt)); 
      $fetched_party_name = $party_qry[0]->party_name; 
                  
      if ($request->isMethod('get'))
          return view('users.form',compact('fetched_party_name','sundry_debtor_data','user_data','user_types_data' ),['user' =>User::find($id)]);
      else {
          $User = User::find($id);
          $User->name = $request->name;
	  $User->email = $request->email;
	  $User->username = $request->name;
	   $old_password = $User->password;
          if($old_password == $request->password)
          {
            $User->password = $request->password;
          }
          else
          {
            $User->password = Hash::make($request->password);
          }
          //     $User->password = Hash::make($request->password);
          $User->type = $request->type;
          $User->company_name = $request->partyid;
          $User->save();
        //  print_r($sundry_debtor_data);
        /*  for($i= 0;$i < count($sundry_debtor_data); $i++)
          {
            if($sundry_debtor_data[$i]->id == $request->partyid)
            {
               $party_flag = 1;
               break;
            }
            else
            {
             $party_flag = 0;
            }
          }
           if($party_flag == 0 && $request->companyname != '')
          {
           return redirect()->back()->with('alert', 'Deleted!');
          }
	   else */ 
          {
            $User->save();
            DB::table('customerlogin')
              ->where('users_tbl_id',$id)
              ->update([
                      'companyname' => $request->partyid,
		      'name'=>$request->name,
                      'email' => $request->email,
                      'password'=>$request->password
              ]);
            return response()->json([
                'fail' => false,
                'redirect_url' => url('user')
            ]);
          }

      }
  }
}
