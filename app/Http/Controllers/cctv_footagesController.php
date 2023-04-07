<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Post;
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
          //dd($request);
          $input = $request->all();
          if($file = $request->file('file'))
          {

            $name = $file->getClientOriginalName();
            //$file->move('images', $name);
            $file->move('D:\cfootages', $name);
            $input['path'] = $name;
            Post::create($input);
            $path = 'D:/cfootages/'.$name ;


            DB::table('cctv_footages')->insert([
                 'footage_path' => $path

               ]);
          }



        //return back()->with('success', 'Video uploaded successfully.');



        }

    }



}










?>
