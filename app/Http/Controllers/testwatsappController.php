<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
//use DB;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\transporter_details;
use Auth;
use Twilio\Rest\Client;
#require_once 'C:/xampp/htdocs/laraSMI_APP/vendor/autoload.php';
/*
        This controller is created for displaying the all transporter_details
        the functionality of this page are:
        -add new transporter_details
        -Edit or  delete the transporter_details
        -also we can serarch any field wise records


      Developer :1) Jagruti Gohel


@copyright of Super Metal Indurstries

*/
class testwatsappController extends Controller {

    public function index(Request $request)
    {
        
       
        // Your Account SID and Auth Token from console.twilio.com
       $sid = getenv("TWILIO_SID") ;//"ACXXXXXX";
       
        $token = getenv("TWILIO_TOKEN");
       
        //$client = new Client($sid, $token);
      

        $myphone = getenv("TWILIO_PHONE");
    
        
        // Use the Client to make requests to the Twilio REST API
        /* $client->messages->create(
            // The number you'd like to send the message to
            '+919421233256',
            [
                // A Twilio phone number you purchased at https://console.twilio.com
                'from' => $myphone ,
                // The body of the text message you'd like to send
                'body' => "Hello Sir, This is Anjali .Sending Test message from test!"
            ]
        );  */

       // https://www.twilio.com/console/sms/whatsapp/sandbox

         $twilio = new Client($sid, $token);

        // $recipient = "+919421233256";
        // $wa_from   = "+14302435076";
                        //m3yXSRbkh760JZKYAsiDmU2TuO4idowyZIL76UT1
                         
        // $body = "Hello there!";

        /*  $message = $twilio->messages
                        ->create("whatsapp:+919421233256", // to
                                [
                                    "from" => "whatsapp:+14302337441",
                                    "body" => "Hello there!"
                                ]
                        );  */
         $message = $twilio->messages 
                        ->create("whatsapp:+918866902281", // to +14155238886
                                 array( 
                                     "from" => "whatsapp:+14155238886",       
                                     "body" => "Hello, This is Anjali. Code is ready" 
                                 ) 
                        );
        
        print($message->sid); //priyanshugsupermetalind@gmail.com

       

    }


}   