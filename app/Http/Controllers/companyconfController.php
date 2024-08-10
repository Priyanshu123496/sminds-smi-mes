<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;
use DB;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\sales_order;
use App\main_sales_order;
use App\work_order;
use DateTime;
use Auth;
use Mail;
use Redirect;

class companyconfController extends Controller {

    public function index(Request $request)//add new reocrd
    {
        if ($request->isMethod('get'))
        {
            $pending_mso = 0;
            $data =  DB::table('company_conf') 
                     ->take(1)
                     ->get();
            if(count($data) <= 0)
            {
                $data = '';
            }

            return view('companyconf.index',compact('pending_mso' ,'data'));
        }    
        else
        {
            //dd($request);
            $so_dispatch_limit = $request->so_dispatch_limit; 
            $data =  DB::table('company_conf') 
            ->take(1)
            ->get(); 

            $name              = $request->name;
            $address           = $request->address;
            $email_id1         = $request->email_id1;
            $email_id2         = $request->email_id2; 

            $pincode            = $request->pincode;
            $GST_no            = $request->GST_no;
           
            
            $contact_person_name1    = $request->contact_person_name1;
            $contact_person1_contact = $request->contact_person1_contact;

            $melting_casting_fabrication = $request->melting_casting_fabrication;
            $annealing_fabrication = $request->annealing_fabrication;
            $draw_fabrication = $request->draw_fabrication;
            $rolling_fabrication = $request->rolling_fabrication;

         
           


            if(count($data) > 0)
            {
            DB::table('company_conf')                
                ->update([
                        'name' => $name ,
                        'address' => $address ,
                        'email_id1' => $email_id1 ,
                      
                    
                        'pincode' => $pincode,
                        'GST_no' => $GST_no,

                        'contact_person_name1' => $contact_person_name1,
                        'contact_person1_contact' => $contact_person1_contact,

                        'melting_casting_fabrication' =>  $melting_casting_fabrication,
                        'annealing_fabrication' =>  $annealing_fabrication,
                        'draw_fabrication' => $draw_fabrication,
                        'rolling_fabrication' => $rolling_fabrication
                        

                        ]);
            }
            else
            {
                
                DB::insert('insert into company_conf (melting_casting_fabrication , annealing_fabrication , draw_fabrication , rolling_fabrication , name , address , email_id1 ,  GST_no, pincode ,  contact_person_name1 , contact_person1_contact )
                values(?,?,?,?,?,?,?,?,?,?,?)',[$melting_casting_fabrication, $annealing_fabrication, $draw_fabrication, $rolling_fabrication , $name , $address , $email_id1 ,  $GST_no , $pincode ,  $contact_person_name1 , $contact_person1_contact ]);


            }            

                        $pending_mso = 0;
                        $data =  DB::table('company_conf') 
                                 ->take(1)
                                 ->get();        
                 echo '<script>alert("Record updated successfully");</script>';                    
            return view('companyconf.index',compact('pending_mso' ,'data'));      

        }
    }    
    

}