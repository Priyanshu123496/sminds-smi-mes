<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use DB;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Redirect;
#use App\Post;
use Illuminate\Support\Facades\Input;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;
use Auth;
use Mail;
/*
        This controller is created for keeping record of Purchase Material

      Developer :1) Jagruti Gohel


@copyright of Super Metal Indurstries

*/
class InwardController extends Controller
{
  
   public function inwardlist(Request $request)
   {
       $pending_mso   = 0;
       
       $sundry_data=DB::table('sundry_debtors')
       ->orderBy('party_name')
       ->get();

       if($request->isMethod('get'))
          { 
            $from = $to = $inv = $pname = '';

            $list_inw_data = DB::table('inw_inv')
                             ->get();

            return view('inward.inward_list', compact('pending_mso' , 'sundry_data','list_inw_data','from','to','inv','pname'));
          }
       else
          {
           
            $main  =$request->submit;
            $from  =$request->from;
            $to    =$request->to;
            $inv   =$request->invno;
            $pname =$request->p_name;

           

            //===================================================================================

            if($main == 'Display')
              {
                $list_inw_data = DB::table('inw_inv');
                  
                if ($from!= "" && $to!= "")
                {                 
                   $list_inw_data->whereBetween('date', array("$request->from","$request->to"));
                }
                else
                {
                    if ($to!="")
                    {
                      $list_inw_data->where('date', 'like', $to);
                    }
                    if ($from!="")
                    {
                      $list_inw_data->where('date', 'like', $from);
                    }
                }
                if($inv!="")
                {
                    $list_inw_data->where('inv_no',$inv);
                }
                if($pname!="")
                {
                    $list_inw_data->where('party_name',$pname);
                }
                if($from=="" && $to=="" && $inv=="" && $pname=="")
                {
                    $date=date('Y-m-d');
                    $list_inw_data->where('date', 'like',$date);
                }

                $list_inw_data = $list_inw_data->get();

                return view('inward.inward_list', compact('pending_mso' , 'sundry_data','list_inw_data','from','to','inv','pname'));
                
              }  
              //===================================================================================
                if($main == 'Email')
                  {
                    ////////////////////////////////

                    error_reporting(0);

                   $textallxml = $request->textallxml;

                   $inv_noarr =array();
                  

                   foreach ($textallxml as  $value)
                   {
                     //$inv_noarr[]= $value;
                     array_push($inv_noarr,$value);
                   }

                  // echo count($inv_noarr);

                   $buyer_data =  DB::table('sundry_debtors')
                   ->where('party_name', 'SUPER METAL INDUSTRIES')
                   ->get();

                   $AddressArray = explode(",", $buyer_data[0]->Address);

                   $Adline1 = str_replace(" ","",$AddressArray[0]); 
                   $Adline2 = str_replace(" ","",$AddressArray[1]); 
                   $Adline3 = str_replace(" ","",$AddressArray[2]); 

                   for ($i = 0; $i < count($inv_noarr); $i++)
                   {//main for starts 
                        

                        $invoice_data = DB::table('inw_inv')
                        ->where('id',$inv_noarr[$i])
                        ->get();

                        $inv       = $inv_noarr[$i] ;
                        $date      = $invoice_data[0]->date;

                        $sun_data  = DB::table('sundry_debtors')
                        ->where('party_name', $invoice_data[0]->party_name)
                        ->get();

                        $codeg    = substr($sun_data[0]->GST,0,2);
                        $distance =$sun_data[0]->distance;

                        $sun_email = DB::table('sundry_debtors')
                                ->where('party_name',$invoice_data[0]->party_name)
                                ->get();
                       $sun_email_id=$sun_email[0]->email_id;
                        

                        if (date('m') > 3) {
                          $year = date('y')."-".(date('y') +1);
                          $year_wo_hyphen = date('y').(date('y') +1);
                        }
                        else {
                          $year = (date('y')-1)."-".date('y');
                          $year_wo_hyphen = (date('y')-1).date('y');
                        }
                        //echo $year; // 2015-2016
                        $r_id = dechex($inv)."-".$year_wo_hyphen;

                        $request_xml='<ENVELOPE>
                          <HEADER>
                            <TALLYREQUEST>Import Data</TALLYREQUEST>
                          </HEADER>
                          <BODY>
                            <IMPORTDATA>
                            <REQUESTDESC>
                            <REPORTNAME>Vouchers</REPORTNAME>
                            <STATICVARIABLES>
                            <SVCURRENTCOMPANY>Super Metal Industries(Partnership)</SVCURRENTCOMPANY>
                            </STATICVARIABLES>
                            </REQUESTDESC>
                            <REQUESTDATA>
                            <TALLYMESSAGE xmlns:UDF="TallyUDF">
                            <VOUCHER REMOTEID="16478ad1-907c-4359-829a-5ea7afaf6471-'.$r_id.'" VCHKEY="16478ad1-907c-4359-829a-5ea7afaf6471-'.$r_id.'"  VCHTYPE="Purchase -GST" ACTION="Create" OBJVIEW="Invoice Voucher View">
                            <ADDRESS.LIST TYPE="String">
                            <ADDRESS>'.$sun_data[0]->Address.'</ADDRESS>
                            <ADDRESS>'.$sun_data[0]->city.'</ADDRESS>
                            <ADDRESS>'.$sun_data[0]->state.'-'.$sun_data[0]->pincode.'</ADDRESS>
                            <ADDRESS>'.$sun_data[0]->country.'</ADDRESS>
                            </ADDRESS.LIST>
                            <BASICBUYERADDRESS.LIST TYPE="String">
                            <BASICBUYERADDRESS>'.$Adline1.'</BASICBUYERADDRESS>
                            <BASICBUYERADDRESS>'.$Adline2.'</BASICBUYERADDRESS>
                            <BASICBUYERADDRESS>'.$Adline3.'</BASICBUYERADDRESS>
                            <BASICBUYERADDRESS>E-Mail : '.$buyer_data[0]->email_id.'</BASICBUYERADDRESS>
                            </BASICBUYERADDRESS.LIST>
                            <OLDAUDITENTRYIDS.LIST TYPE="Number">
                            <OLDAUDITENTRYIDS>-1</OLDAUDITENTRYIDS>
                            </OLDAUDITENTRYIDS.LIST>
                            <DATE>'.date('Ymd',strtotime($date)).'</DATE>
                            <REFERENCEDATE>'.date('Ymd',strtotime($date)).'</REFERENCEDATE>
                            <GUID>16478ad1-907c-4359-829a-5ea7afaf6471-'.$r_id.'</GUID>                           
                            <STATENAME>'.$sun_data[0]->state.'</STATENAME>
                            <COUNTRYOFRESIDENCE>'.$sun_data[0]->country.'</COUNTRYOFRESIDENCE>
                            <PARTYGSTIN>'.$sun_data[0]->GST.'</PARTYGSTIN>
                            <CLASSNAME>Default Voucher Class</CLASSNAME>
                            <PARTYNAME>'.$sun_data[0]->party_name.'</PARTYNAME>
                            <VOUCHERTYPENAME>Purchase -GST</VOUCHERTYPENAME>
                            <REFERENCE>'.$inv.'</REFERENCE>
                            <VOUCHERNUMBER>'.$inv.'</VOUCHERNUMBER>
                            <VOUCHERNUMBER>'.$inv.'</VOUCHERNUMBER>
                            <PARTYLEDGERNAME>'.$sun_data[0]->party_name.'</PARTYLEDGERNAME>
                            <BASICBASEPARTYNAME>'.$sun_data[0]->party_name.'</BASICBASEPARTYNAME>
                            <CSTFORMISSUETYPE/>
                            <CSTFORMRECVTYPE/>
                            <PERSISTEDVIEW>Invoice Voucher View</PERSISTEDVIEW>
                            <PLACEOFSUPPLY>'.$sun_data[0]->state.'</PLACEOFSUPPLY>
                            <CONSIGNEEGSTIN>'.$sun_data[0]->GST.'</CONSIGNEEGSTIN>
                            <BASICBUYERNAME>'.$sun_data[0]->party_name.'</BASICBUYERNAME>
                            <BASICDATETIMEOFINVOICE>'.date('d-M-Y',strtotime($invoice_data[0]->created_at)).' at '.date('H:i', strtotime($invoice_data[0]->created_at)).'</BASICDATETIMEOFINVOICE>
                            <BASICDATETIMEOFREMOVAL>'.date('d-M-Y',strtotime($date)).' at '.date('H:i', strtotime($invoice_data[0]->created_at)).'</BASICDATETIMEOFREMOVAL>
                            <VCHGSTCLASS/>
                            <CONSIGNEEPINNUMBER>'.$sun_data[0]->pincode.'</CONSIGNEEPINNUMBER>
                            <CONSIGNEESTATENAME>'.$sun_data[0]->state.'</CONSIGNEESTATENAME>
                            <DIFFACTUALQTY>No</DIFFACTUALQTY>
                            <ISMSTFROMSYNC>No</ISMSTFROMSYNC>
                            <ASORIGINAL>No</ASORIGINAL>
                            <AUDITED>No</AUDITED>
                            <FORJOBCOSTING>No</FORJOBCOSTING>
                            <ISOPTIONAL>No</ISOPTIONAL>
                            <EFFECTIVEDATE>'.date('Ymd',strtotime($date)).'</EFFECTIVEDATE>
                            <USEFOREXCISE>No</USEFOREXCISE>
                            <ISFORJOBWORKIN>No</ISFORJOBWORKIN>
                            <ALLOWCONSUMPTION>No</ALLOWCONSUMPTION>
                            <USEFORINTEREST>No</USEFORINTEREST>
                            <USEFORGAINLOSS>No</USEFORGAINLOSS>
                            <USEFORGODOWNTRANSFER>No</USEFORGODOWNTRANSFER>
                            <USEFORCOMPOUND>No</USEFORCOMPOUND>
                            <USEFORSERVICETAX>No</USEFORSERVICETAX>
                            <ISEXCISEVOUCHER>No</ISEXCISEVOUCHER>
                            <EXCISETAXOVERRIDE>No</EXCISETAXOVERRIDE>
                            <USEFORTAXUNITTRANSFER>No</USEFORTAXUNITTRANSFER>
                            <IGNOREPOSVALIDATION>No</IGNOREPOSVALIDATION>
                            <EXCISEOPENING>No</EXCISEOPENING>
                            <USEFORFINALPRODUCTION>No</USEFORFINALPRODUCTION>
                            <ISTDSOVERRIDDEN>No</ISTDSOVERRIDDEN>
                            <ISTCSOVERRIDDEN>No</ISTCSOVERRIDDEN>
                            <ISTDSTCSCASHVCH>No</ISTDSTCSCASHVCH>
                            <INCLUDEADVPYMTVCH>No</INCLUDEADVPYMTVCH>
                            <ISSUBWORKSCONTRACT>No</ISSUBWORKSCONTRACT>
                            <ISVATOVERRIDDEN>No</ISVATOVERRIDDEN>
                            <IGNOREORIGVCHDATE>No</IGNOREORIGVCHDATE>
                            <ISVATPAIDATCUSTOMS>No</ISVATPAIDATCUSTOMS>
                            <ISDECLAREDTOCUSTOMS>No</ISDECLAREDTOCUSTOMS>
                            <ISSERVICETAXOVERRIDDEN>No</ISSERVICETAXOVERRIDDEN>
                            <ISISDVOUCHER>No</ISISDVOUCHER>
                            <ISEXCISEOVERRIDDEN>No</ISEXCISEOVERRIDDEN>
                            <ISEXCISESUPPLYVCH>No</ISEXCISESUPPLYVCH>
                            <ISGSTOVERRIDDEN>No</ISGSTOVERRIDDEN>
                            <GSTNOTEXPORTED>No</GSTNOTEXPORTED>
                            <IGNOREGSTINVALIDATION>No</IGNOREGSTINVALIDATION>
                            <ISVATPRINCIPALACCOUNT>No</ISVATPRINCIPALACCOUNT>
                            <ISBOENOTAPPLICABLE>No</ISBOENOTAPPLICABLE>
                            <ISSHIPPINGWITHINSTATE>No</ISSHIPPINGWITHINSTATE>
                            <ISOVERSEASTOURISTTRANS>No</ISOVERSEASTOURISTTRANS>
                            <ISDESIGNATEDZONEPARTY>No</ISDESIGNATEDZONEPARTY>
                            <ISCANCELLED>No</ISCANCELLED>
                            <HASCASHFLOW>No</HASCASHFLOW>
                            <ISPOSTDATED>No</ISPOSTDATED>
                            <USETRACKINGNUMBER>No</USETRACKINGNUMBER>
                            <ISINVOICE>Yes</ISINVOICE>
                            <MFGJOURNAL>No</MFGJOURNAL>
                            <HASDISCOUNTS>No</HASDISCOUNTS>
                            <ASPAYSLIP>No</ASPAYSLIP>
                            <ISCOSTCENTRE>No</ISCOSTCENTRE>
                            <ISSTXNONREALIZEDVCH>No</ISSTXNONREALIZEDVCH>
                            <ISEXCISEMANUFACTURERON>Yes</ISEXCISEMANUFACTURERON>
                            <ISBLANKCHEQUE>No</ISBLANKCHEQUE>
                            <ISVOID>No</ISVOID>
                            <ISONHOLD>No</ISONHOLD>
                            <ORDERLINESTATUS>No</ORDERLINESTATUS>
                            <VATISAGNSTCANCSALES>No</VATISAGNSTCANCSALES>
                            <VATISPURCEXEMPTED>No</VATISPURCEXEMPTED>
                            <ISVATRESTAXINVOICE>No</ISVATRESTAXINVOICE>
                            <VATISASSESABLECALCVCH>No</VATISASSESABLECALCVCH>
                            <ISVATDUTYPAID>Yes</ISVATDUTYPAID>
                            <ISDELIVERYSAMEASCONSIGNEE>No</ISDELIVERYSAMEASCONSIGNEE>
                            <ISDISPATCHSAMEASCONSIGNOR>No</ISDISPATCHSAMEASCONSIGNOR>
                            <ISDELETED>No</ISDELETED>
                            <CHANGEVCHMODE>No</CHANGEVCHMODE>
                            <ALTERID> 57956</ALTERID>
                            <MASTERID> 27641</MASTERID>
                            <VOUCHERKEY>192109592182824</VOUCHERKEY>
                            <LEDGERENTRIES.LIST>
                            <OLDAUDITENTRYIDS.LIST TYPE="Number">
                              <OLDAUDITENTRYIDS>-1</OLDAUDITENTRYIDS>
                            </OLDAUDITENTRYIDS.LIST>
                            <LEDGERNAME>'.$sun_data[0]->party_name.'</LEDGERNAME>
                            <GSTCLASS/>
                            <ISDEEMEDPOSITIVE>Yes</ISDEEMEDPOSITIVE>
                            <LEDGERFROMITEM>No</LEDGERFROMITEM>
                            <REMOVEZEROENTRIES>No</REMOVEZEROENTRIES>
                            <ISPARTYLEDGER>Yes</ISPARTYLEDGER>
                            <ISLASTDEEMEDPOSITIVE>Yes</ISLASTDEEMEDPOSITIVE>
                            <ISCAPVATTAXALTERED>No</ISCAPVATTAXALTERED>
                            <ISCAPVATNOTCLAIMED>No</ISCAPVATNOTCLAIMED>
                            <AMOUNT>'.$invoice_data[0]->final_amount.'</AMOUNT>
                            </LEDGERENTRIES.LIST>
                            
                            ';

                            if($codeg == 24)
                               {
                                  $request_xml.='<LEDGERENTRIES.LIST>
                                  <OLDAUDITENTRYIDS.LIST TYPE="Number">
                                  <OLDAUDITENTRYIDS>-1</OLDAUDITENTRYIDS>
                                  </OLDAUDITENTRYIDS.LIST>
                                  <ROUNDTYPE>Normal Rounding</ROUNDTYPE>
                                  <LEDGERNAME>CGST</LEDGERNAME>
                                  <METHODTYPE>GST</METHODTYPE>
                                  <GSTCLASS/>
                                  <ISDEEMEDPOSITIVE>Yes</ISDEEMEDPOSITIVE>
                                  <LEDGERFROMITEM>No</LEDGERFROMITEM>
                                  <REMOVEZEROENTRIES>Yes</REMOVEZEROENTRIES>
                                  <ISPARTYLEDGER>No</ISPARTYLEDGER>
                                  <ISLASTDEEMEDPOSITIVE>Yes</ISLASTDEEMEDPOSITIVE>
                                  <ISCAPVATTAXALTERED>No</ISCAPVATTAXALTERED>
                                  <ISCAPVATNOTCLAIMED>No</ISCAPVATNOTCLAIMED>
                                  <ROUNDLIMIT> 1</ROUNDLIMIT>
                                  <AMOUNT>'.$invoice_data[0]->CGSTamt.'</AMOUNT>
                                  <VATEXPAMOUNT>'.$invoice_data[0]->CGSTamt.'</VATEXPAMOUNT>
                                  </LEDGERENTRIES.LIST>
                                  <LEDGERENTRIES.LIST>
                                  <OLDAUDITENTRYIDS.LIST TYPE="Number">
                                  <OLDAUDITENTRYIDS>-1</OLDAUDITENTRYIDS>
                                 </OLDAUDITENTRYIDS.LIST>
                                 <ROUNDTYPE>Normal Rounding</ROUNDTYPE>
                                 <LEDGERNAME>SGST</LEDGERNAME>
                                 <METHODTYPE>GST</METHODTYPE>
                                 <GSTCLASS/>
                                 <ISDEEMEDPOSITIVE>Yes</ISDEEMEDPOSITIVE>
                                 <LEDGERFROMITEM>No</LEDGERFROMITEM>
                                 <REMOVEZEROENTRIES>Yes</REMOVEZEROENTRIES>
                                 <ISPARTYLEDGER>No</ISPARTYLEDGER>
                                 <ISLASTDEEMEDPOSITIVE>Yes</ISLASTDEEMEDPOSITIVE>
                                 <ISCAPVATTAXALTERED>No</ISCAPVATTAXALTERED>
                                 <ISCAPVATNOTCLAIMED>No</ISCAPVATNOTCLAIMED>
                                 <ROUNDLIMIT> 1</ROUNDLIMIT>
                                 <AMOUNT>'.$invoice_data[0]->SGSTamt.'</AMOUNT>
                                 <VATEXPAMOUNT>'.$invoice_data[0]->SGSTamt.'</VATEXPAMOUNT>
                                 </LEDGERENTRIES.LIST>';
                               }
                            else
                               {
                                $request_xml.='<LEDGERENTRIES.LIST>
                                <OLDAUDITENTRYIDS.LIST TYPE="Number">
                                <OLDAUDITENTRYIDS>-1</OLDAUDITENTRYIDS>
                                </OLDAUDITENTRYIDS.LIST>
                                <ROUNDTYPE>Normal Rounding</ROUNDTYPE>
                                <LEDGERNAME>IGST</LEDGERNAME>
                                <METHODTYPE>GST</METHODTYPE>
                                <GSTCLASS/>
                                <ISDEEMEDPOSITIVE>Yes</ISDEEMEDPOSITIVE>
                                <LEDGERFROMITEM>No</LEDGERFROMITEM>
                                <REMOVEZEROENTRIES>Yes</REMOVEZEROENTRIES>
                                <ISPARTYLEDGER>No</ISPARTYLEDGER>
                                <ISLASTDEEMEDPOSITIVE>Yes</ISLASTDEEMEDPOSITIVE>
                                <ISCAPVATTAXALTERED>No</ISCAPVATTAXALTERED>
                                <ISCAPVATNOTCLAIMED>No</ISCAPVATNOTCLAIMED>
                                <ROUNDLIMIT> 1</ROUNDLIMIT>
                                <AMOUNT>'.$invoice_data[0]->IGSTamt.'</AMOUNT>
                                <VATEXPAMOUNT>'.$invoice_data[0]->IGSTamt.'</VATEXPAMOUNT>
                                </LEDGERENTRIES.LIST>';
                               }   

                               $count                   = count(explode('|', $invoice_data[0]->purchase_order_id));
                               $purchase_order_id_array = explode('|',$invoice_data[0]->purchase_order_id);
                               $inw_inv_rate_array      = explode('|',$invoice_data[0]->inw_inv_rate);
                               $sub_total_array         = explode('|',$invoice_data[0]->sub_total);
                               $party_net_wt_array      = explode('|',$invoice_data[0]->party_net_wt);

                               for($i = 0 ; $i < $count ; $i++)
                               {
                                 $po_data =  DB::table('purchase_orders')
                                ->where('id', $purchase_order_id_array[$i])
                                ->get();

                                $request_xml.="<ALLINVENTORYENTRIES.LIST><STOCKITEMNAME>".$po_data[0]->item."</STOCKITEMNAME>";
                                $request_xml.='<ISDEEMEDPOSITIVE>Yes</ISDEEMEDPOSITIVE>
                                <ISLASTDEEMEDPOSITIVE>Yes</ISLASTDEEMEDPOSITIVE>
                                <ISAUTONEGATE>No</ISAUTONEGATE>
                                <ISCUSTOMSCLEARANCE>No</ISCUSTOMSCLEARANCE>
                                <ISTRACKCOMPONENT>No</ISTRACKCOMPONENT>
                                <ISTRACKPRODUCTION>No</ISTRACKPRODUCTION>
                                <ISPRIMARYITEM>No</ISPRIMARYITEM>
                                <ISSCRAP>No</ISSCRAP>';

                                $request_xml.='<RATE>'.$inw_inv_rate_array[$i].'/kgs</RATE>
                                <AMOUNT>-'.$sub_total_array[$i].'</AMOUNT>
                                <ACTUALQTY>'.$party_net_wt_array[$i].'kgs</ACTUALQTY>
                                <BILLEDQTY>'.$party_net_wt_array[$i].'kgs</BILLEDQTY>
                                <BATCHALLOCATIONS.LIST>
                                  <GODOWNNAME>Main Location</GODOWNNAME>
                                  <BATCHNAME>Primary Batch</BATCHNAME>
                                  <DESTINATIONGODOWNNAME>Main Location</DESTINATIONGODOWNNAME>
                                  <INDENTNO/>
                                  <ORDERNO/>
                                  <TRACKINGNUMBER/>
                                  <DYNAMICCSTISCLEARED>No</DYNAMICCSTISCLEARED>
                                  <AMOUNT>-'.$sub_total_array[$i].'</AMOUNT>
                                  <ACTUALQTY>'.$party_net_wt_array[$i].'kgs</ACTUALQTY>
                                  <BILLEDQTY>'.$party_net_wt_array[$i].'kgs</BILLEDQTY>
                                  </BATCHALLOCATIONS.LIST>
                                  <ACCOUNTINGALLOCATIONS.LIST>
                                    <OLDAUDITENTRYIDS.LIST TYPE="Number">
                                    <OLDAUDITENTRYIDS>-1</OLDAUDITENTRYIDS>
                                    </OLDAUDITENTRYIDS.LIST>
                                    <LEDGERNAME>Gst Purchase</LEDGERNAME>
                                    <CLASSRATE>100</CLASSRATE>
                                    <GSTCLASS/>
                                    <GSTOVRDNTAXABILITY>Taxable</GSTOVRDNTAXABILITY>
                                    <ISDEEMEDPOSITIVE>Yes</ISDEEMEDPOSITIVE>
                                    <LEDGERFROMITEM>No</LEDGERFROMITEM>
                                    <REMOVEZEROENTRIES>No</REMOVEZEROENTRIES>
                                    <ISPARTYLEDGER>No</ISPARTYLEDGER>
                                    <ISLASTDEEMEDPOSITIVE>Yes</ISLASTDEEMEDPOSITIVE>
                                    <ISCAPVATTAXALTERED>No</ISCAPVATTAXALTERED>
                                    <ISCAPVATNOTCLAIMED>No</ISCAPVATNOTCLAIMED>
                                    <AMOUNT>-'.$sub_total_array[$i].'</AMOUNT>
                                    <RATEDETAILS.LIST>
                                    <GSTRATEDUTYHEAD>Integrated Tax</GSTRATEDUTYHEAD>
                                    <GSTRATEVALUATIONTYPE>Based on Value</GSTRATEVALUATIONTYPE>
                                    </RATEDETAILS.LIST>
                                    <RATEDETAILS.LIST>
                                    <GSTRATEDUTYHEAD>Central Tax</GSTRATEDUTYHEAD>
                                    <GSTRATEVALUATIONTYPE>Based on Value</GSTRATEVALUATIONTYPE>
                                    </RATEDETAILS.LIST>
                                    <RATEDETAILS.LIST>
                                    <GSTRATEDUTYHEAD>State Tax</GSTRATEDUTYHEAD>
                                    <GSTRATEVALUATIONTYPE>Based on Value</GSTRATEVALUATIONTYPE>
                                    </RATEDETAILS.LIST>
                                    <RATEDETAILS.LIST>
                                    <GSTRATEDUTYHEAD>Cess</GSTRATEDUTYHEAD>
                                    <GSTRATEVALUATIONTYPE>Based on Value</GSTRATEVALUATIONTYPE>
                                    </RATEDETAILS.LIST>
                                  </ACCOUNTINGALLOCATIONS.LIST>
                                  </ALLINVENTORYENTRIES.LIST>';
                               }

                               $request_xml.=' </VOUCHER>
                               </TALLYMESSAGE>
                               <TALLYMESSAGE xmlns:UDF="TallyUDF">
                                <COMPANY>
                                 <REMOTECMPINFO.LIST MERGE="Yes">
                                  <NAME>bad210b2-d72b-4815-b664-a0beacd9d98b</NAME>
                                  <REMOTECMPNAME>Dummy SMI</REMOTECMPNAME>
                                  <REMOTECMPSTATE>Gujarat</REMOTECMPSTATE>
                                 </REMOTECMPINFO.LIST>
                                 <REMOTECMPINFO.LIST MERGE="Yes">
                                  <NAME>16478ad1-907c-4359-829a-5ea7afaf6471</NAME>
                                  <REMOTECMPNAME>Super Metal Industries(Partnership)</REMOTECMPNAME>
                                  <REMOTECMPSTATE>Gujarat</REMOTECMPSTATE>
                                 </REMOTECMPINFO.LIST>
                                </COMPANY>
                               </TALLYMESSAGE>
                               <TALLYMESSAGE xmlns:UDF="TallyUDF">
                                <COMPANY>
                                 <REMOTECMPINFO.LIST MERGE="Yes">
                                  <NAME>bad210b2-d72b-4815-b664-a0beacd9d98b</NAME>
                                  <REMOTECMPNAME>Dummy SMI</REMOTECMPNAME>
                                  <REMOTECMPSTATE>Gujarat</REMOTECMPSTATE>
                                 </REMOTECMPINFO.LIST>
                                 <REMOTECMPINFO.LIST MERGE="Yes">
                                  <NAME>16478ad1-907c-4359-829a-5ea7afaf6471</NAME>
                                  <REMOTECMPNAME>Super Metal Industries(Partnership)</REMOTECMPNAME>
                                  <REMOTECMPSTATE>Gujarat</REMOTECMPSTATE>
                                 </REMOTECMPINFO.LIST>
                                </COMPANY>
                               </TALLYMESSAGE>
                              </REQUESTDATA>
                             </IMPORTDATA>
                            </BODY>
                           </ENVELOPE>';

                           $temp_party_inv_no = $invoice_data[0]->inv_no;

                           $public_path  = public_path();
                           $file_name    = $public_path.'\Upload\xml\purchase_inv_'.$temp_party_inv_no.'.xml';

                          //$file_name    = 'C:\Users\Dell\Downloads\invoice_'.$inv.'.xml';
                          file_put_contents($file_name, $request_xml);

                          if (date('m') > 3) {
                            $year = date('y')."-".(date('y') +1);
                            $year_wo_hyphen = date('y').(date('y') +1);
                          }
                          else {
                            $year = (date('y')-1)."-".date('y');
                            $year_wo_hyphen = (date('y')-1).date('y');
                          }

                        $subject = "XML File For Purchase Invoice No "."SMI/".$temp_party_inv_no."/".$year;
                        //$headers = "From: crmteam.smi@gmail.com" . "\r\n";
                        $headers = "From: info@supermetalind.com" . "\r\n";
                        $comment = "Dear Madam/Sir," . "<br>"."<br>"."

                        Please find the attachment ( XML file )" . "<br>"."<br>"."                        

                        Please contact us in case you need any further information." . "<br>"."<br>"."

                        Best regards, "." <br>"."
                        SMI CRM Team" . "<br>"."
                        Super Metal Industries" . "<br>"."
                        B-114/115 Akshar Industrial Park," . "<br>"."
                        Vasna Charcharvadi, Sarkhej-Bavla Rd," . "<br>"."
                        opp. Zydus Cadila, Ahmedabad, Gujarat 382213" . "<br>"."
                        Web :- www.supermetalind.com" . "<br>"."
                        Mob:- +91 99794 47790" . "<br>"."

                        <font color=\"blue\">"."
                        <b>"."
                        <br>Please note down the following changes related to our Bank Account and GSTIN no.
                        <br>Bank Name : HDFC Bank Ltd
                        <br>Account Number : 50200046841206
                        <br>Account Type : CC
                        <br>IFSC Code : HDFC0000958

                        <br>GSTIN : - 24ADZFS2704B1Z4
                        </font>"."
                        </b>"."
                        Note:- This reminder mail is being sent automatically.";

                        $data=array(
                          'to_email'=>$sun_email_id,
                          'messages'=>$comment,
                          'subject'=>$subject,
                          'a_file'=>$file_name
                        );

                        Mail::send('invoice.msg_body',$data,function($message) use ($data)
                          {
                            //var_dump($message);
                            $message->to($data['to_email']);
                            $message->subject($data['subject']);
                           // $message->from('crmteam.smi@gmail.com');
                           $message->from('info@supermetalind.com');
                            $message->attach($data['a_file']);
                          });

                   }//main for ends 
                      
                    return \App::make('redirect')->back();
                    ///////////////////////////////

                  }
              //===================================================================================
              if($main == 'generate XML') //textallxml
              { //1
                   //dd($request);
                   error_reporting(0);

                   $textallxml = $request->textallxml;

                   $inv_noarr =array();
                  

                   foreach ($textallxml as  $value)
                   {
                     //$inv_noarr[]= $value;
                     array_push($inv_noarr,$value);
                   }

                  // echo count($inv_noarr);

                   $buyer_data =  DB::table('sundry_debtors')
                   ->where('party_name', 'SUPER METAL INDUSTRIES')
                   ->get();

                   $AddressArray = explode(",", $buyer_data[0]->Address);

                   $Adline1 = str_replace(" ","",$AddressArray[0]); 
                   $Adline2 = str_replace(" ","",$AddressArray[1]); 
                   $Adline3 = str_replace(" ","",$AddressArray[2]); 

                   for ($i = 0; $i < count($inv_noarr); $i++)
                   {//main for starts 
                        

                        $invoice_data = DB::table('inw_inv')
                        ->where('id',$inv_noarr[$i])
                        ->get();

                        $inv       = $inv_noarr[$i] ;
                        $date      = $invoice_data[0]->date;

                        $sun_data  = DB::table('sundry_debtors')
                        ->where('party_name', $invoice_data[0]->party_name)
                        ->get();

                        $codeg    = substr($sun_data[0]->GST,0,2);
                        $distance =$sun_data[0]->distance;
                        

                        if (date('m') > 3) {
                          $year = date('y')."-".(date('y') +1);
                          $year_wo_hyphen = date('y').(date('y') +1);
                        }
                        else {
                          $year = (date('y')-1)."-".date('y');
                          $year_wo_hyphen = (date('y')-1).date('y');
                        }
                        //echo $year; // 2015-2016
                        $r_id = dechex($inv)."-".$year_wo_hyphen;

                        $request_xml='<ENVELOPE>
                          <HEADER>
                            <TALLYREQUEST>Import Data</TALLYREQUEST>
                          </HEADER>
                          <BODY>
                            <IMPORTDATA>
                            <REQUESTDESC>
                            <REPORTNAME>Vouchers</REPORTNAME>
                            <STATICVARIABLES>
                            <SVCURRENTCOMPANY>Super Metal Industries(Partnership)</SVCURRENTCOMPANY>
                            </STATICVARIABLES>
                            </REQUESTDESC>
                            <REQUESTDATA>
                            <TALLYMESSAGE xmlns:UDF="TallyUDF">
                            <VOUCHER REMOTEID="16478ad1-907c-4359-829a-5ea7afaf6471-'.$r_id.'" VCHKEY="16478ad1-907c-4359-829a-5ea7afaf6471-'.$r_id.'"  VCHTYPE="Purchase -GST" ACTION="Create" OBJVIEW="Invoice Voucher View">
                            <ADDRESS.LIST TYPE="String">
                            <ADDRESS>'.$sun_data[0]->Address.'</ADDRESS>
                            <ADDRESS>'.$sun_data[0]->city.'</ADDRESS>
                            <ADDRESS>'.$sun_data[0]->state.'-'.$sun_data[0]->pincode.'</ADDRESS>
                            <ADDRESS>'.$sun_data[0]->country.'</ADDRESS>
                            </ADDRESS.LIST>
                            <BASICBUYERADDRESS.LIST TYPE="String">
                            <BASICBUYERADDRESS>'.$Adline1.'</BASICBUYERADDRESS>
                            <BASICBUYERADDRESS>'.$Adline2.'</BASICBUYERADDRESS>
                            <BASICBUYERADDRESS>'.$Adline3.'</BASICBUYERADDRESS>
                            <BASICBUYERADDRESS>E-Mail : '.$buyer_data[0]->email_id.'</BASICBUYERADDRESS>
                            </BASICBUYERADDRESS.LIST>
                            <OLDAUDITENTRYIDS.LIST TYPE="Number">
                            <OLDAUDITENTRYIDS>-1</OLDAUDITENTRYIDS>
                            </OLDAUDITENTRYIDS.LIST>
                            <DATE>'.date('Ymd',strtotime($date)).'</DATE>
                            <REFERENCEDATE>'.date('Ymd',strtotime($date)).'</REFERENCEDATE>
                            <GUID>16478ad1-907c-4359-829a-5ea7afaf6471-'.$r_id.'</GUID>                           
                            <STATENAME>'.$sun_data[0]->state.'</STATENAME>
                            <COUNTRYOFRESIDENCE>'.$sun_data[0]->country.'</COUNTRYOFRESIDENCE>
                            <PARTYGSTIN>'.$sun_data[0]->GST.'</PARTYGSTIN>
                            <CLASSNAME>Default Voucher Class</CLASSNAME>
                            <PARTYNAME>'.$sun_data[0]->party_name.'</PARTYNAME>
                            <VOUCHERTYPENAME>Purchase -GST</VOUCHERTYPENAME>
                            <REFERENCE>'.$inv.'</REFERENCE>
                            <VOUCHERNUMBER>'.$inv.'</VOUCHERNUMBER>
                            <VOUCHERNUMBER>'.$inv.'</VOUCHERNUMBER>
                            <PARTYLEDGERNAME>'.$sun_data[0]->party_name.'</PARTYLEDGERNAME>
                            <BASICBASEPARTYNAME>'.$sun_data[0]->party_name.'</BASICBASEPARTYNAME>
                            <CSTFORMISSUETYPE/>
                            <CSTFORMRECVTYPE/>
                            <PERSISTEDVIEW>Invoice Voucher View</PERSISTEDVIEW>
                            <PLACEOFSUPPLY>'.$sun_data[0]->state.'</PLACEOFSUPPLY>
                            <CONSIGNEEGSTIN>'.$sun_data[0]->GST.'</CONSIGNEEGSTIN>
                            <BASICBUYERNAME>'.$sun_data[0]->party_name.'</BASICBUYERNAME>
                            <BASICDATETIMEOFINVOICE>'.date('d-M-Y',strtotime($invoice_data[0]->created_at)).' at '.date('H:i', strtotime($invoice_data[0]->created_at)).'</BASICDATETIMEOFINVOICE>
                            <BASICDATETIMEOFREMOVAL>'.date('d-M-Y',strtotime($date)).' at '.date('H:i', strtotime($invoice_data[0]->created_at)).'</BASICDATETIMEOFREMOVAL>
                            <VCHGSTCLASS/>
                            <CONSIGNEEPINNUMBER>'.$sun_data[0]->pincode.'</CONSIGNEEPINNUMBER>
                            <CONSIGNEESTATENAME>'.$sun_data[0]->state.'</CONSIGNEESTATENAME>
                            <DIFFACTUALQTY>No</DIFFACTUALQTY>
                            <ISMSTFROMSYNC>No</ISMSTFROMSYNC>
                            <ASORIGINAL>No</ASORIGINAL>
                            <AUDITED>No</AUDITED>
                            <FORJOBCOSTING>No</FORJOBCOSTING>
                            <ISOPTIONAL>No</ISOPTIONAL>
                            <EFFECTIVEDATE>'.date('Ymd',strtotime($date)).'</EFFECTIVEDATE>
                            <USEFOREXCISE>No</USEFOREXCISE>
                            <ISFORJOBWORKIN>No</ISFORJOBWORKIN>
                            <ALLOWCONSUMPTION>No</ALLOWCONSUMPTION>
                            <USEFORINTEREST>No</USEFORINTEREST>
                            <USEFORGAINLOSS>No</USEFORGAINLOSS>
                            <USEFORGODOWNTRANSFER>No</USEFORGODOWNTRANSFER>
                            <USEFORCOMPOUND>No</USEFORCOMPOUND>
                            <USEFORSERVICETAX>No</USEFORSERVICETAX>
                            <ISEXCISEVOUCHER>No</ISEXCISEVOUCHER>
                            <EXCISETAXOVERRIDE>No</EXCISETAXOVERRIDE>
                            <USEFORTAXUNITTRANSFER>No</USEFORTAXUNITTRANSFER>
                            <IGNOREPOSVALIDATION>No</IGNOREPOSVALIDATION>
                            <EXCISEOPENING>No</EXCISEOPENING>
                            <USEFORFINALPRODUCTION>No</USEFORFINALPRODUCTION>
                            <ISTDSOVERRIDDEN>No</ISTDSOVERRIDDEN>
                            <ISTCSOVERRIDDEN>No</ISTCSOVERRIDDEN>
                            <ISTDSTCSCASHVCH>No</ISTDSTCSCASHVCH>
                            <INCLUDEADVPYMTVCH>No</INCLUDEADVPYMTVCH>
                            <ISSUBWORKSCONTRACT>No</ISSUBWORKSCONTRACT>
                            <ISVATOVERRIDDEN>No</ISVATOVERRIDDEN>
                            <IGNOREORIGVCHDATE>No</IGNOREORIGVCHDATE>
                            <ISVATPAIDATCUSTOMS>No</ISVATPAIDATCUSTOMS>
                            <ISDECLAREDTOCUSTOMS>No</ISDECLAREDTOCUSTOMS>
                            <ISSERVICETAXOVERRIDDEN>No</ISSERVICETAXOVERRIDDEN>
                            <ISISDVOUCHER>No</ISISDVOUCHER>
                            <ISEXCISEOVERRIDDEN>No</ISEXCISEOVERRIDDEN>
                            <ISEXCISESUPPLYVCH>No</ISEXCISESUPPLYVCH>
                            <ISGSTOVERRIDDEN>No</ISGSTOVERRIDDEN>
                            <GSTNOTEXPORTED>No</GSTNOTEXPORTED>
                            <IGNOREGSTINVALIDATION>No</IGNOREGSTINVALIDATION>
                            <ISVATPRINCIPALACCOUNT>No</ISVATPRINCIPALACCOUNT>
                            <ISBOENOTAPPLICABLE>No</ISBOENOTAPPLICABLE>
                            <ISSHIPPINGWITHINSTATE>No</ISSHIPPINGWITHINSTATE>
                            <ISOVERSEASTOURISTTRANS>No</ISOVERSEASTOURISTTRANS>
                            <ISDESIGNATEDZONEPARTY>No</ISDESIGNATEDZONEPARTY>
                            <ISCANCELLED>No</ISCANCELLED>
                            <HASCASHFLOW>No</HASCASHFLOW>
                            <ISPOSTDATED>No</ISPOSTDATED>
                            <USETRACKINGNUMBER>No</USETRACKINGNUMBER>
                            <ISINVOICE>Yes</ISINVOICE>
                            <MFGJOURNAL>No</MFGJOURNAL>
                            <HASDISCOUNTS>No</HASDISCOUNTS>
                            <ASPAYSLIP>No</ASPAYSLIP>
                            <ISCOSTCENTRE>No</ISCOSTCENTRE>
                            <ISSTXNONREALIZEDVCH>No</ISSTXNONREALIZEDVCH>
                            <ISEXCISEMANUFACTURERON>Yes</ISEXCISEMANUFACTURERON>
                            <ISBLANKCHEQUE>No</ISBLANKCHEQUE>
                            <ISVOID>No</ISVOID>
                            <ISONHOLD>No</ISONHOLD>
                            <ORDERLINESTATUS>No</ORDERLINESTATUS>
                            <VATISAGNSTCANCSALES>No</VATISAGNSTCANCSALES>
                            <VATISPURCEXEMPTED>No</VATISPURCEXEMPTED>
                            <ISVATRESTAXINVOICE>No</ISVATRESTAXINVOICE>
                            <VATISASSESABLECALCVCH>No</VATISASSESABLECALCVCH>
                            <ISVATDUTYPAID>Yes</ISVATDUTYPAID>
                            <ISDELIVERYSAMEASCONSIGNEE>No</ISDELIVERYSAMEASCONSIGNEE>
                            <ISDISPATCHSAMEASCONSIGNOR>No</ISDISPATCHSAMEASCONSIGNOR>
                            <ISDELETED>No</ISDELETED>
                            <CHANGEVCHMODE>No</CHANGEVCHMODE>
                            <ALTERID> 57956</ALTERID>
                            <MASTERID> 27641</MASTERID>
                            <VOUCHERKEY>192109592182824</VOUCHERKEY>
                            <LEDGERENTRIES.LIST>
                            <OLDAUDITENTRYIDS.LIST TYPE="Number">
                              <OLDAUDITENTRYIDS>-1</OLDAUDITENTRYIDS>
                            </OLDAUDITENTRYIDS.LIST>
                            <LEDGERNAME>'.$sun_data[0]->party_name.'</LEDGERNAME>
                            <GSTCLASS/>
                            <ISDEEMEDPOSITIVE>Yes</ISDEEMEDPOSITIVE>
                            <LEDGERFROMITEM>No</LEDGERFROMITEM>
                            <REMOVEZEROENTRIES>No</REMOVEZEROENTRIES>
                            <ISPARTYLEDGER>Yes</ISPARTYLEDGER>
                            <ISLASTDEEMEDPOSITIVE>Yes</ISLASTDEEMEDPOSITIVE>
                            <ISCAPVATTAXALTERED>No</ISCAPVATTAXALTERED>
                            <ISCAPVATNOTCLAIMED>No</ISCAPVATNOTCLAIMED>
                            <AMOUNT>'.$invoice_data[0]->final_amount.'</AMOUNT>
                            </LEDGERENTRIES.LIST>
                            
                            ';

                            if($codeg == 24)
                               {
                                  $request_xml.='<LEDGERENTRIES.LIST>
                                  <OLDAUDITENTRYIDS.LIST TYPE="Number">
                                  <OLDAUDITENTRYIDS>-1</OLDAUDITENTRYIDS>
                                  </OLDAUDITENTRYIDS.LIST>
                                  <ROUNDTYPE>Normal Rounding</ROUNDTYPE>
                                  <LEDGERNAME>CGST</LEDGERNAME>
                                  <METHODTYPE>GST</METHODTYPE>
                                  <GSTCLASS/>
                                  <ISDEEMEDPOSITIVE>Yes</ISDEEMEDPOSITIVE>
                                  <LEDGERFROMITEM>No</LEDGERFROMITEM>
                                  <REMOVEZEROENTRIES>Yes</REMOVEZEROENTRIES>
                                  <ISPARTYLEDGER>No</ISPARTYLEDGER>
                                  <ISLASTDEEMEDPOSITIVE>Yes</ISLASTDEEMEDPOSITIVE>
                                  <ISCAPVATTAXALTERED>No</ISCAPVATTAXALTERED>
                                  <ISCAPVATNOTCLAIMED>No</ISCAPVATNOTCLAIMED>
                                  <ROUNDLIMIT> 1</ROUNDLIMIT>
                                  <AMOUNT>'.$invoice_data[0]->CGSTamt.'</AMOUNT>
                                  <VATEXPAMOUNT>'.$invoice_data[0]->CGSTamt.'</VATEXPAMOUNT>
                                  </LEDGERENTRIES.LIST>
                                  <LEDGERENTRIES.LIST>
                                  <OLDAUDITENTRYIDS.LIST TYPE="Number">
                                  <OLDAUDITENTRYIDS>-1</OLDAUDITENTRYIDS>
                                 </OLDAUDITENTRYIDS.LIST>
                                 <ROUNDTYPE>Normal Rounding</ROUNDTYPE>
                                 <LEDGERNAME>SGST</LEDGERNAME>
                                 <METHODTYPE>GST</METHODTYPE>
                                 <GSTCLASS/>
                                 <ISDEEMEDPOSITIVE>Yes</ISDEEMEDPOSITIVE>
                                 <LEDGERFROMITEM>No</LEDGERFROMITEM>
                                 <REMOVEZEROENTRIES>Yes</REMOVEZEROENTRIES>
                                 <ISPARTYLEDGER>No</ISPARTYLEDGER>
                                 <ISLASTDEEMEDPOSITIVE>Yes</ISLASTDEEMEDPOSITIVE>
                                 <ISCAPVATTAXALTERED>No</ISCAPVATTAXALTERED>
                                 <ISCAPVATNOTCLAIMED>No</ISCAPVATNOTCLAIMED>
                                 <ROUNDLIMIT> 1</ROUNDLIMIT>
                                 <AMOUNT>'.$invoice_data[0]->SGSTamt.'</AMOUNT>
                                 <VATEXPAMOUNT>'.$invoice_data[0]->SGSTamt.'</VATEXPAMOUNT>
                                 </LEDGERENTRIES.LIST>';
                               }
                            else
                               {
                                $request_xml.='<LEDGERENTRIES.LIST>
                                <OLDAUDITENTRYIDS.LIST TYPE="Number">
                                <OLDAUDITENTRYIDS>-1</OLDAUDITENTRYIDS>
                                </OLDAUDITENTRYIDS.LIST>
                                <ROUNDTYPE>Normal Rounding</ROUNDTYPE>
                                <LEDGERNAME>IGST</LEDGERNAME>
                                <METHODTYPE>GST</METHODTYPE>
                                <GSTCLASS/>
                                <ISDEEMEDPOSITIVE>Yes</ISDEEMEDPOSITIVE>
                                <LEDGERFROMITEM>No</LEDGERFROMITEM>
                                <REMOVEZEROENTRIES>Yes</REMOVEZEROENTRIES>
                                <ISPARTYLEDGER>No</ISPARTYLEDGER>
                                <ISLASTDEEMEDPOSITIVE>Yes</ISLASTDEEMEDPOSITIVE>
                                <ISCAPVATTAXALTERED>No</ISCAPVATTAXALTERED>
                                <ISCAPVATNOTCLAIMED>No</ISCAPVATNOTCLAIMED>
                                <ROUNDLIMIT> 1</ROUNDLIMIT>
                                <AMOUNT>'.$invoice_data[0]->IGSTamt.'</AMOUNT>
                                <VATEXPAMOUNT>'.$invoice_data[0]->IGSTamt.'</VATEXPAMOUNT>
                                </LEDGERENTRIES.LIST>';
                               }   

                               $count                   = count(explode('|', $invoice_data[0]->purchase_order_id));
                               $purchase_order_id_array = explode('|',$invoice_data[0]->purchase_order_id);
                               $inw_inv_rate_array      = explode('|',$invoice_data[0]->inw_inv_rate);
                               $sub_total_array         = explode('|',$invoice_data[0]->sub_total);
                               $party_net_wt_array      = explode('|',$invoice_data[0]->party_net_wt);

                               for($i = 0 ; $i < $count ; $i++)
                               {
                                 $po_data =  DB::table('purchase_orders')
                                ->where('id', $purchase_order_id_array[$i])
                                ->get();

                                $request_xml.="<ALLINVENTORYENTRIES.LIST><STOCKITEMNAME>".$po_data[0]->item."</STOCKITEMNAME>";
                                $request_xml.='<ISDEEMEDPOSITIVE>Yes</ISDEEMEDPOSITIVE>
                                <ISLASTDEEMEDPOSITIVE>Yes</ISLASTDEEMEDPOSITIVE>
                                <ISAUTONEGATE>No</ISAUTONEGATE>
                                <ISCUSTOMSCLEARANCE>No</ISCUSTOMSCLEARANCE>
                                <ISTRACKCOMPONENT>No</ISTRACKCOMPONENT>
                                <ISTRACKPRODUCTION>No</ISTRACKPRODUCTION>
                                <ISPRIMARYITEM>No</ISPRIMARYITEM>
                                <ISSCRAP>No</ISSCRAP>';

                                $request_xml.='<RATE>'.$inw_inv_rate_array[$i].'/kgs</RATE>
                                <AMOUNT>-'.$sub_total_array[$i].'</AMOUNT>
                                <ACTUALQTY>'.$party_net_wt_array[$i].'kgs</ACTUALQTY>
                                <BILLEDQTY>'.$party_net_wt_array[$i].'kgs</BILLEDQTY>
                                <BATCHALLOCATIONS.LIST>
                                  <GODOWNNAME>Main Location</GODOWNNAME>
                                  <BATCHNAME>Primary Batch</BATCHNAME>
                                  <DESTINATIONGODOWNNAME>Main Location</DESTINATIONGODOWNNAME>
                                  <INDENTNO/>
                                  <ORDERNO/>
                                  <TRACKINGNUMBER/>
                                  <DYNAMICCSTISCLEARED>No</DYNAMICCSTISCLEARED>
                                  <AMOUNT>-'.$sub_total_array[$i].'</AMOUNT>
                                  <ACTUALQTY>'.$party_net_wt_array[$i].'kgs</ACTUALQTY>
                                  <BILLEDQTY>'.$party_net_wt_array[$i].'kgs</BILLEDQTY>
                                  </BATCHALLOCATIONS.LIST>
                                  <ACCOUNTINGALLOCATIONS.LIST>
                                    <OLDAUDITENTRYIDS.LIST TYPE="Number">
                                    <OLDAUDITENTRYIDS>-1</OLDAUDITENTRYIDS>
                                    </OLDAUDITENTRYIDS.LIST>
                                    <LEDGERNAME>Gst Purchase</LEDGERNAME>
                                    <CLASSRATE>100</CLASSRATE>
                                    <GSTCLASS/>
                                    <GSTOVRDNTAXABILITY>Taxable</GSTOVRDNTAXABILITY>
                                    <ISDEEMEDPOSITIVE>Yes</ISDEEMEDPOSITIVE>
                                    <LEDGERFROMITEM>No</LEDGERFROMITEM>
                                    <REMOVEZEROENTRIES>No</REMOVEZEROENTRIES>
                                    <ISPARTYLEDGER>No</ISPARTYLEDGER>
                                    <ISLASTDEEMEDPOSITIVE>Yes</ISLASTDEEMEDPOSITIVE>
                                    <ISCAPVATTAXALTERED>No</ISCAPVATTAXALTERED>
                                    <ISCAPVATNOTCLAIMED>No</ISCAPVATNOTCLAIMED>
                                    <AMOUNT>-'.$sub_total_array[$i].'</AMOUNT>
                                    <RATEDETAILS.LIST>
                                    <GSTRATEDUTYHEAD>Integrated Tax</GSTRATEDUTYHEAD>
                                    <GSTRATEVALUATIONTYPE>Based on Value</GSTRATEVALUATIONTYPE>
                                    </RATEDETAILS.LIST>
                                    <RATEDETAILS.LIST>
                                    <GSTRATEDUTYHEAD>Central Tax</GSTRATEDUTYHEAD>
                                    <GSTRATEVALUATIONTYPE>Based on Value</GSTRATEVALUATIONTYPE>
                                    </RATEDETAILS.LIST>
                                    <RATEDETAILS.LIST>
                                    <GSTRATEDUTYHEAD>State Tax</GSTRATEDUTYHEAD>
                                    <GSTRATEVALUATIONTYPE>Based on Value</GSTRATEVALUATIONTYPE>
                                    </RATEDETAILS.LIST>
                                    <RATEDETAILS.LIST>
                                    <GSTRATEDUTYHEAD>Cess</GSTRATEDUTYHEAD>
                                    <GSTRATEVALUATIONTYPE>Based on Value</GSTRATEVALUATIONTYPE>
                                    </RATEDETAILS.LIST>
                                  </ACCOUNTINGALLOCATIONS.LIST>
                                  </ALLINVENTORYENTRIES.LIST>';
                               }

                               $request_xml.=' </VOUCHER>
                               </TALLYMESSAGE>
                               <TALLYMESSAGE xmlns:UDF="TallyUDF">
                                <COMPANY>
                                 <REMOTECMPINFO.LIST MERGE="Yes">
                                  <NAME>bad210b2-d72b-4815-b664-a0beacd9d98b</NAME>
                                  <REMOTECMPNAME>Dummy SMI</REMOTECMPNAME>
                                  <REMOTECMPSTATE>Gujarat</REMOTECMPSTATE>
                                 </REMOTECMPINFO.LIST>
                                 <REMOTECMPINFO.LIST MERGE="Yes">
                                  <NAME>16478ad1-907c-4359-829a-5ea7afaf6471</NAME>
                                  <REMOTECMPNAME>Super Metal Industries(Partnership)</REMOTECMPNAME>
                                  <REMOTECMPSTATE>Gujarat</REMOTECMPSTATE>
                                 </REMOTECMPINFO.LIST>
                                </COMPANY>
                               </TALLYMESSAGE>
                               <TALLYMESSAGE xmlns:UDF="TallyUDF">
                                <COMPANY>
                                 <REMOTECMPINFO.LIST MERGE="Yes">
                                  <NAME>bad210b2-d72b-4815-b664-a0beacd9d98b</NAME>
                                  <REMOTECMPNAME>Dummy SMI</REMOTECMPNAME>
                                  <REMOTECMPSTATE>Gujarat</REMOTECMPSTATE>
                                 </REMOTECMPINFO.LIST>
                                 <REMOTECMPINFO.LIST MERGE="Yes">
                                  <NAME>16478ad1-907c-4359-829a-5ea7afaf6471</NAME>
                                  <REMOTECMPNAME>Super Metal Industries(Partnership)</REMOTECMPNAME>
                                  <REMOTECMPSTATE>Gujarat</REMOTECMPSTATE>
                                 </REMOTECMPINFO.LIST>
                                </COMPANY>
                               </TALLYMESSAGE>
                              </REQUESTDATA>
                             </IMPORTDATA>
                            </BODY>
                           </ENVELOPE>';

                           $temp_party_inv_no = $invoice_data[0]->inv_no;

                           $public_path  = public_path();
                           $file_name    = $public_path.'\Upload\xml\purchase_inv_'.$temp_party_inv_no.'.xml';

                          //$file_name    = 'C:\Users\Dell\Downloads\invoice_'.$inv.'.xml';
                          file_put_contents($file_name, $request_xml);

                          header('Content-Description: File Transfer');
                          header('Content-Type: application/force-download');
                          header("Content-Disposition: attachment; filename=\"" . basename($file_name) . "\";");
                          header('Content-Transfer-Encoding: binary');
                          header('Expires: 0');
                          header('Cache-Control: must-revalidate');
                          header('Pragma: public');
                          header('Content-Length: ' . filesize($file_name));
                          ob_clean();
                          flush();
                          readfile($file_name);

                   }//main for ends 

                   $main  =$request->submit;
                   $from  =$request->from;
                   $to    =$request->to;
                   $inv   =$request->invno;
                   $pname =$request->p_name;
                   $list_inw_data = DB::table('inw_inv')->get();

                   return view('inward.inward_list', compact('pending_mso' , 'sundry_data','list_inw_data','from','to','inv','pname'));
               } //1

              //==================================================================================
          }   

   }
   //=====================================================================================
   
   //=====================================================================================

    //Code(function) added by Anjali Omkar: 27/06/2022 :jira task:SMI -149

    public function get_PartyPurchaseOrders(Request $request)
    {
      $q = intval($request->q);

      $PO_data = DB::table('purchase_orders')
                 ->where('party_id',$q)
                 ->where('status','pending')
                 ->where('inw_inv_id' , '0')
                 ->get();

      if(count($PO_data) > 0)
      {
       echo $PO_data;
      }        
      else
      {
        echo '0';
      }                 

    }

    //===================================================================================
    public function purchase_orders_list(Request $request)
    {
      $pending_mso = 0; 
      $sundry_list = DB::table('sundry_debtors')
      ->get();

      if($request->isMethod('get'))
        {
          $party_id = ''; $fetched_pname = '';
          $status = 'pending';
          $purchase_orders = DB::table('purchase_orders')
                                  ->leftJoin('sundry_debtors', 'purchase_orders.party_id','=','sundry_debtors.id')
                                  ->select('purchase_orders.*', 'purchase_orders.id as poid' ,'sundry_debtors.party_name')
                                  //->where('purchase_orders.status','pending')
                                  ->get();
          $fromdate = $todate = '';

          //->leftjoin('sales_orders', 'work_orders.so_id', '=', 'sales_orders.id')

          return view('inward.purchase_orders_list' , compact('fetched_pname' , 'party_id','sundry_list','status','pending_mso' , 'purchase_orders','fromdate', 'todate'));
        }      
        else
        {
            //dd($request);
             $main       = $request->submit; 
             $status     = $request->searchstatus;
             $fromdate   = $request->fromdate ;
             $todate     = $request->todate;
             $party_id   = $request->post_partyid;

             if($main == 'Upload Video')
             {
               //dd($request->all());
               /*foreach($request->file('file') as $file)
                     {     
                         $name = $file->getClientOriginalName();            
                         $file->move('D:\cfootages', $name);
                                   
                         $path = 'D:/cfootages/'.$name ;
                         DB::insert('insert into cctv_footages (footage_path)
                               values(?)',[$path]);                        
                     }    */

                     $files = Input::file('file');

                     $current_year = date("Y");
                     $current_month = date("F");
                     $current_date = date('d_m_Y');

                     if(!file_exists('D:/cfootages/purchase/'.$current_year))
                     {
                       mkdir('D:/cfootages/purchase/'.$current_year, 0777, true);
                     }
                     else if(!file_exists('D:/cfootages/purchase/'.$current_year.'/'.$current_month))
                     {
                       mkdir('D:/cfootages/purchase/'.$current_year.'/'.$current_month,  0777, true);
                     }
                     else if(!file_exists('D:/cfootages/purchase/'.$current_year.'/'.$current_month.'/'.$current_date))
                     {
                       mkdir('D:/cfootages/purchase/'.$current_year.'/'.$current_month.'/'.$current_date,  0777, true);
                     }
                    
                     foreach($files as $file) {
                       $keyArr = array_keys($files,$file);
                       $key    = $keyArr[0];
                       $invoice_no_data = DB::table('purchase_orders')
                                          ->where('id', $key)
                                          ->get();
                       $fetched_invoice_no   =  $invoice_no_data[0]->inw_inv_id;   
                       $fetched_footage_path =  $invoice_no_data[0]->footage_path;
                       
                       if($fetched_footage_path !='')
                       {
                        unlink($fetched_footage_path);
                       }

                       $name = $file->getClientOriginalName();
                       $file->move('D:/cfootages/purchase/'.$current_year.'/'.$current_month.'/'.$current_date, $name);
                      // rename('D:/cfootages/'.$name, 'D:/cfootages/purchase_'.$key.'_'.$name)  ;     
                      rename('D:/cfootages/purchase/'.$current_year.'/'.$current_month.'/'.$current_date.'/'.$name , 'D:/cfootages/purchase/'.$current_year.'/'.$current_month.'/'.$current_date.'/Purchase_'.$key.'_'.$name) ;               
                      $path = 'D:/cfootages/purchase/'.$current_year.'/'.$current_month.'/'.$current_date.'/Purchase_'.$key.'_'.$name ; 
                    
                      DB::table('purchase_orders')
                      ->where('id', $key)
                      ->update([
                                'footage_path' => $path
                              ]);
                   
                    }
                     return \App::make('redirect')->back();
                    
             }

             if($main == 'Delete')
               {
                    foreach($request->chklistdel AS $key => $value)
                    {
                      //echo $value;
                      DB::table('purchase_orders')
                      ->where('id', $value)
                      ->update([
                                'status' => 'deleted'
                              ]);

                    }
                    return \App::make('redirect')->back();
               }
            if($main == 'Display')
               {
                $purchase_orders = DB::table('purchase_orders')
                ->leftJoin('sundry_debtors', 'purchase_orders.party_id','=','sundry_debtors.id')
                ->select('purchase_orders.*', 'purchase_orders.id as poid' ,'sundry_debtors.party_name');
                
                if($party_id !='' && $party_id > 0)
                {
                  $purchase_orders->where('party_id',  $party_id);
                } 

                if($fromdate !='' &&  $todate !='')
                {
                  $purchase_orders->whereBetween('date', [$fromdate , $todate]);
                }
                if($fromdate !='' && $todate =='')
                {
                  $purchase_orders->where('date', 'like', $fromdate);
                }
                if($fromdate =='' && $todate !='')
                {
                  $purchase_orders->where('date', 'like', $todate);
                }

                if($status != 'all')
                {
                  $purchase_orders->where('status', $status);
                }

                $purchase_orders=$purchase_orders->get();
               
               if($party_id !='' && $party_id > 0)
               {
                  $fetch_party_name   =  DB::table('sundry_debtors')   
                  ->where('id', $party_id)
                  ->get();    
                
                  $fetched_pname      =  $fetch_party_name[0]->party_name; 

               }
               else
               {
                $fetched_pname = '';
               }
               
               
               return view('inward.purchase_orders_list' , compact('fetched_pname' ,'party_id','sundry_list','status','pending_mso' , 'purchase_orders','fromdate', 'todate'));

               }   
        }  

    }

    //====================================================================================================================
    
    function purchase_orders_update(Request $request , $id)
    {
      $pending_mso = 0;

      $p_name = DB::table('sundry_debtors')
      ->orderBy('id','asc')
      ->get();
     
      $dpp_name=DB::table('sundry_debtors')
               ->orderBy('party_name','asc')
               ->get();
        

        if ($request->isMethod('get'))
        {
             // dd($request);
              $po_data = DB::table('purchase_orders')
                          ->where('id',$id)
                          ->get();
              $fetch_party_name   =  DB::table('sundry_debtors')   
                                  ->where('id', $po_data[0]->party_id)
                                  ->get();    
                                  
              $fetched_pname      =  $fetch_party_name[0]->party_name;                    
                                  
              return view('inward.purchase_orders_update' , compact('fetched_pname','id' , 'dpp_name' , 'pending_mso','p_name' ,'po_data'));
        }  
        else
        {
              
              
                $main        = $request->submit;
                $row_count   = $request->post_row_count;            
    
                $party_id    = $request->post_billing;
                $date        = $request->date;
    
                $row_count   = $row_count-1; 
                
                $item        = $request->item[1];
                $qty         = $request->qty[1];
                $rate        = $request->rate[1];
                $description = $request->description[1];
                            
                      if($main == 'Save')
                        {
                                  DB::table('purchase_orders')
                                  ->where('id',$id)
                                  ->update([
                                  'party_id'=>$party_id,
                                  'date'=>$date,
                                  'item'=>$item,
                                  'item_qty'=>$qty,
                                  'item_rate'=>$rate,
                                  'item_description'=>$description                          
                                  ]);                   
                        }
                       

                        echo "<script>window.location.replace('/Inward/purchase_orders_list');</script>";
        }
        
    }


    //===================================================================================================================


    //Code(function) added by Anjali Omkar: 25/01/2022 :jira task:SMI -149
    
    public function main_purchase_orders_list(Request $request)
    {
      $pending_mso = 0; 
      $sundry_list = DB::table('sundry_debtors')
      ->get();

      if ($request->isMethod('get'))
        {
          $party_id = ''; $fetched_pname = '';
          $status = 'pending';
          $main_purchase_orders = DB::table('main_purchase_orders')
                                  ->leftJoin('sundry_debtors', 'main_purchase_orders.party_id','=','sundry_debtors.id')
                                  ->select('main_purchase_orders.*', 'main_purchase_orders.id as mpoid' ,'sundry_debtors.party_name')
                                  ->where('main_purchase_orders.status','pending')
                                  ->get();
          $fromdate = $todate = '';

          //->leftjoin('sales_orders', 'work_orders.so_id', '=', 'sales_orders.id')

          return view('inward.main_purchase_orders_list' , compact('fetched_pname' , 'party_id','sundry_list','status','pending_mso' , 'main_purchase_orders','fromdate', 'todate'));
        }      
        else
        {
            //dd($request);

             $main     = $request->submit; 
             $status   = $request->searchstatus;
             $fromdate = $request->fromdate ;
             $todate   = $request->todate;
             $party_id   = $request->post_partyid;

             if($main == 'Delete')
               {
                    foreach($request->chklistdel AS $key => $value)
                    {
                      //echo $value;
                      DB::table('main_purchase_orders')
                      ->where('id', $value)
                      ->update([
                                'status' => 'deleted'
                              ]);

                    }
                    return \App::make('redirect')->back();
               }
            if($main == 'Display')
               {
                $main_purchase_orders = DB::table('main_purchase_orders')
                ->leftJoin('sundry_debtors', 'main_purchase_orders.party_id','=','sundry_debtors.id')
                ->select('main_purchase_orders.*', 'main_purchase_orders.id as mpoid' ,'sundry_debtors.party_name');
                
                if($party_id !='' && $party_id > 0)
                {
                  $main_purchase_orders->where('party_id',  $party_id);
                } 

                if($fromdate !='' &&  $todate !='')
                {
                  $main_purchase_orders->whereBetween('date', [$fromdate , $todate]);
                }
                if($fromdate !='' && $todate =='')
                {
                  $main_purchase_orders->where('date', 'like', $fromdate);
                }
                if($fromdate =='' && $todate !='')
                {
                  $main_purchase_orders->where('date', 'like', $todate);
                }

                if($status != 'all')
                {
                 $main_purchase_orders->where('status', $status);
                }

               $main_purchase_orders=$main_purchase_orders->get();
               
               if($party_id !='' && $party_id > 0)
               {
                  $fetch_party_name   =  DB::table('sundry_debtors')   
                  ->where('id', $party_id)
                  ->get();    
                
                  $fetched_pname      =  $fetch_party_name[0]->party_name; 

               }
               else
               {
                $fetched_pname = '';
               }
               
               
               return view('inward.main_purchase_orders_list' , compact('fetched_pname' ,'party_id','sundry_list','status','pending_mso' , 'main_purchase_orders','fromdate', 'todate'));

               }   
        }  
    
    }

    //=========================================================================================
    public function main_purchase_orders_create(Request $request)
    {
      $pending_mso = 0;
      $p_name = DB::table('sundry_debtors')
      ->orderBy('party_name')
      ->get();

      $item_data = DB::table('compositions')     
                    ->groupBy('compo_name')
                    ->get();

        if ($request->isMethod('get'))
        {
          $concat_item = "";
            

          return view('inward.main_purchase_orders_create' , compact('item_data','pending_mso','p_name' ,'concat_item'));
        }      
        else
        {
           //dd($request);
            $main       = $request->submit;
            $row_count  = $request->post_row_count;            

            $party_id   = $request->post_billing;
            $date       = $request->date;

            $row_count = $row_count-1;   
           

            if($main == 'Save')
              {
                $concat_item = "";
                $concat_qty  = "";
                $concat_rate = "";
                $concat_description="";

                for ($i = 1; $i <= $row_count; $i++)
                {
    
                      if(($i < $row_count && $row_count > 1) )
                      {
                      
                        $concat_item.= $request->item[$i].'|';
                        $concat_qty.= $request->qty[$i].'|';
                        $concat_rate.= $request->rate[$i].'|';
                        $concat_description.= $request->description[$i].'|';
                      }
                      else
                      {
                        $concat_item.= $request->item[$i];
                        $concat_qty.= $request->qty[$i];
                        $concat_rate.= $request->rate[$i];
                        $concat_description.= $request->description[$i];
                      } 
                }   

                DB::insert('insert into main_purchase_orders (party_id,date, item,item_qty,item_rate,item_description,status)
                values(?,?,?,?,?,?,?)',
                [$party_id , $date, $concat_item , $concat_qty , $concat_rate , $concat_description , 'pending']);
               
               // return view('inward.main_purchase_orders_create' , compact('pending_mso','p_name' ,'concat_item'));
               // return \App::make('redirect')->back();
               echo "<script>window.location.replace('/Inward/main_purchase_orders_list');</script>";
              }
           

        }  

    }
    //=========================================================================================
     function netwtdone(Request $request)
     {
      $poid = intval($request->q);
      
      $inw_id = intval($request->inw_id);

      $pending_mso = 0;

      $in_pack_list = DB::table("in_pack_lst")
                      ->where('inw_inv_id', $inw_id)
                      ->where('purchase_order_id', $poid)
                      ->where('status', '!=' , 'deleted')
                      ->where('entry_type' , '!=' , 'inward')
                      ->get();
       echo count($in_pack_list);     
       
     //echo "SELECT * FROM in_pack_lst WHERE inw_inv_id =".$inw_id." AND purchase_order_id = ".$poid." AND status != 'deleted' AND entry_type !='inward'";

     }
     //========================================================================================
     function get_inv_porders(Request $request)
     {
      $id = intval($request->q); 
      $pending_mso = 0;

      $POArr = array();
  
    
      $inw_po_data = DB::table('inw_inv')
                     ->where('id',$id)
                     ->get();
      

      echo $inw_po_data;
      
     }
    //=========================================================================================

    function main_purchase_orders_update(Request $request , $id)
    {
      $pending_mso = 0;

      $p_name = DB::table('sundry_debtors')
      ->orderBy('id','asc')
      ->get();

      $item_data = DB::table('compositions')     
                    ->groupBy('compo_name')
                    ->get();
     
      $dpp_name=DB::table('sundry_debtors')
               ->orderBy('party_name','asc')
               ->get();
        

        if ($request->isMethod('get'))
        {
             // dd($request);
              $mpo_data = DB::table('main_purchase_orders')
                          ->where('id',$id)
                          ->get();
              $fetch_party_name   =  DB::table('sundry_debtors')   
                                  ->where('id', $mpo_data[0]->party_id)
                                  ->get();    
                                  
              $fetched_pname      =  $fetch_party_name[0]->party_name;                    
                                  
              return view('inward.main_purchase_orders_update' , compact('item_data','fetched_pname','id' , 'dpp_name' , 'pending_mso','p_name' ,'mpo_data'));
        }  
        else
        {
              
              
                $main      = $request->submit;
               // $row_count = $request->post_row_count;            
    
                $party_id   = $request->post_billing;
                $date       = $request->date;
    
                $row_count = count($request->item); 
    
               
                    $concat_item = "";
                    $concat_qty  = "";
                    $concat_rate = "";
                    $concat_description=" ";   
                    

                    for ($i = 1; $i <= $row_count; $i++) 
                    {
                        $concat_item .= $request->input("item.$i") . '|';
                        $concat_qty .= $request->input("qty.$i") . '|';
                        $concat_rate .= $request->input("rate.$i") . '|';
                        $concat_description .= $request->input("description.$i") . '|';
                    }
                
                    // Remove the last extra delimiter
                    $concat_item = rtrim($concat_item, '|');
                    $concat_qty = rtrim($concat_qty, '|');
                    $concat_rate = rtrim($concat_rate, '|');
                    $concat_description = rtrim($concat_description, '|');
                
                      if($main == 'Save')
                        {
                                  DB::table('main_purchase_orders')
                                  ->where('id',$id)
                                  ->update([
                                  'party_id'=>$party_id,
                                  'date'=>$date,
                                  'item'=>$concat_item,
                                  'item_qty'=>$concat_qty,
                                  'item_rate'=>$concat_rate,
                                  'item_description'=>$concat_description                          
                                  ]);                   
                        }
                        if($main == 'Reviewed')  
                        {
                                DB::table('main_purchase_orders')
                                ->where('id',$id)
                                ->update([
                                'party_id'=>$party_id,
                                'date'=>$date,
                                'item'=>$concat_item,
                                'item_qty'=>$concat_qty,
                                'item_rate'=>$concat_rate,
                                'item_description'=>$concat_description,
                                'status'=>'reviewed'                  
                                ]);  
                                
                                for ($i = 1; $i <= $row_count; $i++)
                                  {
                                    if($request->description[$i] == '')
                                    {
                                      $descriptionfinal = ' ';
                                    }
                                    else
                                    {
                                      $descriptionfinal = $request->description[$i];
                                    }
                                    DB::insert('insert into purchase_orders (main_po_id , party_id, date, item, item_qty, item_rate, item_description, status)
                                        values(?,?,?,?,?,?,?,?)',
                                        [$id ,$party_id , $date, $request->item[$i] , $request->qty[$i] , $request->rate[$i] , $descriptionfinal  , 'pending']);
                                      
                                  }  

                        }

                        echo "<script>window.location.replace('/Inward/main_purchase_orders_list');</script>";
        }
        
    }

    //=========================================================================================
    public function invoicedata(Request $request)
    {
      $q = intval($request->q);
      if($q != "")
        {

          $flag=1;
        	$g=1;
        	$sum_qty=0;
        	$sum_pcs=0;

          $data = DB::table('inw_inv')
                ->where('inv_no',$q)
                ->get();
          if(count($data) > 0)
          {
            echo $data;
          }   
         
        }   
    }
    //==========================================================================================

    // Inserting Party Detail code start
    public function partycreate(Request $request)
    {
      $item_data = DB::table('item_ledgers')      //Anjali Omkar : 28-06-2022 : SMI-149 : take items from item ledgers
                    ->groupBy('composition')
                    ->get();

      $invoicedata = DB::table('inw_inv')->get();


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
      error_reporting(0);
      //ini_set('memory_limit','2048M');

      $sundry_data =  DB::table('sundry_debtors')
                      ->leftjoin('purchase_orders', 'purchase_orders.party_id', '=', 'sundry_debtors.id')
                      ->where('purchase_orders.status','pending')
                      ->where('purchase_orders.inw_inv_id', 0)
                      ->select('sundry_debtors.*', 'purchase_orders.status')
                      ->groupBy('sundry_debtors.party_name')
                      ->get();
       
        if ($request->isMethod('get'))
            return view('inward.form', compact('item_data','sundry_data','access_pages','sub_type', 'invoicedata'));
        else
        {                
                $main=$request->submit;
                //On Done Insert record into inw_inv table
                if($main=='Save')
                {
                 // dd($request);

                  $party_id          = $request->post_party_id;
                  $pname             = $request->p_name;
               
                  $inv_no            = $request->inv_no;
                  $date              = $request->Date;

                  $user_CGST = $request->CGST ;
                  $user_SGST = $request->SGST ;
                  $user_IGST = $request->IGST ;
                  $user_entered_finaltotal = $request->finaltotal;
                  $user_entered_grandtotal = $request->grandtotal;
                  $user_entered_Description1 =  $request->Description1;
                  $user_entered_Description2 =  $request->Description2;
                  $user_entered_Value1       =  $request->Value1;
                  $user_entered_Value2       =  $request->Value2;
                  $user_entered_value_added_final_total = $request->ValueAddedFinalTotal;


                  $row_count = $request->post_row_count;
                  $row_count = $row_count-1;                
         

                 $concat_purchase_order_id.= '';
                 $concat_netwt.= '';
                 $concat_grosswt.= '';
                 $concat_pcs.= '';
                 $concat_rate.= '';
                 $concat_description.= '';
                 $concat_subtotal.= '';
                 $concat_ratehidden = '';
                 $concat_hsn_code = '';
                 $final_total_qty = 0;
                 $final_total = 0;
                 $difference_found = '';
                 $temp_final_total = 0;
                 $temp_grand_total = 0;

                 $concat_actual_gross_wt = '';
                 $concat_actual_net_wt = '';
                 $concat_actual_no_pcs = '';
                 $concat_returned_wt = '';
                 $concat_total_tare = '';
                 $concat_tare_rejection_no_pcs = '';
                 $concat_process_status = '';
 
                   for ($i = 1; $i <= $row_count; $i++)
                   {
       
                         if(($i < $row_count && $row_count > 1) )
                         {
                           $concat_purchase_order_id.= $request->pocmb[$i].'|';
                           $concat_hsn_code.= $request->hsn_code[$i].'|';
                           $concat_netwt.= $request->netwt[$i].'|';
                           $concat_grosswt.= $request->grosswt[$i].'|';
                           $concat_pcs.= $request->pcs[$i].'|';
                           $concat_rate.= $request->rate[$i].'|';                           
                           $concat_description.= $request->description[$i].'|';
                           $concat_subtotal.=$request->subtotal[$i].'|'; 
                           $concat_ratehidden.= $request->ratehidden[$i].'|';
                           $concat_actual_gross_wt.= '0'.'|';
                           $concat_actual_net_wt.='0'.'|';
                           $concat_actual_no_pcs.= '0'.'|';
                           $concat_returned_wt.='0'.'|';
                           $concat_total_tare.='0'.'|';
                           $concat_tare_rejection_no_pcs.='0'.'|';
                           $concat_process_status.= 'pending'.'|'; 


                           $final_total = $final_total + $request->subtotal[$i];

                           $final_total_qty = $final_total_qty + $request->netwt[$i];

                           $temp_subtotal = $request->rate[$i] * $request->netwt[$i]; 
                              if($request->rate[$i] != $request->ratehidden[$i])
                              {
                                $difference_found.= 'rate_'.$concat_purchase_order_id.',';
                              }
                              
                              if($temp_subtotal != $request->subtotal[$i])
                              {
                                $difference_found.= 'subtotal_'.$concat_purchase_order_id.',';
                              }

                          $temp_final_total = $temp_final_total + $request->subtotal[$i];  

                         }
                         else
                         {
                           $concat_purchase_order_id.= $request->pocmb[$i];
                           $concat_hsn_code.= $request->hsn_code[$i];
                           $concat_netwt.= $request->netwt[$i];
                           $concat_grosswt.= $request->grosswt[$i];
                           $concat_pcs.= $request->pcs[$i];
                           $concat_rate.= $request->rate[$i];
                           $concat_description.= $request->description[$i];
                           $concat_subtotal.=$request->subtotal[$i];
                           $concat_ratehidden.= $request->ratehidden[$i];
                           $final_total = $final_total + $request->subtotal[$i];
                           $final_total_qty = $final_total_qty + $request->netwt[$i];
                           $concat_actual_gross_wt.= '0'; 
                           $concat_actual_no_pcs.= '0';                         
                           $concat_actual_net_wt.='0';                          
                           $concat_returned_wt.='0';
                           $concat_total_tare.='0';
                           $concat_tare_rejection_no_pcs.='0';
                           $concat_process_status.= 'pending'; 

                           $temp_subtotal = $request->rate[$i] * $request->netwt[$i]; 
                              if($request->rate[$i] != $request->ratehidden[$i])
                              {
                                $difference_found.= 'rate_'.$concat_purchase_order_id.',';
                              }                              
                              if($temp_subtotal != $request->subtotal[$i])
                              {
                                $difference_found.= 'subtotal_'.$concat_purchase_order_id.',';
                              }
                              $temp_final_total = $temp_final_total + $request->subtotal[$i]; 

                         } 
                   }

                   if($user_entered_finaltotal !=  $temp_final_total)
                     {
                      $difference_found.= 'final_total'.',';
                     }
                  
                   //gst calculaton starts here
                     
                   $sun_data  = DB::table('sundry_debtors')
                          ->where('party_name','=',$pname)
                          ->get();

                                                        //getting party detail
                    $address = $sun_data[0]->Address;
                    $gst_no  = $sun_data[0]->GST;
                    $city    = $sun_data[0]->city;
                    $state   = $sun_data[0]->state;
                    $pin     = $sun_data[0]->pincode;

                    $codeg    = substr($sun_data[0]->GST,0,2);
                    

                    //calculating gst according to state
                    if($codeg == '24')
                    {
                      $rate_g = "9%";
                      $tax1 = (9 * $user_entered_finaltotal) / 100;
                      $tax1= round($tax1);
                      $rate_T = $tax1 + $tax1;
                      $rate_T1 = $tax1 + $tax1;
                      $tax1 = $this->moneyFormatIndia($tax1);
                      $rate_T =  $this->moneyFormatIndia($rate_T);
                      $gst = array($tax1,$tax1);
                      $gname = array("SGST","CGST");
                      $tax = array("Central Tax","State Tax");
                      $pers = round(($user_entered_finaltotal * 9) / 100);
                      $perc = round(($user_entered_finaltotal * 9) / 100);
                      $peri = 0;
                      $final_tot = ($user_entered_finaltotal +   $pers +   $perc +$peri);

                      $cgst_diff   = abs($user_CGST - $tax1);
                      $sgst_diff   = abs($user_SGST - $tax1);

                      if($tax1 != $user_CGST &&  $cgst_diff > 1)
                      {
                        $difference_found.= 'CGST'.',';
                      }
                      if($tax1 != $user_SGST && $sgst_diff > 1)
                      {
                        $difference_found.= 'SGST'.',';
                      }
                      


                    }
                    else
                    {
                      $rate_g = "18%";
                      $tax1 = (18 * $user_entered_finaltotal) / 100;
                      $tax1= round($tax1);
                      $rate_T = $tax1;
                      $rate_T1 = $tax1;
                      $tax1 =  $this->moneyFormatIndia($tax1);
                      $rate_T =  $this->moneyFormatIndia($rate_T);
                      $gst = array($tax1);
                      $gname = array("IGST");
                      $tax = array("Integrated Tax");
                      $pers =0;
                      $perc =0;
                      $peri =  round(($user_entered_finaltotal * 18) / 100);
                      $final_tot = ($user_entered_finaltotal +   $pers +   $perc + $peri);

                      $igst_diff = abs($user_IGST - $tax1);

                        if($tax1 != $user_IGST || $igst_diff > 1)
                        {
                          $difference_found.= 'IGST'.',';
                        }
                    }

                   //gst calculaton ends here
                   $gst_total = 0;
                   if($codeg == '24')
                      {
                        $temp_grand_total = $user_entered_finaltotal + $user_CGST + $user_SGST;
                        $gst_total        =  $user_CGST + $user_SGST;
                      }
                   else
                      {
                        $temp_grand_total =  $user_entered_finaltotal + $user_IGST;
                        $gst_total        = $user_IGST;
                      } 

                      $grand_total_diff = abs($temp_grand_total - $user_entered_grandtotal);
                      
                   if($temp_grand_total != $user_entered_grandtotal && $grand_total_diff > 1) 
                     {
                      $difference_found.= 'GrandTotal'.',';
                     }  
                 
                   

                   $difference_found_final =   substr($difference_found, 0, strlen($difference_found)-1);

                  $user_entered_Description1 =  $request->Description1;
                  $user_entered_Description2 =  $request->Description2;
                  $user_entered_Value1       =  $request->Value1;
                  $user_entered_Value2       =  $request->Value2;
                  $user_entered_value_added_final_total = $request->ValueAddedFinalTotal;
                  $user_entered_vROUNDOFF    =  $request->ROUNDOFF;

                  if($user_entered_Description1 == '')
                     {
                      $user_entered_Description1 = 'NA';
                     }
                  if($user_entered_Description2 == '')
                     {
                      $user_entered_Description2 = 'NA';
                     }   

                  if($user_entered_Value1 == '') 
                      {
                        $user_entered_Value1 = 0;
                      }
                  if($user_entered_Value2 == '') 
                      {
                        $user_entered_Value2 = 0;
                      }

                   
                   DB::insert('insert into inw_inv (inv_no,date, party_name,party_id,purchase_order_id,party_net_wt,party_gross_wt,item_description,status,party_no_pcs,po_rate,inw_inv_rate,sub_total,final_total,final_total_qty,gst,final_amount , Difference_Found, hsn_code , CGSTamt , SGSTamt , 	IGSTamt , actual_gross_wt,actual_no_pcs , actual_net_wt,   returned_wt ,   total_tare  , tare_rejection_no_pcs , process_status , description1 , description2, value1 , value2 , value_added_final_total , round_off)
                   values(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',                         
                        [ $inv_no, $date , $pname ,  $party_id , $concat_purchase_order_id , $concat_netwt ,  $concat_grosswt , $concat_description ,'pending' , $concat_pcs , $concat_ratehidden , $concat_rate , $concat_subtotal , $user_entered_finaltotal,$final_total_qty,$gst_total,$user_entered_grandtotal , $difference_found_final , $concat_hsn_code , $user_CGST , $user_SGST , $user_IGST,$concat_actual_gross_wt,$concat_actual_no_pcs,$concat_actual_net_wt,   $concat_returned_wt ,   $concat_total_tare  , $concat_tare_rejection_no_pcs , $concat_process_status , $user_entered_Description1 , $user_entered_Description2 , $user_entered_Value1 , $user_entered_Value2 , $user_entered_value_added_final_total , $user_entered_vROUNDOFF ]);       
                 
                   $lastInsertIdid = DB::getPdo()->lastInsertId();

                   $exp_po_array  = explode("|" , $concat_purchase_order_id);    
                   $po_counter    = count(explode("|" , $concat_purchase_order_id));    
                   for($x = 0 ; $x < $po_counter ; $x++)
                     {                        
                        DB::table("purchase_orders")
                        ->where('id', $exp_po_array[$x])
                        ->update([
                          'inw_inv_id' =>  $lastInsertIdid  
                         ]);
                     }

              }// end Done code

               
           // echo"<script>window.location.replace('/Inward/entry')</script>";
           echo"<script>window.location.replace('/Inward/inwardlist')</script>";
          }//end else

        }//end partycreate function

//========================================================================================================

public function moneyFormatIndia($num)//function for displaying number in indian money format
{
$explrestunits = "" ;
if(strlen($num)>3)
{
  $lastthree = substr($num, strlen($num)-3, strlen($num));
  $restunits = substr($num, 0, strlen($num)-3); // extracts the last three digits
  $restunits = (strlen($restunits)%2 == 1)?"0".$restunits:$restunits; // explodes the remaining digits in 2's formats, adds a zero in the beginning to maintain the 2's grouping.
  $expunit = str_split($restunits, 2);
  for($i=0; $i<sizeof($expunit); $i++)
  {
    // creates each of the 2's group and adds a comma to the end
    if($i==0)
    {
      $explrestunits .= (int)$expunit[$i].","; // if is first value , convert into integer
    }
    else
    {
      $explrestunits .= $expunit[$i].",";
    }
  }
  $thecash = $explrestunits.$lastthree;
}
else
{
  $thecash = $num;
}
return $thecash; // writes the final format where $currency is the currency symbol.
}


//========================================================================================================

public function netwtdata(Request $request)
{
  $q     = intval($request->q);
  $poid  = intval($request->poid);

  /*
  $noofgrosswtrecords            = count(explode("|" ,$data[0]->purchase_order_id));                   
            $purchase_order_id_array       = explode("|" ,$data[0]->purchase_order_id);   
            $actual_gross_wt_array         = explode("|" , $data[0]->actual_gross_wt)  ; 
            $final_pcs_array               = explode("|", $data[0]->actual_no_pcs);
            $party_gross_wt_array          = explode("|", $data[0]->party_gross_wt);        

            $concat_actual_gross_wt = '';
            $concat_actual_no_pcs   = '';

            for($n = 0 ; $n < $noofgrosswtrecords ; $n++) 
               {                
                if($q == $purchase_order_id_array[$n])
                  {
                    $pw = $party_gross_wt_array[$n];
                    $total_wt =  $actual_gross_wt_array[$n];
                  }
             }

             $rw       = round(($pw - $total_wt) , 2);

            $pack_data = DB::table('in_pack_lst')
                        ->where('inw_inv_id',$id)
                        ->where('entry_type','inward')
                        ->where('purchase_order_id', $q)  
                        ->where('status' , '!=' , 'deleted')
                        ->orderBy('sr_no','DESC')
                        ->get();
            if(count($pack_data) > 0)
            {
              $flag=0;
            }
  */
  

  if($q != "")
  {

    $flag=1;
    $g=1;
    $sum_qty=0;
    $sum_pcs=0;
    $pw= 0;
    $total_wt = 0;

      $data = DB::table('inw_inv')
          ->where('id',$q)             
          ->get();
      $id = $data[0]->id;

      $noofgrosswtrecords            = count(explode("|" ,$data[0]->purchase_order_id));                   
      $purchase_order_id_array       = explode("|" ,$data[0]->purchase_order_id);   
      $party_net_wt_array            = explode("|" , $data[0]->party_net_wt)  ; 
      $actual_net_wt_array           = explode("|", $data[0]->actual_net_wt);

      for($n = 0 ; $n < $noofgrosswtrecords ; $n++) 
               {                
                if($poid == $purchase_order_id_array[$n])
                  {
                    $pw       = $party_net_wt_array[$n];
                    $total_wt =  $actual_net_wt_array[$n];
                  }
                } 
                
                $rw       = $pw - $total_wt;          
        
      /* $pw = $data[0]->party_net_wt;
      $total_wt = $data[0]->actual_net_wt;
      $rw       = $pw - $total_wt; */

      $pack_data = DB::table('in_pack_lst')
                  ->where('inw_inv_id',$id)
                  ->where('entry_type', '!=' , 'inward')
                  ->where('status', '!=' , 'deleted')
                  ->where('purchase_order_id' , $poid)
                  ->orderBy('sr_no','DESC')
                  ->get();
      if(count($pack_data) > 0)
      {
        $flag=0;
      }


    if($flag == 0)
    {
      echo"<form method='post' style='font-size:16px'>";
      echo "<table cellspacing='5' style='padding:5px'>";
      echo "<tr>";
      echo "<td style='width:30%'> Party Net Weight </td>";
      echo "<td style='width:6%'>&nbsp;&nbsp;</td>";
      echo "<td style='width:64%'><input type='number' step='any' name='pw' id='pw' class='pw' style='background-color:black; color:lime;font-weight: bold' value='$pw' readonly></td>";
      echo "</tr>";

      echo "<tr>";
      echo "<td>Actual Net Weight </td>";
      echo "<td>&nbsp;&nbsp;</td>";
      echo "<td><input type='number' step='any' name='aw' id='aw' class='aw' style='background-color:black; color:lime;font-weight: bold' value='$total_wt' readonly></td>";
      echo "</tr></table>";

      
      
      echo '<br><br>';
      echo "<table  style='width:100%; font-size:16px;border:1px solid #000;padding:5px' cellpadding='5'>";
      echo "<thead>";
      echo "<tr>";
        echo "<th style='border-bottom:1px solid #000;border-left:1px solid #000;padding:3px;'>Sr_No</th>";
        echo "<th style='border-bottom:1px solid #000;border-left:1px solid #000;padding:3px;'>Pcs</th>";
        echo "<th style='border-bottom:1px solid #000;border-left:1px solid #000;padding:3px;'>Entry type</th>";
        echo "<th style='border-bottom:1px solid #000;border-left:1px solid #000;padding:3px;'>Weight</th>";
      echo "</tr>";
      echo "</thead>";
      echo "<tbody>";
        $i = 1;
        foreach($pack_data AS $key => $value)
        {

            echo "<tr>";
              echo "<td style='border-bottom:1px solid #000;border-left:1px solid #000;padding:3px;'>".$pack_data[$key]->sr_no."</td>";
              echo "<td style='border-bottom:1px solid #000;border-left:1px solid #000;padding:3px;'>".$pack_data[$key]->pcs."</td>";
              echo "<td style='border-bottom:1px solid #000;border-left:1px solid #000;padding:3px;'>".$pack_data[$key]->entry_type."</td>";
              echo "<td style='border-bottom:1px solid #000;border-left:1px solid #000;padding:3px;'>".$pack_data[$key]->wt."</td>";
              $sum_qty = $sum_qty + $pack_data[$key]->wt;
              $sum_pcs = $sum_pcs + $pack_data[$key]->pcs;

            echo "</tr>";

        }
      echo "<tr>";
        echo "<td>Total</td>";
        echo "<td>".$sum_pcs."</td>";
        echo "<td></td>";
        echo "<td>".$sum_qty."</td>";
      echo "</tr>";

      echo "</tbody>";
      echo "</table>";
     echo "</form>";
    }

    else
    {
      echo "data not found";
    }
  } // end flag $q

  ///end
}


  //function for inward material pieces wise Entry
 public function inward_net_wt(Request $request)
        {
         // error_reporting(0);

          $returned_wt = $total_tare = 0;

          $wo_data = DB::table('inw_inv')
          ->where('status', 'grosswtdone') 
          ->orwhere('status' , 'running')
          ->get();

          $po_data = DB::table('purchase_orders')
                 ->get();
 
          $pending_mso = 0;

          if($request->isMethod('get'))
          {
            return view('inward.inward_net_wt',compact('wo_data','pending_mso','po_data'));
          }
          else
          { 
            //post starts here
            //dd($request);

            $main                  = $request->submit;
            if($main == 'Net Wt = Gross Wt')
            {
             // dd($request);
            $posted_entrytype         = $request->entrytype;
            $posted_inw_id            = $request->pname;
            $posted_purchase_order_id = $request->pocmb;
            $deviceid                 = $request->deviceid;
            $posted_tarerejection     = 0;
            $posted_pcs               = 0;
           

            $posted_entrytypetext = 'Tare';
            

            DB::insert('insert into in_pack_lst (inw_inv_id,sr_no,pcs,wt, status ,entry_type,deviceid , purchase_order_id)
            values(?,?,?,?,?,?,?,?)',
            [$posted_inw_id,1, $posted_pcs,$posted_tarerejection , 'entered', $posted_entrytypetext ,$deviceid , $posted_purchase_order_id]); 
            //////////////////////////////////////////////////////////////////
            
            $inw_data = DB::table('inw_inv')
            ->where('id',$posted_inw_id) 
            ->get();

           
            $actual_net_wt_array         = explode("|", $inw_data[0]->actual_net_wt);   
            $process_status_array        = explode("|" ,$inw_data[0]->process_status );
            $poid_array                  = explode("|", $inw_data[0]->purchase_order_id);
            $actual_gross_wt_array       = explode("|", $inw_data[0]->actual_gross_wt);
            
                          
            $concat_actual_net_wt  = '';
                       
            $concat_process_status = '';

            $actual_gross_wt = 0;

             for($n = 0 ; $n < count($poid_array) ; $n++) 
                {
                   if($posted_purchase_order_id == $poid_array[$n])
                     {
                         $actual_gross_wt  =  $actual_gross_wt_array[$n];                       
                         $concat_actual_net_wt.= $actual_gross_wt.'|';                        
                         $concat_process_status.= 'netwtdone'.'|';
                     }    
                   else
                      {
                        $concat_actual_net_wt.= $actual_net_wt_array[$n].'|';                       
                        $concat_process_status.= $process_status_array[$n].'|'; 
                      }   
                }
                           
            $concat_actual_net_wt_final  =  substr($concat_actual_net_wt , 0, strlen($concat_actual_net_wt)-1);
            $concat_process_status_final = substr($concat_process_status, 0, strlen($concat_process_status)-1);
                          
            $total_actual_net_wt = 0;
              for($a = 0 ; $a < count($poid_array) ; $a++)
                  {
                   $total_actual_net_wt =  $total_actual_net_wt +  $actual_gross_wt_array[$a];
                  }
            
            DB::table('inw_inv')
            ->where('id',$posted_inw_id)
            ->update([
                      'actual_net_wt' =>  $concat_actual_net_wt_final ,                                           
                      'process_status' => $concat_process_status_final,
                      'total_actual_net_wt' => $total_actual_net_wt
                     ]);

           $porder_data = DB::table('purchase_orders')
                          ->where('id',$posted_purchase_order_id)
                          ->get();
           $po_data_item_qty     =  $porder_data[0]->item_qty     ;
           $po_data_Received_qty =  $porder_data[0]->Received_qty ;     
           $po_data_Pending_qty  =  $porder_data[0]->Pending_qty ; 

           $new_received_qty =  $po_data_Received_qty + $actual_gross_wt ;

           $new_pending_qty  = $po_data_item_qty -  $new_received_qty;

           DB::table('purchase_orders')
           ->where('id',$posted_purchase_order_id)
           ->update([
                     'Received_qty' =>  $new_received_qty ,                                           
                     'Pending_qty' => $new_pending_qty,
                     'actual_net_wt' => $new_received_qty,
                     'status' => 'netwtdone'                     
                    ]);
            //////////////////////////////////////////////////////////////////
            
            $inw_data2 = DB::table("inw_inv")
            ->where('id', $posted_inw_id)
            ->get();

            $noofgrosswtrecords2            = count(explode("|" ,$inw_data2[0]->purchase_order_id));                 
            $purchase_order_id_array2       = explode("|" ,$inw_data2[0]->purchase_order_id);   
            $process_status_array2          = explode("|", $inw_data2[0]->process_status);        

            $mcounter = 0;
          
            for($m = 0 ; $m < $noofgrosswtrecords2 ; $m++ )
            {
              if($process_status_array2[$m] == 'netwtdone')
              {
                $mcounter++;
              }
            }  

            if($mcounter == $noofgrosswtrecords2)
            {
              DB::table('inw_inv')
              ->where('id',$posted_inw_id)
              ->update([
                        'status'=>'netwtdone'
              ]);
            }




            //////////////////////////////////////////////////////////////////

            }
            //===========================================================================================================
            if($main == 'submit')
            {
            $posted_entrytype         = $request->entrytype;
            $posted_inw_id            = $request->pname;
            $posted_purchase_order_id = $request->pocmb;
           
            $posted_sr_no             = $request->sr_no;
            $posted_pcs               = $request->pcs;
            $posted_tarerejection     = $request->tarerejection;  
            $posted_net_wt            = $request->net_wt;
            $deviceid                 = $request->deviceid;

           // 'deviceid' => $deviceid
           
            $actual_net_wt = 0;

            $inw_data = DB::table('inw_inv')
            ->where('id',$posted_inw_id) 
            ->get();

            $id                     = $inw_data[0]->id;
            $actual_net_wt_array    = explode("|" ,$inw_data[0]->actual_net_wt);
            $poid_array             = explode("|" ,$inw_data[0]->purchase_order_id);

            for($a = 0 ; $a < count($poid_array) ; $a++)
               {
                 if($poid_array[$a] == $posted_purchase_order_id)  
                       {
                        $actual_net_wt =  $actual_net_wt_array[$a];
                       } 
               }

            $flag = 1;

            if($posted_entrytype == 1)
            {
              $posted_entrytypetext = 'Return';
            }
            if($posted_entrytype == 2)
            {
              $posted_entrytypetext = 'Tare';
            }
            

            $in_pack_data = DB::table('in_pack_lst')
                              ->where('inw_inv_id',$id) 
                              ->where('sr_no', $posted_sr_no)
                              ->where('purchase_order_id', $posted_purchase_order_id)
                              ->where('entry_type', $posted_entrytypetext)
                              ->get();

            $total_tare = 0;
            $returned_wt = 0;
            $actual_net_wt = 0;
            $actual_no_pcs = 0;
            $Tare_Rejection_no_pcs = 0;

            


            $total_tare_array              = explode("|" , $inw_data[0]->total_tare);
            $returned_wt_array             = explode("|" , $inw_data[0]->returned_wt);
            $actual_net_wt_array           = explode("|", $inw_data[0]->actual_net_wt); 
            $actual_gross_wt_array         = explode("|", $inw_data[0]->actual_gross_wt); 
            $actual_no_pcs_array           = explode("|" , $inw_data[0]->actual_no_pcs);
            $Tare_Rejection_no_pcs_array   = explode("|" , $inw_data[0]->Tare_Rejection_no_pcs);
            $poid_array                    = explode("|" ,$inw_data[0]->purchase_order_id);
           

            for($a = 0 ; $a < count($poid_array) ; $a++)
              {
                if($poid_array[$a] == $posted_purchase_order_id)
                  {
                    $total_tare            =  $total_tare_array[$a];
                    $returned_wt           =  $returned_wt_array[$a];
                    $actual_net_wt         =  $actual_net_wt_array[$a];
                    $actual_gross_wt       =  $actual_gross_wt_array[$a];
                    $actual_no_pcs         =  $actual_no_pcs_array[$a];
                    $Tare_Rejection_no_pcs =  $Tare_Rejection_no_pcs_array[$a];

                  }
              }


            if(count($in_pack_data) > 0)
            {
              $ch_wt             = $in_pack_data[0]->wt;    // old value 
              $ch_pcs            = $in_pack_data[0]->pcs;
            
            }  
            else
            {
              $ch_wt  = 0; 
              $ch_pcs = 0;
            }
                 
            
            if($posted_entrytype == '1')
            {
              $text = "Return";
            }
            else
            {
              $text = "Tare";
            }


            $main_child_rec_check_data = DB::table('in_pack_lst')
                                        ->where('inw_inv_id',$id)  
                                        ->where('entry_type', '!=' , 'inward')                                     
                                        ->where('purchase_order_id', $posted_purchase_order_id)
                                        ->where('status', '!=' , 'deleted')
                                        ->get();  

            $child_rec_check_data =  DB::table('in_pack_lst')
                                    ->where('inw_inv_id',$id)
                                    ->where('entry_type', $posted_entrytypetext)
                                    ->where('purchase_order_id', $posted_purchase_order_id)
                                    ->where('status', '!=' , 'deleted')
                                    ->get();  
           // echo "SELECT * FROM in_pack_lst WHERE inw_inv_id = ".$id." entry_type =".$posted_entrytype." AND purchase_order_id =".$posted_purchase_order_id." AND status != 'deleted'";                         
            //echo '<br>';  echo count($child_rec_check_data);      echo '<br>';                                 
            
            if(count($in_pack_data) > 0)  //if record exists for relevant invoice
                              {
                                $flag = 0;
                              }  
                              
                        
            if($posted_tarerejection != 0) // if weight entered is not zero 
                {     
                      if($flag == 0)         //if record exists for relevant invoice in child table 
                      {   
                             //echo 'flag 0';
                             DB::table('in_pack_lst')
                            ->where('id',$in_pack_data[0]->id)     
                            ->where('entry_type', $posted_entrytypetext) 
                            ->where('purchase_order_id', $posted_purchase_order_id)
                            ->where('sr_no', $posted_sr_no)                
                            ->update([
                                      'wt'=>$posted_tarerejection,
                                      'pcs'=>$posted_pcs,  
                                      'deviceid' => $deviceid                                    
                            ]);
                            
                            if($posted_entrytype == 1)
                            {   
                              ////
                            $total_tare = 0;
                            $returned_wt = 0;
                            $actual_net_wt = 0;
                            $actual_no_pcs = 0;
                            $Tare_Rejection_no_pcs = 0;


                            $total_tare_array            = explode("|" , $inw_data[0]->total_tare);
                            $returned_wt_array           = explode("|" , $inw_data[0]->returned_wt);
                            $actual_net_wt_array         = explode("|", $inw_data[0]->actual_net_wt); 
                            $actual_gross_wt_array       = explode("|", $inw_data[0]->actual_gross_wt); 
                            $actual_no_pcs_array         = explode("|" , $inw_data[0]->actual_no_pcs);
                            $Tare_Rejection_no_pcs_array = explode("|" , $inw_data[0]->Tare_Rejection_no_pcs);
                            $poid_array                  = explode("|" ,$inw_data[0]->purchase_order_id);
                            

                            for($a = 0 ; $a < count($poid_array) ; $a++)
                              {
                                if($poid_array[$a] == $posted_purchase_order_id)
                                  {
                                    $total_tare            =  $total_tare_array[$a];
                                    $returned_wt           =  $returned_wt_array[$a];
                                    $actual_net_wt         =  $actual_net_wt_array[$a];
                                    $actual_gross_wt       =  $actual_gross_wt_array[$a];
                                    $actual_no_pcs         =  $actual_no_pcs_array[$a];
                                    $Tare_Rejection_no_pcs =  $Tare_Rejection_no_pcs_array[$a];
                                  }
                              }
                              

                              ////
                              
                                $returned_wt     =  $returned_wt + $ch_wt - $posted_tarerejection;
                               
                                          
                              
                              $actual_net_wt   =  $actual_net_wt + $ch_wt  - $posted_tarerejection;
                              $actual_no_pcs   =  $actual_no_pcs + $ch_pcs - $posted_pcs;
                              

                              $concat_actual_net_wt = '';
                              $concat_returned_wt   = '';
                              $concat_actual_no_pcs = '';
                              $concat_process_status = '';
                              $process_status = '';
                              

                              for($n = 0 ; $n < count($poid_array) ; $n++) 
                                 {
                                  if($posted_purchase_order_id == $poid_array[$n])
                                     {
                                      $concat_actual_net_wt.= $actual_net_wt.'|';
                                      $concat_returned_wt.= $returned_wt.'|';
                                      $concat_actual_no_pcs.= $actual_no_pcs.'|';
                                     
                                     }
                                   else
                                     {
                                      $concat_actual_net_wt.= $actual_net_wt_array[$n].'|';
                                      $concat_returned_wt.= $returned_wt_array[$n].'|';
                                      $concat_actual_no_pcs.= $actual_no_pcs_array[$n].'|';
                                     
                                     }  

                                 }
                                 $concat_actual_net_wt_final =  substr($concat_actual_net_wt, 0, strlen($concat_actual_net_wt)-1);
                                 $concat_returned_wt_final   =  substr($concat_returned_wt, 0, strlen($concat_returned_wt)-1);
                                 $concat_actual_no_pcs_final = substr($concat_actual_no_pcs, 0, strlen($concat_actual_no_pcs)-1);
                                 
                                              
                                                 DB::table('inw_inv')
                                                ->where('id',$id)
                                                ->update([
                                                          'actual_net_wt' =>  $concat_actual_net_wt_final ,
                                                          'returned_wt'=> $concat_returned_wt_final,
                                                          'actual_no_pcs' =>  $concat_actual_no_pcs_final
                                                         
                                                          ]);
                                    
                            }  

                            if($posted_entrytype == 2)
                            {    
                               ////
                             //  echo 'in';
                            $total_tare = 0;
                            $returned_wt = 0;
                            $actual_net_wt = 0;
                            $actual_no_pcs = 0;
                            $Tare_Rejection_no_pcs = 0;


                            $total_tare_array    = explode("|" , $inw_data[0]->total_tare);
                            $returned_wt_array   = explode("|" , $inw_data[0]->returned_wt);
                            $actual_net_wt_array = explode("|", $inw_data[0]->actual_net_wt); 
                            $actual_gross_wt_array = explode("|", $inw_data[0]->actual_gross_wt); 
                            $actual_no_pcs_array = explode("|" , $inw_data[0]->actual_no_pcs);
                            $Tare_Rejection_no_pcs_array = explode("|" , $inw_data[0]->Tare_Rejection_no_pcs);
                            $poid_array             = explode("|" ,$inw_data[0]->purchase_order_id);
                           

                            for($a = 0 ; $a < count($poid_array) ; $a++)
                              {
                                if($poid_array[$a] == $posted_purchase_order_id)
                                  {
                                    $total_tare            =  $total_tare_array[$a];
                                    $returned_wt           =  $returned_wt_array[$a];
                                    $actual_net_wt         =  $actual_net_wt_array[$a];
                                    $actual_gross_wt       =  $actual_gross_wt_array[$a];
                                    $actual_no_pcs         =  $actual_no_pcs_array[$a];
                                    $Tare_Rejection_no_pcs =  $Tare_Rejection_no_pcs_array[$a];
                                  }
                              }
                              
                              


                              $total_tare      = $total_tare - $ch_wt + $posted_tarerejection;
                                         
                              
                              $actual_net_wt   =  $actual_net_wt + $ch_wt - $posted_tarerejection;
                              $actual_no_pcs   =  $actual_no_pcs + $ch_pcs - $posted_pcs;

                              $concat_total_tare = '';
                              $concat_actual_net_wt = '';
                              $concat_actual_no_pcs = '';
                             
                              for($n = 0 ; $n < count($poid_array) ; $n++) 
                                 {
                                  if($posted_purchase_order_id == $poid_array[$n])
                                     {
                                      $concat_actual_net_wt.= $actual_net_wt.'|';
                                      $concat_total_tare.= $total_tare.'|';
                                      $concat_actual_no_pcs.= $actual_no_pcs.'|';
                                     
                                     }
                                   else
                                     {
                                      $concat_actual_net_wt.= $actual_net_wt_array[$n].'|';
                                      $concat_total_tare.= $total_tare_array[$n].'|';
                                      $concat_actual_no_pcs.= $actual_no_pcs_array[$n].'|';
                                    
                                     }  

                                 }
                                 $concat_actual_net_wt_final  =  substr($concat_actual_net_wt , 0, strlen($concat_actual_net_wt)-1);
                                 $concat_total_tare_final     =  substr($concat_total_tare, 0, strlen($concat_total_tare)-1);
                                 $concat_actual_no_pcs_final  = substr($concat_actual_no_pcs, 0, strlen($concat_actual_no_pcs)-1);
                                
                                 DB::table('inw_inv')
                                      ->where('id',$id)
                                      ->update([
                                                'actual_net_wt' => $concat_actual_net_wt_final ,
                                                'total_tare'=> $concat_total_tare_final,
                                                'actual_no_pcs' =>$concat_actual_no_pcs_final
                                              ]);
                                                      
                            }  
                                                    
                                     
                      }
                      else
                      {

                        DB::insert('insert into in_pack_lst (inw_inv_id,sr_no,pcs,wt, status ,entry_type,deviceid , purchase_order_id)
                        values(?,?,?,?,?,?,?,?)',
                        [$id,$posted_sr_no, $posted_pcs,$posted_tarerejection , 'entered', $posted_entrytypetext ,$deviceid , $posted_purchase_order_id]); 
                        
                         ////
                         $total_tare = 0;
                         $returned_wt = 0;
                         $actual_net_wt = 0;
                         $actual_no_pcs = 0;
                         $Tare_Rejection_no_pcs = 0;

                         
                         $total_tare_array            = explode("|" , $inw_data[0]->total_tare);
                         $returned_wt_array           = explode("|" , $inw_data[0]->returned_wt);
                         $actual_net_wt_array         = explode("|", $inw_data[0]->actual_net_wt); 
                         $actual_gross_wt_array       = explode("|", $inw_data[0]->actual_gross_wt); 
                         $actual_no_pcs_array         = explode("|" , $inw_data[0]->actual_no_pcs);
                         $Tare_Rejection_no_pcs_array = explode("|" , $inw_data[0]->Tare_Rejection_no_pcs);
                         $poid_array                  = explode("|" ,$inw_data[0]->purchase_order_id);
                        
                         
                        

                         for($a = 0 ; $a < count($poid_array) ; $a++)
                           {
                             if($poid_array[$a] == $posted_purchase_order_id)
                               {
                                 $total_tare            =  $total_tare_array[$a];
                                 $returned_wt           =  $returned_wt_array[$a];
                                 $actual_net_wt         =  $actual_net_wt_array[$a];
                                 $actual_gross_wt       =  $actual_gross_wt_array[$a];
                                 $actual_no_pcs         =  $actual_no_pcs_array[$a];
                                 $Tare_Rejection_no_pcs =  $Tare_Rejection_no_pcs_array[$a];
                               }
                           }

                           
                           ////

                        if(count($main_child_rec_check_data) <= 0) // for first update query
                        {
                          
                          $concat_actual_net_wt  = '';
                          $concat_actual_no_pcs  = '';
                          $concat_process_status = '';

                          for($n = 0 ; $n < count($poid_array) ; $n++) 
                          {
                            if($posted_purchase_order_id == $poid_array[$n])
                               {
                                $tempcal = abs($actual_gross_wt - $posted_tarerejection); 
                                $concat_actual_net_wt.= ($tempcal).'|';
                                $concat_actual_no_pcs.= ($actual_no_pcs_array[$n]- $posted_pcs).'|';
                              
                               }    
                            else
                               {
                                $concat_actual_net_wt.= $actual_net_wt_array[$n].'|';
                                $concat_actual_no_pcs.= $actual_no_pcs_array[$n].'|';
                               
                               }   
                          }
                           
                          $concat_actual_net_wt_final =  substr($concat_actual_net_wt , 0, strlen($concat_actual_net_wt)-1);
                          $concat_actual_no_pcs_final =  substr($concat_actual_no_pcs, 0, strlen($concat_actual_no_pcs)-1);
                         

                          if($posted_entrytype == 1)
                                {
                                  $returned_wt     =  $posted_tarerejection;

                                  $concat_returned_wt = '';

                                  for($n = 0 ; $n < count($poid_array) ; $n++) 
                                  {
                                    if($posted_purchase_order_id == $poid_array[$n])
                                       {
                                        $concat_returned_wt.= ($returned_wt_array[$n] + $posted_tarerejection).'|';
                                       }
                                    else
                                       {
                                        $concat_returned_wt.= $returned_wt_array[$n].'|';
                                       }   
                                  }  
                                  $concat_returned_wt_final = substr($concat_returned_wt, 0, strlen($concat_returned_wt)-1);
                                 
                                  DB::table('inw_inv')
                                  ->where('id',$id)
                                  ->update([
                                            'actual_net_wt' =>  $concat_actual_net_wt_final ,
                                            'returned_wt'=> $concat_returned_wt_final ,
                                            'actual_no_pcs' =>  $concat_actual_no_pcs_final
                                          ]);

                                         // exit;

                                                 
                                  
                                }
                          if($posted_entrytype == 2)
                                {
                                  $total_tare      =  $posted_tarerejection;

                                  $concat_total_tare = '';

                                  for($n = 0 ; $n < count($poid_array) ; $n++) 
                                  {
                                    if($posted_purchase_order_id == $poid_array[$n])
                                       {
                                        $concat_total_tare.= ($total_tare_array[$n] + $posted_tarerejection).'|';
                                       }
                                    else
                                       {
                                        $concat_total_tare.= $total_tare_array[$n].'|';
                                       }   
                                  }      
                                  $concat_total_tare_final =  substr($concat_total_tare, 0, strlen($concat_total_tare)-1);  

                                  DB::table('inw_inv')
                                     ->where('id',$id)
                                     ->update([
                                               'actual_net_wt' => $concat_actual_net_wt_final ,
                                               'total_tare'=> $concat_total_tare_final ,
                                               'actual_no_pcs' =>  $concat_actual_no_pcs_final
                                             ]);

                                                                 
                                }  
                                
                        }
                        else
                        {
                          
                           //=====================================================================
                           if($posted_entrytype == 1)
                           {  
                             $concat_returned_wt   = '';
                             $concat_actual_net_wt = '';
                             $concat_actual_no_pcs = '';
                            

                             for($n = 0 ; $n < count($poid_array) ; $n++) 
                                  {
                                    if($posted_purchase_order_id == $poid_array[$n])
                                       {
                                        $concat_returned_wt.=   abs($returned_wt_array[$n] + $posted_tarerejection).'|';
                                        $concat_actual_net_wt.= abs($actual_net_wt_array[$n]  - $posted_tarerejection).'|';
                                        $concat_actual_no_pcs.= abs($actual_no_pcs_array[$n]  -$posted_pcs).'|';
                                        
                                      }
                                    else
                                       {
                                        $concat_returned_wt.= $returned_wt_array[$n].'|';
                                        $concat_actual_net_wt.= $actual_net_wt_array[$n].'|';
                                        $concat_actual_no_pcs.= $actual_no_pcs_array[$n].'|';
                                       
                                       }   
                                  }   
                                  $concat_returned_wt_final    = substr($concat_returned_wt, 0, strlen($concat_returned_wt)-1);
                                  $concat_actual_net_wt_final  = substr($concat_actual_net_wt, 0, strlen($concat_actual_net_wt)-1);
                                  $concat_actual_no_pcs_final = substr($concat_actual_no_pcs, 0 , strlen($concat_actual_no_pcs)-1);
                                 
                                                DB::table('inw_inv')
                                               ->where('id',$id)
                                               ->update([
                                                         'actual_net_wt' =>  $concat_actual_net_wt_final ,
                                                         'returned_wt'=> $concat_returned_wt_final,
                                                         'actual_no_pcs' => $concat_actual_no_pcs_final
                                                       ]);
                                    

                           }  
   
                           if($posted_entrytype == 2)
                           {   

                            
                           
                             $concat_total_tare   = '';
                             $concat_actual_net_wt = '';
                             $concat_actual_no_pcs = '';
                           

                             for($n = 0 ; $n < count($poid_array) ; $n++) 
                                  {
                                    if($posted_purchase_order_id == $poid_array[$n])
                                       {
                                        $concat_total_tare.=   abs($total_tare_array[$n] + $posted_tarerejection).'|';
                                        $concat_actual_net_wt.= abs($actual_net_wt_array[$n]  - $posted_tarerejection).'|';
                                        $concat_actual_no_pcs.= abs($actual_no_pcs_array[$n]  -$posted_pcs).'|';
                                       
                                       }
                                    else
                                       {
                                        $concat_total_tare.= $total_tare_array[$n].'|';
                                        $concat_actual_net_wt.= $actual_net_wt_array[$n].'|';
                                        $concat_actual_no_pcs.= $actual_no_pcs_array[$n].'|';
                                        
                                       }   
                                  } 
                                

                                  $concat_total_tare_final    = substr($concat_total_tare, 0, strlen($concat_total_tare)-1);
                                  $concat_actual_net_wt_final  = substr($concat_actual_net_wt, 0, strlen($concat_actual_net_wt)-1);
                                  $concat_actual_no_pcs_final = substr($concat_actual_no_pcs, 0 , strlen($concat_actual_no_pcs)-1);
                                 
                                  DB::table('inw_inv')
                                     ->where('id',$id)
                                     ->update([
                                               'actual_net_wt' => $concat_actual_net_wt_final ,
                                               'total_tare'=> $concat_total_tare_final,
                                               'actual_no_pcs' => $concat_actual_no_pcs_final
                                             ]);
                                                      
                           }                          
                           

                           //=====================================================================
                        }
                        

                      }  
                      
                }
            else{   // if weight entered is zero 
                    if($flag == 0)         //if record exists for relevant invoice  
                    { 
                             
                          
                            DB::table('in_pack_lst')
                            ->where('id',$in_pack_data[0]->id)
                            ->update([
                                      'sr_no' => '0',
                                      'status'=>'deleted',
                                      
                            ]); 
                            
                            $check_poid_recs = DB::table('in_pack_lst')
                                  ->where('inw_inv_id',$id)
                                  ->where('status','!=', 'deleted')
                                  ->where('entry_type',$posted_entrytypetext)   
                                  ->where('purchase_order_id', $posted_purchase_order_id)  
                                  ->orderby('id', 'ASC')
                                  ->get();

                            if(count($check_poid_recs) > 0)
                            {
                              $i=1;
                              foreach($check_poid_recs AS $key => $value)
                                  {
                                    DB::table('in_pack_lst')
                                    ->where('id',$check_poid_recs[$key]->id)
                                    ->update([
                                              'sr_no'=>$i
          
                                    ]);
                                    $i++;

                                  }  
                            }   
                            
                            //////////////////////////////////////////////////////////////
                            $final_tare_rejection = 0;

                           

                            //////////////////////////////////////////////////////////////

                          // if rejection or tare is deleted then net wet and actual no of increase
                          $concat_actual_net_wt  = '';
                          $concat_actual_no_pcs  = ''; 
                          $concat_returned_wt = '';
                          $concat_total_tare = '';
                        

                          $inw_data = DB::table('inw_inv')
                          ->where('id',$posted_inw_id) 
                          ->get();   

                          $total_tare_array            = explode("|" , $inw_data[0]->total_tare);
                          $returned_wt_array           = explode("|" , $inw_data[0]->returned_wt);
                          $actual_net_wt_array         = explode("|", $inw_data[0]->actual_net_wt); 
                          $actual_gross_wt_array       = explode("|", $inw_data[0]->actual_gross_wt); 
                          $actual_no_pcs_array         = explode("|" , $inw_data[0]->actual_no_pcs);
                          $Tare_Rejection_no_pcs_array = explode("|" , $inw_data[0]->Tare_Rejection_no_pcs);
                          $poid_array                  = explode("|" , $inw_data[0]->purchase_order_id);
                          

                          for($a = 0 ; $a < count($poid_array) ; $a++)
                          {
                              if($poid_array[$a] == $posted_purchase_order_id)
                                {
                                  $concat_actual_net_wt.= ($actual_net_wt_array[$a] + $ch_wt).'|';
                                  $concat_actual_no_pcs.= ($actual_no_pcs_array[$a] + $ch_pcs).'|'; 
                                  

                                  if($posted_entrytype == 1)
                                    {
                                      $concat_returned_wt.= ($returned_wt_array[$a]- $ch_wt).'|';   
                                    } 
                                  else
                                    {
                                      $concat_total_tare.=($total_tare_array[$a]-$ch_wt).'|';
                                    }                                   
                                }
                              else
                                {
                                  $concat_actual_net_wt.= ($actual_net_wt_array[$a]).'|';
                                  $concat_actual_no_pcs.= ($actual_no_pcs_array[$a]).'|'; 
                                                              

                                  if($posted_entrytype == 1)//return
                                    {
                                      $concat_returned_wt.= ($returned_wt_array[$a]).'|';   
                                    } 
                                  else // tare
                                    {
                                      $concat_total_tare.=($total_tare_array[$a]).'|';
                                    }                               
                                }  
                          }
                          
                          $concat_actual_net_wt_final  = substr($concat_actual_net_wt, 0, strlen($concat_actual_net_wt)-1);
                          $concat_actual_no_pcs_final = substr($concat_actual_no_pcs, 0 , strlen($concat_actual_no_pcs)-1);
                         
                          if($posted_entrytype == 1)
                          {
                            $concat_returned_wt_final   = substr($concat_returned_wt , 0 , strlen($concat_returned_wt) - 1);
                          }
                          else
                          {
                            $concat_total_tare_final    = substr($concat_total_tare, 0, strlen($concat_total_tare)-1);
                          }
                            
                            //////////////////////////////////////////////////////////////
                           
                            
                            if($posted_entrytype == 1)
                            {
                              DB::table('inw_inv')
                              ->where('id',$id)
                              ->update([
                                        'actual_net_wt' => $concat_actual_net_wt_final ,
                                        'returned_wt'=> $concat_returned_wt_final,                                       
                                        'actual_no_pcs' => $concat_actual_no_pcs_final    
                                      ]);
                            }
                            if($posted_entrytype == 2)
                            {
                              DB::table('inw_inv')
                              ->where('id',$id)
                              ->update([
                                        'actual_net_wt' => $concat_actual_net_wt_final ,
                                        'total_tare'=> $concat_total_tare_final ,                                     
                                        'actual_no_pcs' => $concat_actual_no_pcs_final    
                                      ]);
                            }
                          
                    }
                    
                } 
                
               //===========================================sum of tare and rejection====================================
              
               $totaltare_rejection =  DB::table('inw_inv')
                                       ->where('id',$id)
                                       ->get();

              // $fetched_rejection = $totaltare_rejection[0]->returned_wt ;
              // $fetched_tare      = $totaltare_rejection[0]->total_tare ; 

              $fetched_rejection = 0;
              $fetched_tare = 0;
              $total = 0;


              $Tare_Rejection_no_pcs_array = explode('|', $totaltare_rejection[0]->Tare_Rejection_no_pcs);
              $poid_array                  = explode('|', $totaltare_rejection[0]->purchase_order_id);
              $returned_wt_array           = explode('|',$totaltare_rejection[0]->returned_wt);
              $total_tare_array            = explode('|',$totaltare_rejection[0]->total_tare);
              $actual_net_wt_array         =  explode('|',$totaltare_rejection[0]->actual_net_wt);


             // print_r($returned_wt_array); echo '<br>';
             // print_r($total_tare_array);echo '<br>';

              $concat_tare_rejection_no_pcs = '';

              for($a = 0 ; $a < count($poid_array) ; $a++)
                          {
                              if($poid_array[$a] == $posted_purchase_order_id)
                                {
                                 // echo 'in calculation <br>';
                                  $fetched_rejection = $returned_wt_array[$a];
                                  $fetched_tare      = $total_tare_array[$a];
                                  $total             = (float)$fetched_rejection + (float)$fetched_tare;
                                  $concat_tare_rejection_no_pcs.= $total.'|';
                                }
                              else
                                {
                                  $concat_tare_rejection_no_pcs.= $Tare_Rejection_no_pcs_array[$a].'|';
                                }  
                          }     
                          $concat_tare_rejection_no_pcs_final = substr($concat_tare_rejection_no_pcs , 0 , strlen($concat_tare_rejection_no_pcs) - 1);
             
              $total_actual_net_wt = 0;
              for($a = 0 ; $a < count($poid_array) ; $a++)
                  {
                    $total_actual_net_wt = $total_actual_net_wt +  $actual_net_wt_array[$a];
                  }
                          DB::table('inw_inv')
                          ->where('id',$id)
                          ->update([
                                    'Tare_Rejection_no_pcs' => $concat_tare_rejection_no_pcs_final ,
                                    'total_actual_net_wt' => $total_actual_net_wt ]);            

              /*  DB::table('inw_inv')
                            ->where('id',$id)
                            ->update([
                                      'Tare_Rejection_no_pcs' => $fetched_rejection + $fetched_tare]); */

              //========================================================================================================

              }
                if($main =='Stop')     //on submit insert record into in_pack_lst table
                { 
                   ///================================================================
                   $posted_inw_id      = $request->pname;
                   $purchase_order_id  = $request->pocmb;
            
                  $inw_data = DB::table("inw_inv")
                              ->where('id', $posted_inw_id)
                              ->get();

                  $noofgrosswtrecords            = count(explode("|" ,$inw_data[0]->purchase_order_id));                 
                  $purchase_order_id_array       = explode("|" ,$inw_data[0]->purchase_order_id);   
                  $process_status_array          = explode("|", $inw_data[0]->process_status);
                  $actual_net_wt_array           = explode("|", $inw_data[0]->actual_net_wt);

                  $current_actual_net_wt = 0;
                  $concat_process_status = '';

                  for($n = 0 ; $n < $noofgrosswtrecords ; $n++) 
                      {                               
                        if($purchase_order_id == $purchase_order_id_array[$n])
                          {
                            $concat_process_status.= 'netwtdone'.'|'; 
                            $current_actual_net_wt =  $actual_net_wt_array[$n]; 
                          }
                        else
                          {                                         
                            $concat_process_status.= $process_status_array[$n].'|';
                          }                           
                      }
                $concat_process_status_final  = substr($concat_process_status , 0 , strlen($concat_process_status)-1);   
                
                
                

                

                //===================================================================
                DB::table('inw_inv')
                ->where('id',$posted_inw_id)
                ->update([
                          'process_status'=>$concat_process_status_final
                ]);
                
                $porder_data = DB::table('purchase_orders')
                          ->where('id',$purchase_order_id)
                          ->get();
                $po_data_item_qty     =  $porder_data[0]->item_qty     ;
                $po_data_Received_qty =  $porder_data[0]->Received_qty ;     
                $po_data_Pending_qty  =  $porder_data[0]->Pending_qty ; 

                $new_received_qty =  $po_data_Received_qty + $current_actual_net_wt ;

                $new_pending_qty  = $po_data_item_qty -  $new_received_qty;

                DB::table('purchase_orders')
                ->where('id',$purchase_order_id)
                ->update([
                          'Received_qty' =>  $new_received_qty ,                                           
                          'Pending_qty' => $new_pending_qty,
                          'actual_net_wt' => $new_received_qty,
                          'status' => 'netwtdone'
                        ]);

                ///==========================================================================

                $inw_data2 = DB::table("inw_inv")
                        ->where('id', $posted_inw_id)
                        ->get();

                $noofgrosswtrecords2            = count(explode("|" ,$inw_data2[0]->purchase_order_id));                 
                $purchase_order_id_array2       = explode("|" ,$inw_data2[0]->purchase_order_id);   
                $process_status_array2          = explode("|", $inw_data2[0]->process_status);        

                $mcounter = 0;
               
                for($m = 0 ; $m < $noofgrosswtrecords2 ; $m++ )
                {
                   if($process_status_array2[$m] == 'netwtdone')
                   {
                    $mcounter++;
                   }
                }  

                if($mcounter == $noofgrosswtrecords2)
                {
                  DB::table('inw_inv')
                  ->where('id',$posted_inw_id)
                  ->update([
                            'status'=>'netwtdone'
                  ]);
                }

                   


                  ///=================================================================

                 

                  /* $fetch_inw_data             =  DB::table('inw_inv')
                                                  ->where('id',$posted_inw_id)
                                                  ->get();

                  $fcounter = count(explode('|', $fetch_inw_data[0]->purchase_order_id));   
                  $fetched_actual_net_wt_array     = explode('|', $fetch_inw_data[0]->actual_net_wt); 
                  $fetched_purchase_order_id_array = explode('|', $fetch_inw_data[0]->purchase_order_id);                        
                  for($m = 0 ; $m < $fcounter ; $m++ ) 
                  {                               
                      $fetched_actual_net_wt      =  $fetched_actual_net_wt_array[$m];// $fetch_inw_data[0]->actual_net_wt;   
                      
                      $fetched_purchase_order_id	=  $fetched_purchase_order_id_array[$m];//$fetch_inw_data[0]->purchase_order_id	;

                      $fetch_po_data              = DB::table('purchase_orders')
                                                    ->where('id',$fetched_purchase_order_id)
                                                    ->get();
                      $fetched_Received_qty       = $fetch_po_data[0]->Received_qty ;

                      $fetched_item_qty           = $fetch_po_data[0]->item_qty;
                      
                      $summed_qty                 = $fetched_Received_qty +  $fetched_actual_net_wt;

                      $item_qty                   = $fetch_po_data[0]->item_qty;

                      $Pending_qty                =  $item_qty - $summed_qty;

                      DB::table('purchase_orders')
                      ->where('id',$fetched_purchase_order_id)
                      ->update([ 'Received_qty' => $summed_qty , 'Pending_qty' =>$Pending_qty  ]);
                  } */

                } 

                return \App::make('redirect')->back();     

          }//post ends here

        }

 //=========================================================================================================================================================  
public function getctualGrossWt(Request $request)
{
  $q      = intval($request->q);
  $inw_id = intval($request->q);

  $grosswt_data = DB::table('inw_inv')
  ->where('id', $q) 
  ->get();

  //echo $temp_actual_gross_wt = $grosswt_data[0]->actual_gross_wt;

  echo $grosswt_data;
} 
//===============================================================================================     
public function get_InwardNetwtSerialNo(Request $request)
{
  $q     = intval($request->q);
  $etype = $request->etype;
  $poid  = $request->poid;

  if($etype == 1)
    {
      $text = 'Return';
    }
  if($etype == 2)
    {
      $text = 'Tare';
    }  
   

  $Max_sr_no_qry = DB::select(DB::raw("SELECT MAX(`sr_no`) as 'MAXSRNO' FROM `in_pack_lst` WHERE status != 'deleted' AND entry_type ='".$text."' AND inw_inv_id = ".$q." AND purchase_order_id =".$poid));

  $max_sr_no     = $Max_sr_no_qry[0]->MAXSRNO;      
  
  echo  $max_sr_no + 1;
} 

//===========================================================================================================================================================
function get_InwardSerialNoWt(Request $request)
{
  $q     = intval($request->q);

  $etype = $request->etype;
  $inw_inv_id = intval($request->id);

  if($etype == 1)
    {
      $text = 'Return';
    }
  if($etype == 2)
    {
      $text = 'Tare';
    }  

   $fetch_wt_qry = DB::select(DB::raw("SELECT wt FROM `in_pack_lst` WHERE status != 'deleted' AND inw_inv_id = '".$inw_inv_id."' AND entry_type ='".$text."' AND  sr_no = ".$q)); 

   echo $fetch_wt_qry[0]->wt;

  }
//===========================================================================================================================================================
public function get_InwardSerialNo(Request $request)
{
  $q     = intval($request->q);
  $inwid = intval($request->inwid);

  $Max_sr_no_qry = DB::select(DB::raw("SELECT MAX(`sr_no`) as 'MAXSRNO' FROM `in_pack_lst` WHERE status != 'deleted' AND entry_type ='inward' AND inw_inv_id = ".$inwid." AND purchase_order_id =".$q));

  $max_sr_no     = $Max_sr_no_qry[0]->MAXSRNO;      
  
  echo  $max_sr_no + 1;

}

//===============================================================================================================
public function inwardupdate(Request $request , $id)
{
  error_reporting(0);

  $inwid  = $id;

  $sundry_data =  DB::table('sundry_debtors')
                      ->leftjoin('purchase_orders', 'purchase_orders.party_id', '=', 'sundry_debtors.id')
                      ->where('purchase_orders.status','pending')
                      ->select('sundry_debtors.*', 'purchase_orders.status')
                      ->groupBy('sundry_debtors.party_name')
                      ->get();
                       

  $wo_data = DB::table('inw_inv')
      ->where('status', 'pending')
      ->get();

  
  
    
    /*   ->leftJoin('sundry_debtors', 'purchase_orders.party_id','=','sundry_debtors.id')
                                  ->select('purchase_orders.*', 'purchase_orders.id as poid' ,'sundry_debtors.party_name')
                                  ->where('purchase_orders.status','pending') */
  $fetch_party_pos = DB::select(DB::raw("SELECT * FROM purchase_orders WHERE party_id IN(SELECT inw_inv.party_id FROM inw_inv WHERE id =".$id.")"));                               
  
  $current_inw_inv = DB::table('inw_inv')
                    ->leftJoin('purchase_orders', 'purchase_orders.id','=','inw_inv.purchase_order_id') 
                    ->select('purchase_orders.item', 'purchase_orders.item_qty' , 'purchase_orders.item_rate' , 'inw_inv.*')
                    ->where('inw_inv.id', $id)
                    ->get();
  $PO_data = DB::table('purchase_orders')
                 ->where('party_id',$current_inw_inv[0]->party_id)
                 ->get();    

  $fsun_data  = DB::table('sundry_debtors')
                 ->where('id','=',$current_inw_inv[0]->party_id)
                 ->get();    
           
  if($request->isMethod('get'))
      {
        return view('inward.inwardupdate',compact('fsun_data','PO_data', 'wo_data','current_inw_inv' , 'id' , 'fetch_party_pos' , 'sundry_data'));
      } 
  else{
             //new code starts here
             $main=$request->submit;
             //On Done Insert record into inw_inv table
             if($main=='Save')
             {
              $party_id          = $request->post_party_id;
              $pname             = $request->p_name;
           
              $inv_no            = $request->inv_no;
              $date              = $request->Date;

              $user_CGST = $request->CGST ;
              $user_SGST = $request->SGST ;
              $user_IGST = $request->IGST ;
              $user_entered_finaltotal = $request->finaltotal;
              $user_entered_grandtotal = $request->grandtotal;

              $row_count = $request->post_row_count;
              $row_count = $row_count-1;                
     

             $concat_purchase_order_id.= '';
             $concat_netwt.= '';
             $concat_grosswt.= '';
             $concat_pcs.= '';
             $concat_rate.= '';
             $concat_description.= '';
             $concat_subtotal.= '';
             $concat_ratehidden = '';
             $concat_hsn_code = '';
             $final_total_qty = 0;
             $final_total = 0;
             $difference_found = '';
             $temp_final_total = 0;
             $temp_grand_total = 0;

               for ($i = 1; $i <= $row_count; $i++)
               {
   
                     if(($i < $row_count && $row_count > 1) )
                     {
                       $concat_purchase_order_id.= $request->pocmb[$i].'|';
                       $concat_hsn_code.= $request->hsn_code[$i].'|';
                       $concat_netwt.= $request->netwt[$i].'|';
                       $concat_grosswt.= $request->grosswt[$i].'|';
                       $concat_pcs.= $request->pcs[$i].'|';
                       $concat_rate.= $request->rate[$i].'|';                           
                       $concat_description.= $request->description[$i].'|';
                       $concat_subtotal.=$request->subtotal[$i].'|'; 
                       $concat_ratehidden.= $request->ratehidden[$i].'|';

                       $final_total = $final_total + $request->subtotal[$i];

                       $final_total_qty = $final_total_qty + $request->netwt[$i];

                       $temp_subtotal = $request->rate[$i] * $request->netwt[$i]; 
                          if($request->rate[$i] != $request->ratehidden[$i])
                          {
                            $difference_found.= 'rate_'.$concat_purchase_order_id.',';
                          }
                          
                          if($temp_subtotal != $request->subtotal[$i])
                          {
                            $difference_found.= 'subtotal_'.$concat_purchase_order_id.',';
                          }

                      $temp_final_total = $temp_final_total + $request->subtotal[$i];  

                     }
                     else
                     {
                       $concat_purchase_order_id.= $request->pocmb[$i];
                       $concat_hsn_code.= $request->hsn_code[$i];
                       $concat_netwt.= $request->netwt[$i];
                       $concat_grosswt.= $request->grosswt[$i];
                       $concat_pcs.= $request->pcs[$i];
                       $concat_rate.= $request->rate[$i];
                       $concat_description.= $request->description[$i];
                       $concat_subtotal.=$request->subtotal[$i];
                       $concat_ratehidden.= $request->ratehidden[$i];
                       $final_total = $final_total + $request->subtotal[$i];
                       $final_total_qty = $final_total_qty + $request->netwt[$i];

                       $temp_subtotal = $request->rate[$i] * $request->netwt[$i]; 
                          if($request->rate[$i] != $request->ratehidden[$i])
                          {
                            $difference_found.= 'rate_'.$concat_purchase_order_id.',';
                          }                              
                          if($temp_subtotal != $request->subtotal[$i])
                          {
                            $difference_found.= 'subtotal_'.$concat_purchase_order_id.',';
                          }
                          $temp_final_total = $temp_final_total + $request->subtotal[$i]; 

                     } 
               }

               if($user_entered_finaltotal !=  $temp_final_total)
                 {
                  $difference_found.= 'final_total'.',';
                 }
              
               //gst calculaton starts here
                 
               $sun_data  = DB::table('sundry_debtors')
                      ->where('party_name','=',$pname)
                      ->get();

                                                    //getting party detail
                $address = $sun_data[0]->Address;
                $gst_no  = $sun_data[0]->GST;
                $city    = $sun_data[0]->city;
                $state   = $sun_data[0]->state;
                $pin     = $sun_data[0]->pincode;

                $codeg    = substr($sun_data[0]->GST,0,2);
                

                //calculating gst according to state
                if($codeg == '24')
                {
                  $rate_g = "9%";
                  $tax1 = (9 * $user_entered_finaltotal) / 100;
                  $tax1= round($tax1);
                  $rate_T = $tax1 + $tax1;
                  $rate_T1 = $tax1 + $tax1;
                  $tax1 = $this->moneyFormatIndia($tax1);
                  $rate_T =  $this->moneyFormatIndia($rate_T);
                  $gst = array($tax1,$tax1);
                  $gname = array("SGST","CGST");
                  $tax = array("Central Tax","State Tax");
                  $pers = round(($user_entered_finaltotal * 9) / 100);
                  $perc = round(($user_entered_finaltotal * 9) / 100);
                  $peri = 0;
                  $final_tot = ($user_entered_finaltotal +   $pers +   $perc +$peri);

                  $cgst_diff   = abs($user_CGST - $tax1);
                  $sgst_diff   = abs($user_SGST - $tax1);

                  if($tax1 != $user_CGST &&  $cgst_diff > 1)
                  {
                    $difference_found.= 'CGST'.',';
                  }
                  if($tax1 != $user_SGST && $sgst_diff > 1)
                  {
                    $difference_found.= 'SGST'.',';
                  }
                  


                }
                else
                {
                  $rate_g = "18%";
                  $tax1 = (18 * $user_entered_finaltotal) / 100;
                  $tax1= round($tax1);
                  $rate_T = $tax1;
                  $rate_T1 = $tax1;
                  $tax1 =  $this->moneyFormatIndia($tax1);
                  $rate_T =  $this->moneyFormatIndia($rate_T);
                  $gst = array($tax1);
                  $gname = array("IGST");
                  $tax = array("Integrated Tax");
                  $pers =0;
                  $perc =0;
                  $peri =  round(($user_entered_finaltotal * 18) / 100);
                  $final_tot = ($user_entered_finaltotal +   $pers +   $perc + $peri);

                  $igst_diff = abs($user_IGST - $tax1);

                    if($tax1 != $user_IGST || $igst_diff > 1)
                    {
                      $difference_found.= 'IGST'.',';
                    }
                }
               //gst calculaton ends here
               $gst_total = 0;
               if($codeg == '24')
                  {
                    $temp_grand_total = $user_entered_finaltotal + $user_CGST + $user_SGST;
                    $gst_total        =  $user_CGST + $user_SGST;
                  }
               else
                  {
                    $temp_grand_total =  $user_entered_finaltotal + $user_IGST;
                    $gst_total        = $user_IGST;
                  } 

                  $grand_total_diff = abs($temp_grand_total - $user_entered_grandtotal);
                  
               if($temp_grand_total != $user_entered_grandtotal && $grand_total_diff > 1) 
                 {
                  $difference_found.= 'GrandTotal'.',';
                 }  

                 /* DB::insert('insert into inw_inv (inv_no,date, party_name,party_id,purchase_order_id,party_net_wt,party_gross_wt,item_description,status,party_no_pcs,po_rate,inw_inv_rate,sub_total,final_total,final_total_qty,gst,final_amount , Difference_Found, hsn_code , CGSTamt , SGSTamt , 	IGSTamt)
                 values(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',                         
                      [ $inv_no, $date , $pname ,  $party_id , $concat_purchase_order_id , $concat_netwt ,  $concat_grosswt , $concat_description ,'pending' , $concat_pcs , $concat_ratehidden , $concat_rate , $concat_subtotal , $user_entered_finaltotal,$final_total_qty,$gst_total,$user_entered_grandtotal , $difference_found , $concat_hsn_code , $user_CGST , $user_SGST , $user_IGST]);       
                */

                $difference_found_final =   substr($difference_found, 0, strlen($difference_found)-1);
                $user_entered_Description1 =  $request->Description1;
                  $user_entered_Description2 =  $request->Description2;
                  $user_entered_Value1       =  $request->Value1;
                  $user_entered_Value2       =  $request->Value2;
                  $user_entered_value_added_final_total = $request->ValueAddedFinalTotal;
                  $user_entered_vROUNDOFF    =  $request->ROUNDOFF;

                  if($user_entered_Description1 == '')
                     {
                      $user_entered_Description1 = 'NA';
                     }
                  if($user_entered_Description2 == '')
                     {
                      $user_entered_Description2 = 'NA';
                     }   

                  if($user_entered_Value1 == '') 
                      {
                        $user_entered_Value1 = 0;
                      }
                  if($user_entered_Value2 == '') 
                      {
                        $user_entered_Value2 = 0;
                      }

                 DB::table('inw_inv')
                 ->where('id',$inwid)
                 ->update([
                           'inv_no'=>$inv_no,
                           'date'=>$date,
                           'party_name'=>$pname,
                           'party_id' => $party_id,
                           'purchase_order_id' => $concat_purchase_order_id,
                           'party_net_wt' =>$concat_netwt,
                           'party_gross_wt' =>$concat_grosswt,
                           'item_description' =>$concat_description,
                           'party_no_pcs'=> $concat_pcs,
                           'inw_inv_rate'=> $concat_rate,
                           'sub_total'=>$concat_subtotal,  
                           'final_total'=> $user_entered_finaltotal,
                           'final_total_qty' => $final_total_qty,
                           'gst'=> $rate_T1,
                           'final_amount' =>$user_entered_grandtotal, 
                           'Difference_Found' =>$difference_found_final,
                           'hsn_code' => $concat_hsn_code,
                           'CGSTamt' => $user_CGST, 
                           'SGSTamt' => $user_SGST, 	
                           'IGSTamt' => $user_IGST,
                           'description1' => $user_entered_Description1,
                           'description2' => $user_entered_Description2,
                           'value1' =>  $user_entered_Value1,
                           'value2' =>  $user_entered_Value2,
                           'value_added_final_total' => $user_entered_value_added_final_total,
                           'round_off' => $user_entered_vROUNDOFF
                 ]);   
             


               /* //dd($request);

               $party_id          = $request->post_party_id;
               $pname             = $request->p_name;
              /// $purchase_order_id = $request->POcmb;
               $inv_no            = $request->inv_no;
               $date              = $request->Date;

               $user_entered_finaltotal = $request->finaltotal;

              $row_count = $request->post_row_count;
              $row_count = $row_count-1;                
      

              $concat_purchase_order_id.= '';
              $concat_netwt.= '';
              $concat_grosswt.= '';
              $concat_pcs.= '';
              $concat_rate.= '';
              $concat_description.= '';
              $concat_subtotal.= '';
              $concat_ratehidden = '';
              $final_total_qty = 0;
              $final_total = 0;
              $difference_found = '';

                for ($i = 1; $i <= $row_count; $i++)
                {
    
                      if(($i < $row_count && $row_count > 1) )
                      {
                        $concat_purchase_order_id.= $request->pocmb[$i].'|';
                        $concat_netwt.= $request->netwt[$i].'|';
                        $concat_grosswt.= $request->grosswt[$i].'|';
                        $concat_pcs.= $request->pcs[$i].'|';
                        $concat_rate.= $request->rate[$i].'|';                           
                        $concat_description.= $request->description[$i].'|';
                        $concat_subtotal.=$request->subtotal[$i].'|'; 
                        $concat_ratehidden.= $request->ratehidden[$i].'|';
                        $final_total = $final_total + $request->subtotal[$i];

                        $final_total_qty = $final_total_qty + $request->netwt[$i];

                        $temp_subtotal = $request->rate[$i] * $request->netwt[$i]; 
                           if($request->rate[$i] != $request->ratehidden[$i])
                           {
                             $difference_found.= 'rate_'.$concat_purchase_order_id.',';
                           }
                           
                           if($temp_subtotal != $request->subtotal[$i])
                           {
                             $difference_found.= 'subtotal_'.$concat_purchase_order_id.',';
                           }
                      }
                      else
                      {
                        $concat_purchase_order_id.= $request->pocmb[$i];
                        $concat_netwt.= $request->netwt[$i];
                        $concat_grosswt.= $request->grosswt[$i];
                        $concat_pcs.= $request->pcs[$i];
                        $concat_rate.= $request->rate[$i];
                        $concat_description.= $request->description[$i];
                        $concat_subtotal.=$request->subtotal[$i];
                        $concat_ratehidden.= $request->ratehidden[$i];
                        $final_total = $final_total + $request->subtotal[$i];
                        $final_total_qty = $final_total_qty + $request->netwt[$i];

                        $temp_subtotal = $request->rate[$i] * $request->netwt[$i]; 
                           if($request->rate[$i] != $request->ratehidden[$i])
                           {
                             $difference_found.= 'rate_'.$concat_purchase_order_id.',';
                           }                              
                           if($temp_subtotal != $request->subtotal[$i])
                           {
                             $difference_found.= 'subtotal_'.$concat_purchase_order_id.',';
                           }
                      } 
                }

                if($final_total !=  $user_entered_finaltotal)
                  {
                   $difference_found.= 'final_total'.',';
                  }
               
                //gst calculaton starts here
                  
                $sun_data  = DB::table('sundry_debtors')
                       ->where('party_name','=',$pname)
                       ->get();

                                                     //getting party detail
                 $address = $sun_data[0]->Address;
                 $gst_no  = $sun_data[0]->GST;
                 $city    = $sun_data[0]->city;
                 $state   = $sun_data[0]->state;
                 $pin     = $sun_data[0]->pincode;


                 $code = substr($gst_no,0,2);

                 //calculating gst according to state
                 if($codeg == '24')
                 {
                   $rate_g = "9%";
                   $tax1 = (9 * $user_entered_finaltotal) / 100;
                   $tax1= round($tax1);
                   $rate_T = $tax1 + $tax1;
                   $rate_T1 = $tax1 + $tax1;
                   $tax1 = $this->moneyFormatIndia($tax1);
                   $rate_T =  $this->moneyFormatIndia($rate_T);
                   $gst = array($tax1,$tax1);
                   $gname = array("SGST","CGST");
                   $tax = array("Central Tax","State Tax");
                   $pers = round(($user_entered_finaltotal * 9) / 100);
                   $perc = round(($user_entered_finaltotal * 9) / 100);
                   $peri = 0;
                   $final_tot = ($user_entered_finaltotal +   $pers +   $perc +$peri);
                 }
                 else
                 {
                   $rate_g = "18%";
                   $tax1 = (18 * $user_entered_finaltotal) / 100;
                   $tax1= round($tax1);
                   $rate_T = $tax1;
                   $rate_T1 = $tax1;
                   $tax1 =  $this->moneyFormatIndia($tax1);
                   $rate_T =  $this->moneyFormatIndia($rate_T);
                   $gst = array($tax1);
                   $gname = array("IGST");
                   $tax = array("Integrated Tax");
                   $pers =0;
                   $perc =0;
                   $peri =  round(($user_entered_finaltotal * 18) / 100);
                   $final_tot = ($user_entered_finaltotal +   $pers +   $perc + $peri);
                 }
                //gst calculaton ends here
                DB::table('inw_inv')
                    ->where('id',$inwid)
                    ->update([
                              'inv_no'=>$inv_no,
                              'date'=>$date,
                              'party_name'=>$pname,
                              'party_id' => $party_id,
                              'purchase_order_id' => $concat_purchase_order_id,
                              'party_net_wt' =>$concat_netwt,
                              'party_gross_wt' =>$concat_grosswt,
                              'item_description' =>$concat_description,
                              'party_no_pcs'=> $concat_pcs,
                              'inw_inv_rate'=> $concat_rate,
                              'sub_total'=>$concat_subtotal,  
                              'final_total'=> $user_entered_finaltotal,
                              'final_total_qty' => $final_total_qty,
                              'gst'=> $rate_T1,
                              'final_amount' => $final_tot, 
                              'Difference_Found' =>$difference_found
                    ]);
 */
                    echo "<script>window.location.replace('/Inward/inwardlist');</script>";
             }
               
             
             //new code ends here


      }          
}

//===============================================================================================


public function gw_ajax(request $request , $inv_id , $poid , $dev_id)
{
 // dd($request);
  if ($request->isMethod('get'))
  {
    return view('inward.gwform' , compact('inv_id', 'poid' , 'dev_id'));
  }  
}

//19-07-2023:Anjali Omkar:Submit gross weight with ajax
//================================================================================================
public function gw_create_post(request $request)
{

  $posted_inw_id      = $request->inv_id;
  $purchase_order_id  =  $request->poid;
  $deviceid           = $request->devid;
  $sr_no              = $request->sr_no;
  $pcs                = $request->pcs;
  $wt                 = $request->wt;

   //code starts 
   /* $posted_inw_id  = $request->pname;
   $pcs               = $request->pcs;
   $sr_no             = $request->sr_no;
   $wt                = $request->wt;
   $deviceid          = $request->deviceid;
   $purchase_order_id = $request->pocmb; */

   $inw_data = DB::table('inw_inv')
   ->where('id',$posted_inw_id) 
   ->get();


   $id               = $inw_data[0]->id;  
   $status           = $inw_data[0]->status;
   $total_wt         = $inw_data[0]->total_wt;
   $actual_gross_wt  = $inw_data[0]->actual_gross_wt;
   $total_bundle     = $inw_data[0]->total_bundle;           

   $flag = 1;

   $in_pack_data = DB::table('in_pack_lst')
                     ->where('inw_inv_id',$id) 
                     ->where('sr_no', $sr_no)
                     ->where('entry_type','inward')
                     ->where('purchase_order_id', $purchase_order_id)
                     ->get();

   $check_invoice_data = DB::table('in_pack_lst')
                       ->where('inw_inv_id',$id) 
                       ->where('entry_type','inward')
                       ->where('purchase_order_id', $purchase_order_id)
                       ->get();
   
   
   if(count($in_pack_data) > 0)  //if record exists for relevant invoice
     {
       $flag = 0;
     } 
                     
   if($wt != 0) // if weight entered is not zero 
     {
           if($flag == 0)         //sr no  exists  
           {   
               DB::table('in_pack_lst')
               ->where('id',$in_pack_data[0]->id)     
               ->where('entry_type','inward')   
               ->where('purchase_order_id', $purchase_order_id)              
               ->update([
                         'wt'=>$wt,
                         'pcs'=>$pcs,
                         'deviceid' => $deviceid
               ]);

               

              
               $noofgrosswtrecords            = count(explode("|" ,$inw_data[0]->purchase_order_id));                 
               $purchase_order_id_array       = explode("|" ,$inw_data[0]->purchase_order_id);   
               $actual_gross_wt_array         = explode("|" , $inw_data[0]->actual_gross_wt)  ; 
               $final_pcs_array               = explode("|", $inw_data[0]->actual_no_pcs);
              

               $concat_actual_gross_wt = '';
               $concat_actual_no_pcs   = '';
               

               for($n = 0 ; $n < $noofgrosswtrecords ; $n++) 
                  {
                   
                   $temp_actual_gross_wt = 0;
                   $temp_final_pcs = 0;

                   if($purchase_order_id == $purchase_order_id_array[$n])
                       {
                         $ch_wt   = $in_pack_data[0]->wt;
                         $ch_pcs  = $in_pack_data[0]->pcs;  

                         $temp_actual_gross_wt        = (float)$actual_gross_wt_array[$n] - $ch_wt; 
                         $temp_actual_gross_wt        = $temp_actual_gross_wt + $wt;

                         $temp_final_pcs       = (float)$final_pcs_array[$n] - $ch_pcs;
                         $temp_final_pcs       = $temp_final_pcs + $pcs;

                         $concat_actual_gross_wt.= $temp_actual_gross_wt.'|';
                         $concat_actual_no_pcs.= $temp_final_pcs.'|';
                         


                       }
                   else{
                         $t1 = (float)$actual_gross_wt_array[$n];
                         $t2 = (float)$final_pcs_array[$n];
                         $concat_actual_gross_wt.= $t1.'|';
                         $concat_actual_no_pcs.= $t2.'|';
                         
                       }    
                  }

                 $concat_actual_gross_wt_final =  substr($concat_actual_gross_wt, 0, strlen($concat_actual_gross_wt)-1);
                 $concat_actual_no_pcs_final   =  substr($concat_actual_no_pcs, 0, strlen($concat_actual_no_pcs)-1);
                
                 DB::table('inw_inv')
                         ->where('id',$id)
                         ->update([
                                   'actual_gross_wt' => $concat_actual_gross_wt_final,                                            
                                   'actual_no_pcs' => $concat_actual_no_pcs_final, 
                                   'status' => 'running'
                         ]);

                  

           }  
           else                   //sr no does not exist  
           {
               DB::insert('insert into in_pack_lst (inw_inv_id, sr_no, pcs, wt, status ,	entry_type,deviceid,purchase_order_id)
                           values(?,?,?,?,?,?,?,?)',
                           [$id, $sr_no, $pcs, $wt , 'entered' , 'inward' ,  $deviceid , $purchase_order_id]); 

                                       

               $noofgrosswtrecords            = count(explode("|" ,$inw_data[0]->purchase_order_id));  echo '<br>';                 
               $purchase_order_id_array       = explode("|" ,$inw_data[0]->purchase_order_id);   
               $actual_gross_wt_array         = explode("|" , $inw_data[0]->actual_gross_wt)  ; 
               $final_pcs_array               = explode("|", $inw_data[0]->actual_no_pcs);
               

               $concat_actual_gross_wt = '';
               $concat_actual_no_pcs   = '';
               
            
             
               if(count($check_invoice_data) > 0) // if child record exists for this p order for this inw_inv
               {
                 $temp_actual_gross_wt = 0;
                 $temp_final_pcs = 0;

                       for($n = 0 ; $n < $noofgrosswtrecords ; $n++) 
                       {
                         
                             if($purchase_order_id == $purchase_order_id_array[$n])
                               {
                                 $temp_actual_gross_wt = (float)$actual_gross_wt_array[$n] + (float)$wt;
                                 $temp_final_pcs       = (float)$final_pcs_array[$n] + (float)$pcs;  
                                 
                                   $concat_actual_gross_wt.= $temp_actual_gross_wt.'|';
                                   $concat_actual_no_pcs.= $temp_final_pcs.'|';
                                                                           
                                                                 
                               }
                             else
                               {
                                   $t1 = (float)$actual_gross_wt_array[$n];
                                   $t2 = (float)$final_pcs_array[$n];
                                   $concat_actual_gross_wt.= $t1.'|';
                                   $concat_actual_no_pcs.= $t2.'|';
                                   
                                 
                               }  

                               
                       }
                       $concat_actual_gross_wt_final =  substr($concat_actual_gross_wt, 0, strlen($concat_actual_gross_wt)-1);
                       $concat_actual_no_pcs_final   =  substr($concat_actual_no_pcs, 0, strlen($concat_actual_no_pcs)-1);
                      
                       
                       DB::table('inw_inv')
                         ->where('id',$id)
                         ->update([
                                   'actual_gross_wt' => $concat_actual_gross_wt_final,                                            
                                   'actual_no_pcs' =>$concat_actual_no_pcs_final,
                                   'status' => 'running'
                         ]);
               }
               else // update after first insert query in child table
               {
                     $temp_actual_gross_wt = 0;
                     $temp_final_pcs = 0;
                     
                   //  echo '<br>';
                   //  echo 'actual_gross_wt_array'.count($actual_gross_wt_array); echo '<br>';
                       for($n = 0 ; $n < $noofgrosswtrecords ; $n++) 
                       {
                        
                             if($purchase_order_id == $purchase_order_id_array[$n])
                               {
                                 $temp_actual_gross_wt =  (float)$wt;
                                 $temp_final_pcs       =  (float)$pcs;  
                                 
                                   $concat_actual_gross_wt.= $temp_actual_gross_wt.'|';
                                   $concat_actual_no_pcs.= $temp_final_pcs.'|';
                                     
                               }
                               else
                               {
                                
                                 $t1 = (float)$actual_gross_wt_array[$n];
                                 $t2 = (float)$final_pcs_array[$n];
                                 $concat_actual_gross_wt.= $t1.'|';
                                 $concat_actual_no_pcs.= $t2.'|';
                                
                               }  
                 
                       }

                     //  exit;

                        $concat_actual_gross_wt_final =  substr($concat_actual_gross_wt, 0, strlen($concat_actual_gross_wt)-1);
                        $concat_actual_no_pcs_final   =  substr($concat_actual_no_pcs, 0, strlen($concat_actual_no_pcs)-1);
                        
                        DB::table('inw_inv')
                         ->where('id',$id)
                         ->update([
                                   'actual_gross_wt' => $concat_actual_gross_wt_final,                                            
                                   'actual_no_pcs' =>$concat_actual_no_pcs_final,                                                                                     
                                   'status' => 'running'
                         ]);
               }  
                   
           }
     }  
   else        // if weight entered is zero 
     {
       if($flag == 0)         //if record exists for relevant invoice  
          {  
                    DB::table('in_pack_lst')
                   ->where('id',$in_pack_data[0]->id)
                   ->update([
                             'sr_no'=>'0',
                             'status'=>'deleted'
                   ]);

                   $check_poid_recs = DB::table('in_pack_lst')
                         ->where('inw_inv_id',$id)
                         ->where('status','!=', 'deleted')
                         ->where('entry_type','inward')   
                         ->where('purchase_order_id', $purchase_order_id)  
                         ->orderby('id', 'ASC')
                         ->get();

                   if(count($check_poid_recs) > 0)
                   {
                     $i=1;
                     foreach($check_poid_recs AS $key => $value)
                         {
                           DB::table('in_pack_lst')
                           ->where('id',$check_poid_recs[$key]->id)
                           ->update([
                                     'sr_no'=>$i
 
                           ]);
                           $i++;

                         }  
                   }   
                   
                   ///////////////

               


               $ch_wt           = $in_pack_data[0]->wt;
               $ch_pcs          = $in_pack_data[0]->pcs;

               $noofgrosswtrecords            = count(explode("|" ,$inw_data[0]->purchase_order_id));  echo '<br>';                 
               $purchase_order_id_array       = explode("|" ,$inw_data[0]->purchase_order_id);   
               $actual_gross_wt_array         = explode("|" , $inw_data[0]->actual_gross_wt)  ; 
               $final_pcs_array               = explode("|", $inw_data[0]->actual_no_pcs);
               

               $concat_actual_gross_wt = '';
               $concat_actual_no_pcs   = '';
             

               for($n = 0 ; $n < $noofgrosswtrecords ; $n++) 
                  {
                   
                   $temp_actual_gross_wt = 0;
                   $temp_final_pcs = 0;

                   if($purchase_order_id == $purchase_order_id_array[$n])
                       {
                         $temp_actual_gross_wt = (float)$actual_gross_wt_array[$n]- $ch_wt;
                         $temp_final_pcs       = (float)$final_pcs_array[$n]-$ch_pcs;
                         $concat_actual_gross_wt.= $temp_actual_gross_wt.'|';
                         $concat_actual_no_pcs.= $temp_final_pcs.'|';
                        

                       }
                   else{
                           $t1 = (float)$actual_gross_wt_array[$n];
                           $t2 = (float)$final_pcs_array[$n];
                           $concat_actual_gross_wt.= $t1.'|';
                           $concat_actual_no_pcs.= $t2.'|';
                           
                       }
                  }     
                  
                  $concat_actual_gross_wt_final =  substr($concat_actual_gross_wt, 0, strlen($concat_actual_gross_wt)-1);
                  $concat_actual_no_pcs_final   =  substr($concat_actual_no_pcs, 0, strlen($concat_actual_no_pcs)-1);
                

                   ///////////////

                   DB::table('inw_inv')
                   ->where('id',$id)
                   ->update([
                             'actual_gross_wt' => $concat_actual_gross_wt_final,
                             'actual_no_pcs' =>  $concat_actual_no_pcs_final,
                             
                   ]);


          }                     
           
     } 

     return response()->json([
      'fail' => false,
      'redirect_url' => url('Inward')
      ]);
    





 //code ends


  
}

//=================================================================================================

public function gw_create(request $request)
{
 // dd($request);
  if ($request->isMethod('get'))
  {
    return view('inward.gwform' , compact('inv_id', 'poid' , 'dev_id'));
  }
  
  //return view('inward.gwform');
}

//===========================================================================================
        
public function inwardEntry(Request $request) // actual gross weight entry
{
      error_reporting(0);

      $wo_data = DB::table('inw_inv')
      ->where('status', 'pending')
      ->orwhere('status', 'running')
      ->get(); 

      $latest_inv_no_data = DB::table('in_pack_lst')
                            ->where('entry_type', 'inward')
                            ->where('status', 'entered')
                            ->orderby('id','desc')
                            ->take(1)
                            ->get();

      $latest_po_details = DB::table('purchase_orders')  
                           ->where('id', $latest_inv_no_data[0]->purchase_order_id )
                           ->get();              


      // print_r($latest_inv_no_data);                     

      $in_pack_list = DB::table('in_pack_lst')
      ->where('inw_inv_id',$wo_data[0]->id)
      ->get();

      $latest_sr_no = count($in_pack_list);

      $po_data = DB::table('purchase_orders')
                 ->get();       

      if($request->isMethod('get'))
      {
        //return view('inward.entry',compact('wo_data','latest_sr_no','po_data'));
        return view('inward.ajax',compact('wo_data','latest_sr_no','po_data', 'latest_inv_no_data' , 'latest_po_details'));
      }   
      else
      {
        $main=$request->submit;
       
       
 /*          if($main =='submit')     //on submit insert record into in_pack_lst table
          {
            $posted_inw_id = $request->pname;
            $pcs           = $request->pcs;
            $sr_no         = $request->sr_no;
            $wt            = $request->wt;
            $deviceid      = $request->deviceid;
            $purchase_order_id = $request->pocmb;

            $inw_data = DB::table('inw_inv')
            ->where('id',$posted_inw_id) 
            ->get();


            $id               = $inw_data[0]->id;
           // $p_wt             = $inw_data[0]->party_wt;
            $status           = $inw_data[0]->status;
            $total_wt         = $inw_data[0]->total_wt;
            $actual_gross_wt  = $inw_data[0]->actual_gross_wt;
            $total_bundle     = $inw_data[0]->total_bundle;           

            $flag = 1;

            $in_pack_data = DB::table('in_pack_lst')
                              ->where('inw_inv_id',$id) 
                              ->where('sr_no', $sr_no)
                              ->where('entry_type','inward')
                              ->where('purchase_order_id', $purchase_order_id)
                              ->get();

            $check_invoice_data = DB::table('in_pack_lst')
                                ->where('inw_inv_id',$id) 
                                ->where('entry_type','inward')
                                ->where('purchase_order_id', $purchase_order_id)
                                ->get();
            
            
            if(count($in_pack_data) > 0)  //if record exists for relevant invoice
              {
                $flag = 0;
              } 
                              
            if($wt != 0) // if weight entered is not zero 
              {
                    if($flag == 0)         //sr no  exists  
                    {   
                        DB::table('in_pack_lst')
                        ->where('id',$in_pack_data[0]->id)     
                        ->where('entry_type','inward')   
                        ->where('purchase_order_id', $purchase_order_id)              
                        ->update([
                                  'wt'=>$wt,
                                  'pcs'=>$pcs,
                                  'deviceid' => $deviceid
                        ]);

                        

                       
                        $noofgrosswtrecords            = count(explode("|" ,$inw_data[0]->purchase_order_id));                 
                        $purchase_order_id_array       = explode("|" ,$inw_data[0]->purchase_order_id);   
                        $actual_gross_wt_array         = explode("|" , $inw_data[0]->actual_gross_wt)  ; 
                        $final_pcs_array               = explode("|", $inw_data[0]->actual_no_pcs);
                       

                        $concat_actual_gross_wt = '';
                        $concat_actual_no_pcs   = '';
                        

                        for($n = 0 ; $n < $noofgrosswtrecords ; $n++) 
                           {
                            
                            $temp_actual_gross_wt = 0;
                            $temp_final_pcs = 0;

                            if($purchase_order_id == $purchase_order_id_array[$n])
                                {
                                  $ch_wt   = $in_pack_data[0]->wt;
                                  $ch_pcs  = $in_pack_data[0]->pcs;  

                                  $temp_actual_gross_wt        = (float)$actual_gross_wt_array[$n] - $ch_wt; 
                                  $temp_actual_gross_wt        = $temp_actual_gross_wt + $wt;

                                  $temp_final_pcs       = (float)$final_pcs_array[$n] - $ch_pcs;
                                  $temp_final_pcs       = $temp_final_pcs + $pcs;

                                  $concat_actual_gross_wt.= $temp_actual_gross_wt.'|';
                                  $concat_actual_no_pcs.= $temp_final_pcs.'|';
                                  


                                }
                            else{
                                  $t1 = (float)$actual_gross_wt_array[$n];
                                  $t2 = (float)$final_pcs_array[$n];
                                  $concat_actual_gross_wt.= $t1.'|';
                                  $concat_actual_no_pcs.= $t2.'|';
                                  
                                }    
                           }

                          $concat_actual_gross_wt_final =  substr($concat_actual_gross_wt, 0, strlen($concat_actual_gross_wt)-1);
                          $concat_actual_no_pcs_final   =  substr($concat_actual_no_pcs, 0, strlen($concat_actual_no_pcs)-1);
                         
                          DB::table('inw_inv')
                                  ->where('id',$id)
                                  ->update([
                                            'actual_gross_wt' => $concat_actual_gross_wt_final,                                            
                                            'actual_no_pcs' => $concat_actual_no_pcs_final, 
                                            'status' => 'running'
                                  ]);

                           

                    }  
                    else                   //sr no does not exist  
                    {
                        DB::insert('insert into in_pack_lst (inw_inv_id, sr_no, pcs, wt, status ,	entry_type,deviceid,purchase_order_id)
                                    values(?,?,?,?,?,?,?,?)',
                                    [$id, $sr_no, $pcs, $wt , 'entered' , 'inward' ,  $deviceid , $purchase_order_id]); 

                                                

                        $noofgrosswtrecords            = count(explode("|" ,$inw_data[0]->purchase_order_id));  echo '<br>';                 
                        $purchase_order_id_array       = explode("|" ,$inw_data[0]->purchase_order_id);   
                        $actual_gross_wt_array         = explode("|" , $inw_data[0]->actual_gross_wt)  ; 
                        $final_pcs_array               = explode("|", $inw_data[0]->actual_no_pcs);
                        

                        $concat_actual_gross_wt = '';
                        $concat_actual_no_pcs   = '';
                        
                     
                      
                        if(count($check_invoice_data) > 0) // if child record exists for this p order for this inw_inv
                        {
                          $temp_actual_gross_wt = 0;
                          $temp_final_pcs = 0;

                                for($n = 0 ; $n < $noofgrosswtrecords ; $n++) 
                                {
                                  
                                      if($purchase_order_id == $purchase_order_id_array[$n])
                                        {
                                          $temp_actual_gross_wt = (float)$actual_gross_wt_array[$n] + (float)$wt;
                                          $temp_final_pcs       = (float)$final_pcs_array[$n] + (float)$pcs;  
                                          
                                            $concat_actual_gross_wt.= $temp_actual_gross_wt.'|';
                                            $concat_actual_no_pcs.= $temp_final_pcs.'|';
                                                                                    
                                                                          
                                        }
                                      else
                                        {
                                            $t1 = (float)$actual_gross_wt_array[$n];
                                            $t2 = (float)$final_pcs_array[$n];
                                            $concat_actual_gross_wt.= $t1.'|';
                                            $concat_actual_no_pcs.= $t2.'|';
                                            
                                          
                                        }  

                                        
                                }
                                $concat_actual_gross_wt_final =  substr($concat_actual_gross_wt, 0, strlen($concat_actual_gross_wt)-1);
                                $concat_actual_no_pcs_final   =  substr($concat_actual_no_pcs, 0, strlen($concat_actual_no_pcs)-1);
                               
                                
                                DB::table('inw_inv')
                                  ->where('id',$id)
                                  ->update([
                                            'actual_gross_wt' => $concat_actual_gross_wt_final,                                            
                                            'actual_no_pcs' =>$concat_actual_no_pcs_final,
                                            'status' => 'running'
                                  ]);
                        }
                        else // update after first insert query in child table
                        {
                              $temp_actual_gross_wt = 0;
                              $temp_final_pcs = 0;
                              
                            //  echo '<br>';
                            //  echo 'actual_gross_wt_array'.count($actual_gross_wt_array); echo '<br>';
                                for($n = 0 ; $n < $noofgrosswtrecords ; $n++) 
                                {
                                 
                                      if($purchase_order_id == $purchase_order_id_array[$n])
                                        {
                                          $temp_actual_gross_wt =  (float)$wt;
                                          $temp_final_pcs       =  (float)$pcs;  
                                          
                                            $concat_actual_gross_wt.= $temp_actual_gross_wt.'|';
                                            $concat_actual_no_pcs.= $temp_final_pcs.'|';
                                              
                                        }
                                        else
                                        {
                                         
                                          $t1 = (float)$actual_gross_wt_array[$n];
                                          $t2 = (float)$final_pcs_array[$n];
                                          $concat_actual_gross_wt.= $t1.'|';
                                          $concat_actual_no_pcs.= $t2.'|';
                                         
                                        }  
                          
                                }

                              //  exit;

                                 $concat_actual_gross_wt_final =  substr($concat_actual_gross_wt, 0, strlen($concat_actual_gross_wt)-1);
                                 $concat_actual_no_pcs_final   =  substr($concat_actual_no_pcs, 0, strlen($concat_actual_no_pcs)-1);
                                 
                                 DB::table('inw_inv')
                                  ->where('id',$id)
                                  ->update([
                                            'actual_gross_wt' => $concat_actual_gross_wt_final,                                            
                                            'actual_no_pcs' =>$concat_actual_no_pcs_final,                                                                                     
                                            'status' => 'running'
                                  ]);
                        }  
                            
                    }
              }  
            else        // if weight entered is zero 
              {
                if($flag == 0)         //if record exists for relevant invoice  
                   {  
                             DB::table('in_pack_lst')
                            ->where('id',$in_pack_data[0]->id)
                            ->update([
                                      'sr_no'=>'0',
                                      'status'=>'deleted'
                            ]);

                            $check_poid_recs = DB::table('in_pack_lst')
                                  ->where('inw_inv_id',$id)
                                  ->where('status','!=', 'deleted')
                                  ->where('entry_type','inward')   
                                  ->where('purchase_order_id', $purchase_order_id)  
                                  ->orderby('id', 'ASC')
                                  ->get();

                            if(count($check_poid_recs) > 0)
                            {
                              $i=1;
                              foreach($check_poid_recs AS $key => $value)
                                  {
                                    DB::table('in_pack_lst')
                                    ->where('id',$check_poid_recs[$key]->id)
                                    ->update([
                                              'sr_no'=>$i
          
                                    ]);
                                    $i++;

                                  }  
                            }   
                            
                            ///////////////

                        


                        $ch_wt           = $in_pack_data[0]->wt;
                        $ch_pcs          = $in_pack_data[0]->pcs;

                        $noofgrosswtrecords            = count(explode("|" ,$inw_data[0]->purchase_order_id));  echo '<br>';                 
                        $purchase_order_id_array       = explode("|" ,$inw_data[0]->purchase_order_id);   
                        $actual_gross_wt_array         = explode("|" , $inw_data[0]->actual_gross_wt)  ; 
                        $final_pcs_array               = explode("|", $inw_data[0]->actual_no_pcs);
                        

                        $concat_actual_gross_wt = '';
                        $concat_actual_no_pcs   = '';
                      

                        for($n = 0 ; $n < $noofgrosswtrecords ; $n++) 
                           {
                            
                            $temp_actual_gross_wt = 0;
                            $temp_final_pcs = 0;

                            if($purchase_order_id == $purchase_order_id_array[$n])
                                {
                                  $temp_actual_gross_wt = (float)$actual_gross_wt_array[$n]- $ch_wt;
                                  $temp_final_pcs       = (float)$final_pcs_array[$n]-$ch_pcs;
                                  $concat_actual_gross_wt.= $temp_actual_gross_wt.'|';
                                  $concat_actual_no_pcs.= $temp_final_pcs.'|';
                                 

                                }
                            else{
                                    $t1 = (float)$actual_gross_wt_array[$n];
                                    $t2 = (float)$final_pcs_array[$n];
                                    $concat_actual_gross_wt.= $t1.'|';
                                    $concat_actual_no_pcs.= $t2.'|';
                                    
                                }
                           }     
                           
                           $concat_actual_gross_wt_final =  substr($concat_actual_gross_wt, 0, strlen($concat_actual_gross_wt)-1);
                           $concat_actual_no_pcs_final   =  substr($concat_actual_no_pcs, 0, strlen($concat_actual_no_pcs)-1);
                         

                            ///////////////

                            DB::table('inw_inv')
                            ->where('id',$id)
                            ->update([
                                      'actual_gross_wt' => $concat_actual_gross_wt_final,
                                      'actual_no_pcs' =>  $concat_actual_no_pcs_final,
                                      
                            ]);


                   }                     
                    
              } 

              return \App::make('redirect')->back();
          }   */
          //
          if($main=='Stop')
        	{
            $posted_inw_id     = $request->pname;
            $purchase_order_id = $request->pocmb;
            
            $inw_data = DB::table("inw_inv")
                        ->where('id', $posted_inw_id)
                        ->get();

            $noofgrosswtrecords            = count(explode("|" ,$inw_data[0]->purchase_order_id));                 
            $purchase_order_id_array       = explode("|" ,$inw_data[0]->purchase_order_id);   
            $process_status_array          = explode("|", $inw_data[0]->process_status);
            $concat_process_status = '';

            for($n = 0 ; $n < $noofgrosswtrecords ; $n++) 
                {                               
                  if($purchase_order_id == $purchase_order_id_array[$n])
                    {
                      $concat_process_status.= 'grosswtdone'.'|';   
                    }
                  else
                    {                                         
                      $concat_process_status.= $process_status_array[$n].'|';
                    }                           
                }
                $concat_process_status_final  = substr($concat_process_status , 0 , strlen($concat_process_status)-1);   
                
                DB::table('inw_inv')
                ->where('id',$posted_inw_id)
                ->update([
                          'process_status'=>$concat_process_status_final
                ]);

                DB::table('purchase_orders')
                ->where('id',$purchase_order_id)
                ->update([ 'status' => 'grosswtdone']);

                ///==========================================================================

                $inw_data2 = DB::table("inw_inv")
                        ->where('id', $posted_inw_id)
                        ->get();

                $noofgrosswtrecords2            = count(explode("|" ,$inw_data2[0]->purchase_order_id));                 
                $purchase_order_id_array2       = explode("|" ,$inw_data2[0]->purchase_order_id);   
                $process_status_array2          = explode("|", $inw_data2[0]->process_status);        

                $mcounter = 0;
               
                for($m = 0 ; $m < $noofgrosswtrecords2 ; $m++ )
                {
                   if($process_status_array2[$m] == 'grosswtdone')
                   {
                    $mcounter++;
                   }
                }  

                if($mcounter == $noofgrosswtrecords2)
                {
                  DB::table('inw_inv')
                  ->where('id',$posted_inw_id)
                  ->update([
                            'status'=>'grosswtdone'
                  ]);
                }

                      
            /* DB::table('inw_inv')
              ->where('id',$posted_inw_id)
              ->update([
                        'status'=>'grosswtdone'
              ]); */
              return \App::make('redirect')->back();			
        	}
         
      }
}
//getting party wise data on party name selection
    public function partydata(Request $request)// display all bundle details records at right side
    {
      $q     = intval($request->q); // poid
      $inwid = intval($request->inwid);

        if($q != "" && $inwid !='')
        {

          $flag=1;
        	$g=1;
        	$sum_qty=0;
        	$sum_pcs=0;

          $data = DB::table('inw_inv')
                ->where('id',$inwid)                     
                ->get();

            $id       = $data[0]->id;
        	/*	$pw       = $data[0]->party_gross_wt;
        		$total_wt = $data[0]->total_wt;
        		$rw       = round(($pw - $total_wt) , 2); */

            $noofgrosswtrecords            = count(explode("|" ,$data[0]->purchase_order_id));                   
            $purchase_order_id_array       = explode("|" ,$data[0]->purchase_order_id);   
            $actual_gross_wt_array         = explode("|" , $data[0]->actual_gross_wt)  ; 
            $final_pcs_array               = explode("|", $data[0]->actual_no_pcs);
            $party_gross_wt_array          = explode("|", $data[0]->party_gross_wt);        

            $concat_actual_gross_wt = '';
            $concat_actual_no_pcs   = '';

            for($n = 0 ; $n < $noofgrosswtrecords ; $n++) 
               {                
                if($q == $purchase_order_id_array[$n])
                  {
                    $pw = $party_gross_wt_array[$n];
                    $total_wt =  $actual_gross_wt_array[$n];
                  }
             }

             $rw       = round(($pw - $total_wt) , 2);

            $pack_data = DB::table('in_pack_lst')
                        ->where('inw_inv_id',$id)
                        ->where('entry_type','inward')
                        ->where('purchase_order_id', $q)  
                        ->where('status' , '!=' , 'deleted')
                        ->orderBy('sr_no','DESC')
                        ->get();
            if(count($pack_data) > 0)
            {
              $flag=0;
            }


        	if($flag == 0)
        	{
        		echo"<form method='post' style='font-size:16px'>";
            echo "<table cellspacing='5' style='padding:5px'>";
            echo "<tr>";
            echo "<td style='width:30%'> Party Weight </td>";
            echo "<td style='width:6%'>&nbsp;&nbsp;</td>";
            echo "<td style='width:64%'><input type='number' step='0.001' name='pw' id='pw' class='pw' style='background-color:black; color:lime;font-weight: bold' value='$pw' readonly></td>";
            echo "</tr>";

            echo "<tr>";
            echo "<td>Entered Weight </td>";
            echo "<td>&nbsp;&nbsp;</td>";
            echo "<td><input type='number' step='0.001' name='aw' id='aw' class='aw' style='background-color:black; color:lime;font-weight: bold' value='$total_wt' readonly></td>";
            echo "</tr>";

            echo "<tr>";
            echo "<td> Remain Weight </td>";
            echo "<td>&nbsp;&nbsp;</td>";
            echo "<td><input type='number' step='0.001' name='rw' id='rw' class='rw' style='background-color:black; color:lime;font-weight: bold' value='$rw'  readonly></td>";
            echo "</tr>";
            echo "</table>"; 
            
            echo '<br>';
        		echo "<table  style='width:100%; font-size:16px;border:1px solid #000;padding:5px' cellpadding='5'>";
            echo "<thead>";
        		echo "<tr>";
        			echo "<th style='border-bottom:1px solid #000;border-left:1px solid #000;padding:3px;'>Sr_No</th>";
        			echo "<th style='border-bottom:1px solid #000;border-left:1px solid #000;padding:3px;'>Pcs</th>";
        			echo "<th style='border-bottom:1px solid #000;border-left:1px solid #000;padding:3px;'>Net WT</th>";
        		echo "</tr>";
            echo "</thead>";
            echo "<tbody>";
        			foreach($pack_data AS $key => $value)
        			{

        					echo "<tr>";
        						echo "<td style='border-bottom:1px solid #000;border-left:1px solid #000;padding:3px;'>".$pack_data[$key]->sr_no."</td>";
        						echo "<td style='border-bottom:1px solid #000;border-left:1px solid #000;padding:3px;'>".$pack_data[$key]->pcs."</td>";
        						echo "<td style='border-bottom:1px solid #000;border-left:1px solid #000;padding:3px;'>".$pack_data[$key]->wt."</td>";
        						$sum_qty = $sum_qty + $pack_data[$key]->wt;
        						$sum_pcs = $sum_pcs + $pack_data[$key]->pcs;

                   /*  DB::table('inw_inv')
                      ->where('id',$pack_data[$key]->inw_inv_id)
                      ->update([
                                'total_wt'=>$sum_qty,
                                'total_bundle'=>$sum_pcs,
                                'max_sr_no'=>$pack_data[$key]->sr_no
                      ]); */

        					echo "</tr>";

        			}
        		echo "<tr>";
        			echo "<td>Total</td>";
        			echo "<td>".$sum_pcs."</td>";
        			echo "<td>".$sum_qty."</td>";
        		echo "</tr>";

            echo "</tbody>";
        		echo "</table>";
        	 echo "</form>";
        	}

        	else
        	{
        		echo "data not found";
        	}
        } // end flag $q
}//end partydata function
//================================================================================================================
public function insert_weight_entry(request $request)
    {
      //weight , deviceid , screen_name , batch_no ,  vcompo , vempty_param
   //xmlhttp.open("GET","/Inward/insert_weight_entry?weight=" + weight + "&devid=" + deviceid + "&screen=" + screen_name + "&pinv_id=" + vinv_id + "&poid=" + vpoid + "&table_name=" + 'in_pack_lst'  ,true);
      $sensor_weight = $request->weight;
      $deviceid      = $request->devid;
      $screen        = $request->screen;
      $pinv_id       = $request->pinv_id;
      $poid         = $request->poid;
      $table_name    = $request->table_name;
  
  //Anjali Omkar:27-09-2024:Insert weight in weight_entry table
 
  $result = DB::insert('insert into weight_entry 
  (
      weighing_scale_no, 
      parameter1, 
      parameter2, 
      parameter3, 
      sensor_weight, 
      manual_weight,
      table_name
  )
  values 
  (
      ?, ?, ?, ?, ?, ?,?
  )
  ', 
  [
    $deviceid,
    $screen,
    $pinv_id,                                             
    $poid, 
    $sensor_weight,
    '0',
    $table_name

  ]);

  echo $result ? '1' : '0';

    }

}//end controller

?>