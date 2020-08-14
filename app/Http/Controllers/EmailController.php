<?php
namespace App\Http\Controllers;

use App\Notifications\CustomEmail;
use App\User;
use Illuminate\Http\Request;
class EmailController extends Controller
{
  /* demo of how to send mail in laravel */
   public function customEmail(Request $request)
    {
        if ($request->isMethod('get'))
            return view('custom_email');
        else {
            $rules = [
                'to_email' => 'required|email',
                'subject' => 'required',
                'message' => 'required',
            ];
            $this->validate($request, $rules);
            $user = new User();
            $user->email = $request->to_email;
            $user->notify(new CustomEmail($request->subject, $request->message));
            $request->session()->put('status', true);
            return back();
        }
    }
}
