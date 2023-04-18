<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
#use App\Post;
use Illuminate\Support\Facades\Input;
use DB;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Notifications\CustomEmail;
use Illuminate\Support\Facades\Storage;
use DateTime;
use DateTimezone;
use Mail;
use Auth;
//use Request;

class cctv_footagesController extends Controller
{
   public function index(request $request)
     {
        $pending_mso = 0;
        if($request->isMethod('get'))
        {
          return view('cfootages.index', compact('pending_mso'));
        }
        else
        {
          dd($request->all());
          $input = $request->all();
          if($file = $request->file('file1')) 
          {
            echo $file; exit;  
            $name = $file->getClientOriginalName();            
            $file->move('D:\cfootages', $name);
            $input['path'] = $name;           
            $path = 'D:/cfootages/'.$name ;
            DB::insert('insert into cctv_footages (footage_path)
                values(?)',[$path]);

          }



        return back()->with('success', 'Video uploaded successfully.');



        }

    }



}










?>
