<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;
use Illuminate\Support\Facades\Redirect;
use DB;
use Mail;
use App\Http\Requests;
use App\invoice_det;
use App\Http\Controllers\Controller;
use PDF;
use Dompdf\Dompdf;
use iio\libmergepdf\Merger;
use Symfony\Component\Finder\Finder;
use Response;
use Auth;

/*
        This controller is created for three pages like:
                    - for invoice generating
                    - for bundle selection

        the functionality of this page are:

        - generating invoice  pdf
        - generating packing list
        - generating tc

      Developer :1) Jagruti Gohel

@copyright of Super Metal Indurstries

*/
class ringhooterbtnController extends Controller
{
  //==============================================================================================


  public function index(Request $request)
    {
        $pending_mso = 0;

        //dd($request);

        //if ($request->isMethod('get'))
         {
 
          $localMachineUrl  = "http://www.smirp.dyndns.org:81/ring_hooter.php";
         
          // Initialize cURL session
         $curl = curl_init();
 
          curl_setopt_array($curl, [
             CURLOPT_URL => $localMachineUrl,
             CURLOPT_RETURNTRANSFER => true, // Return the response as a string
 
         ]);
 
         $output = curl_exec($curl);
 
        // print_r($output); exit;
 
         if ((int)$output == 0)
              {
                    //      // cURL error occurred
                    //      $error = curl_error($curl);
                    //  echo "cURL Error: $error\n";
                    echo"<script>
                    alert ('हूटर सेट हो गया है|' );
                    window.location.replace('/sales_order');
                  </script>";
                 }
           else
                 {
                    echo"<script>
                    alert ('हूटर सेट हो गया है|' );
                    window.location.replace('/sales_order');
                  </script>";
                }
 
        }
    }


}

?>