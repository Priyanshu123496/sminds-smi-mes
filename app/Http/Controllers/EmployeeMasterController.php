<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;
use DB;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Notifications\CustomEmail;
use DateTime;
use DateTimezone;
use MAIL;
use Auth;



class EmployeeMasterController  extends Controller
{
    public function index(request $request )
    {
        $pending_mso = 0;
        $empname = $emplrole = '';

        $employees_data = DB::table('employee')
        ->orderBy('emp_name', 'asc')
        ->paginate(8);
                  

        $employees_search_data = DB::table('employee')
                            ->get();

        $employees_role_data = DB::table('employee_roles')
                            ->get();
                      

                           
        
        if($request->isMethod('get'))
            {       
                return view('employee.ajax', compact('pending_mso', 'employees_data' , 'empname' , 'employees_search_data' , 'employees_role_data' , 'emplrole'));
            }
        else{
                //dd($request);
                if($request->submit == 'Display')
                {
                    $employees_data = DB::table('employee');
                    $empname        = $request->searchempname;
                    $emplrole       = $request->searchemprole;

                    if($request->searchempname != '')
                    {
                        $employees_data->where('emp_name','like','%'.$request->searchempname.'%');
                    }
                    if($request->searchemprole != '')
                    {
                        $employees_data->where('emp_role','like','%'.$emplrole.'%');
                    }
                    $employees_data = $employees_data->orderBy('emp_name','asc');               
                    $employees_data = $employees_data->paginate(8);

                    return view('employee.ajax', compact('pending_mso', 'employees_data' , 'empname' , 'employees_search_data' ,'employees_role_data' , 'emplrole'));
                }
            }        
    }
    //=========================================================================================================================================

    public function create(request $request )
    {
        if($request->isMethod('get'))
        {
               $pending_mso = 0;                  
               
               $employees_data = DB::table('employee')
                                ->get();
               $employees_role_data = DB::table('employee_roles')
                                ->get();             


               return view('employee.create', compact('pending_mso' , 'employees_data' , 'employees_role_data'));

        }
   else
        {
         
            $emp_name = $request->emp_name;
            $emp_role = $request->emp_role;

            DB::insert('insert into employee(emp_name , emp_role ) values(?,?)',
            [$emp_name , $emp_role]);
       
            return response()->json([
                'fail' => false,
                'redirect_url' => url('/employee')   // added by anjali Omkar:24/02/2022 :jira SMI96 :ends here 
            ]);

        }

    }

    
    //=========================================================================================================================================


    public function update(Request $request ,$id )
    {
        if($request->isMethod('get'))
        {
               $pending_mso = 0;                  
               
               $employees_data = DB::table('employee')
                                ->get();
               $employees_role_data = DB::table('employee_roles')
                                ->get();      
                                
               $emp_data =  DB::table('employee')
                            ->where('id', $id)
                            ->get();       


               return view('employee.update', compact('pending_mso' , 'employees_data' , 'employees_role_data' , 'emp_data'));

        }
        else
        {
            $emp_name = $request->emp_name;
            $emp_role = $request->emp_role;
            
            DB::table('employee')
            ->where('id', $id)
            ->update([
                  'emp_name' => $emp_name , 'emp_role' => $emp_role 
                 ]);

                 return response()->json([
                    'fail' => false,
                    'redirect_url' => url('/employee')   // added by anjali Omkar:24/02/2022 :jira SMI96 :ends here 
                ]);
        }
    }
    
    //=========================================================================================================================================

    public function delete($id)
    {
        DB::table('employee')->where('id','=',$id)->delete();
        return redirect()->route('employee.index')
        ->with('flash_message',
         'Employee successfully deleted.');
        
    }   
}

?>