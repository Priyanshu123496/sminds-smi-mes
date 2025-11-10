<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

//Route::get('get', '/AccessDenied', function(){return view('AccessDenied.AccessDenied');});

Auth::routes();

Route::group(['middleware' => ['auth']], function ()
 {

      Route::match(['get', 'post'],'/home', 'SalesController@index')->middleware('ShopfloorM');

      Route::match(['get', 'post'],'/', 'SalesController@index')->middleware('ShopfloorM');

      //Route::view(‘uri’, ‘folder_name.view_name’)

      Route::view('/Dashboard', 'shopfloor.Shopfloorhome');


      Route::get('/ERP', 'erpController@index')->name('ERP');
      Route::get('/Manufacture', 'manufactureController@index')->name('Manufacturing');

          Route::match(['get', 'post'], 'laravel-send-custom-email', 'EmailController@customEmail');
          Route::group(['prefix' => 'lead_module'], function () {
          Route::match(['get', 'post', 'delete'],'/', 'lead_ModuleController@index')->middleware(['AdminAnalyst']);;
          Route::match(['get', 'post'], 'create', 'lead_ModuleController@create')->middleware(['AdminAnalyst']);;
          Route::match(['get', 'post'], 'email', 'lead_ModuleController@email')->middleware(['AdminAnalyst']);;
          Route::match(['get', 'put'], 'update/{id}', 'lead_ModuleController@update')->middleware(['AdminAnalyst']);;
          Route::delete('delete/{id}', 'lead_ModuleController@delete')->middleware(['AdminAnalyst']);;
    });
          Route::group(['prefix' =>'item_ledger'], function () {
          Route::get('/', 'item_ledgerController@index')->middleware(['AdminAnalyst']);

          Route::match(['get', 'post'], 'create', 'item_ledgerController@create')->middleware(['AdminAnalyst']);
          Route::match(['get', 'put'], 'update/{id}', 'item_ledgerController@update')->middleware(['AdminAnalyst']);
          Route::delete('delete/{id}', 'item_ledgerController@delete')->middleware(['AdminAnalyst']);
  });

          Route::group(['prefix' =>'size_list'], function ()
          {
          Route::match(['get', 'post','delete'],'/', 'size_listController@index')->middleware(['AdminAnalyst']);
          Route::match(['get', 'post'], 'create', 'size_listController@create')->middleware(['AdminAnalyst']);
          Route::match(['get', 'put'], 'update/{id}', 'size_listController@update')->middleware(['AdminAnalyst']);
          Route::delete('delete/{id}', 'size_listController@delete')->middleware(['AdminAnalyst']);
         });

         //Anjali Omkar 31-02-23 : Route for cctv footage Screen
        Route::group(['prefix' =>'cctv_footages'],function () {
            Route::match(['get', 'post'],'/', 'cctv_footagesController@index');
            Route::match(['get', 'post'],'display_footages', 'cctv_footagesController@display_footages');
            Route::match(['get', 'post'], 'getInvNos', 'cctv_footagesController@getInvNos');
        });

          Route::group(['prefix' =>'composition'], function () {
         // Route::get('/', 'compositionController@index')->middleware(['AdminAnalyst']);
          Route::match(['get', 'post','delete'],'/', 'compositionController@index');
          Route::match(['get', 'post'], 'create', 'compositionController@create')->middleware(['AdminAnalyst']);
          Route::match(['get', 'put'], 'update/{id}', 'compositionController@update')->middleware(['AdminAnalyst']);
          Route::delete('delete/{id}', 'compositionController@delete')->middleware(['AdminAnalyst']);
          });
          Route::group(['prefix' =>'sundry_debtor'], function () {
          Route::match(['get', 'post','delete'],'/', 'Sundry_DebtorController@index')->middleware(['AdminAnalyst']);
          Route::match(['get', 'post'], 'create', 'Sundry_DebtorController@create')->middleware(['AdminAnalyst']);
          Route::match(['get', 'put'], 'update/{id}', 'Sundry_DebtorController@update')->middleware(['AdminAnalyst']);
          Route::delete('delete/{id}', 'Sundry_DebtorController@delete')->middleware(['AdminAnalyst']);
});





          Route::group(['prefix' =>'sales_order'], function () {
          Route::match(['get', 'post'],'/', 'SalesController@index')->middleware('ShopfloorM');
          Route::match(['get', 'post'],'/dielist', 'SalesController@dielist')->middleware('ShopfloorM');
          Route::match(['get', 'post'],'/main', 'SalesController@mainindex')->middleware('ShopfloorM');
          Route::match(['get', 'post'], 'create', 'SalesController@create')->middleware('ShopfloorM');
          Route::match(['get', 'post'], 'update/{id}', 'SalesController@update')->middleware('ShopfloorM');
          Route::match(['get', 'post'], 'mainupdate/{id}', 'SalesController@mainupdate')->middleware('ShopfloorM');
          Route::match(['get', 'post'], 'submit', 'SalesController@submit')->middleware('ShopfloorM');
          Route::match(['get', 'post'], 'status', 'SalesController@status')->middleware('ShopfloorM');
          Route::match(['get', 'post'], 'create_post', 'SalesController@create_post')->middleware('ShopfloorM');
          Route::match(['get', 'post'], 'change_db', 'SalesController@change_db');
          Route::match(['get', 'post'], 'getDatabaseNames','SalesController@getDatabaseNames');

        //  Route::delete('delete/{id}', 'SalesController@delete');
          });

          /*Route::group(['prefix' =>'main_sales_order'], function () {
          Route::match(['get', 'post'],'/', 'MainSalesController@index');
          Route::match(['get', 'post'],'/main', 'MainSalesController@mainindex');
          Route::match(['get', 'post'], 'create', 'MainSalesController@create');
          Route::match(['get', 'post'], 'update/{id}', 'MainSalesController@update');
          Route::match(['get', 'post'], 'submit', 'MainSalesController@submit');
          Route::match(['get', 'post'], 'status', 'MainSalesController@status');
          Route::match(['get', 'post'], 'create_post', 'MainSalesController@create_post');
        //  Route::delete('delete/{id}', 'SalesController@delete');
      });*/


          Route::group(['prefix' =>'work_order'], function () {
          Route::match(['get', 'post'], '/', 'work_orderController@index')->middleware('Permission');
          Route::match(['get', 'post'], '/{id}/{wo}', 'work_orderController@index_delete');
          Route::match(['get', 'post'], 'bun_trans', 'work_orderController@bun_trans');
          Route::get('from_trans','work_orderController@from_trans');
          Route::get('to_trans','work_orderController@to_trans');
          Route::match(['get', 'post'], 'status', 'work_orderController@status')->middleware('Permission');
          Route::match(['get', 'post'], 'list', 'work_orderController@comb_list')->middleware('Permission');

          });


          Route::group(['prefix' =>'invoice'], function () { //
          Route::get('/', 'invoiceController@index');
          Route::match(['get', 'post'], 'c_invoice_data', 'ewaybillController@c_invoice_data')->middleware('Permission');
          Route::match(['get', 'post'], 'submit', 'invoiceController@submit')->middleware('Permission');
          Route::match(['get', 'post'], 'inv_generate_bun','invoiceController@generate_bun')->middleware('Permission');
          Route::match(['get', 'post','put'], '/inv_generate_bun/update/{id}/{bno}','invoiceController@bunupdate')->middleware('Permission');
          Route::match(['get', 'post'], 'final_generate_inv','invoiceController@generate_invoice')->middleware('Permission');
          Route::match(['get', 'post'], 'list','ewaybillController@inv_list')->middleware('Permission');
          Route::match(['get', 'post'], 'list/update/{inv_no}', 'invoiceController@update')->middleware('Permission');
          Route::get('updatenwt','invoiceController@updatenwt')->middleware('Permission');
          Route::get('updategwt','invoiceController@updategwt')->middleware('Permission');
          Route::match(['get', 'post'], 'update_lrno', 'invoiceController@update_lrno')->middleware('Permission');
          Route::match(['get', 'post'], 'invoice_wo_galai', 'invoiceController@invoice_wo_galai')->middleware('Permission');
          });

          Route::group(['prefix' =>'payment'], function () {
            Route::match(['get', 'post'], '/', 'paymentController@payment_trs')->middleware('Permission');
            Route::match(['get', 'post'], 'list', 'paymentController@index')->middleware('Permission');
         
          });

          Route::group(['prefix' =>'stock'], function () {
            Route::match(['get', 'post'], '/', 'stockController@stock')->middleware('Permission');
            Route::match(['get', 'post'], 'updatestock/{id}', 'stockController@updatestock')->middleware('Permission');
            Route::match(['get', 'post'], 'list', 'stockController@index')->middleware('Permission');
          
          
          });


          Route::group(['prefix' =>'ewaybill'], function () {
          Route::match(['get', 'post'],'/', 'ewaybillController@index')->middleware('Permission');
          Route::match(['get', 'post'], 'update','ewaybillController@ewbupdate')->middleware('Permission');

          });

          Route::group(['prefix' =>'sendmail'], function () {
          Route::match(['get', 'post'],'/', 'SendMailController@index')->middleware('Permission');
          //Route::match(['get', 'post'], 'update','ewaybillController@ewbupdate');

          });

          Route::group(['prefix' =>'net_weight'], function () {
          Route::match(['get','post'],'/', 'uts_testController@create');
          Route::get('pytn_wht', 'uts_testController@pytnweight_2');
          Route::get('net_wht', 'uts_testController@netwt');
          Route::get('getbundlenumber', 'uts_testController@getbundlenumber');
          Route::post('ocr_weight', 'uts_testController@ocrWeightFast');
          Route::post('ocr_bench', 'uts_testController@ocrWeightBench');

          });

          Route::group(['prefix' =>'casted_weight'], function () {
          Route::match(['get','post'],'/', 'uts_testController@casted_create');
          Route::get('pytn_wht', 'uts_testController@casted_pytnweight_4');
          Route::get('net_wht', 'uts_testController@casted_netwt');
          Route::get('getcoilnumber', 'uts_testController@getcoilnumber');
          });

          Route::group(['prefix' =>'gross_weight'], function () {
          Route::match(['get','post'],'/', 'uts_testController@grosscreate');
          Route::get('pytn_wht', 'uts_testController@pytnweight_2');
          Route::get('insert_weight_entry', 'uts_testController@insert_weight_entry');
          Route::match(['get','post'],'gross_wht', 'uts_testController@grosswt');
          //Route::post('gross_wht','uts_testController@grosswt');

          });

          Route::group(['prefix' =>'uts'], function () {
          Route::match(['get','post'],'/', 'uts_testController@utsentry');
          Route::get('pytn_wht', 'uts_testController@pytnweight');
          Route::get('get_utsvalues', 'uts_testController@getutsvalues');
          Route::get('uts_detail', 'uts_testController@utsdetail');
          Route::get('wo_size', 'uts_testController@wo_size');
          Route::match(['get','post'],'Testing', 'uts_testController@wo_uts_rcd');


          });


          Route::group(['prefix' =>'MasterRecord'], function () {
          Route::match(['get'],'/', 'uts_testController@utsmaster')->middleware(['AdminAnalyst']);
          Route::match(['post'],'/', 'uts_testController@utsmaster')->middleware(['AdminAnalyst']);
          Route::match(['get', 'post'], 'create', 'uts_testController@mrcreate')->middleware(['AdminAnalyst']);
          Route::match(['get', 'post'], 'update/{id}', 'uts_testController@mrupdate')->middleware(['AdminAnalyst']);
          //Anjali Omkar : 23-05-2022 : SMI-139 : Add delete row/record to UTS Master record
          Route::delete('delete/{id}', 'uts_testController@delete')->middleware(['AdminAnalyst']);
          });

          Route::group(['prefix' =>'wo_galai'], function () {
          Route::match(['get','post'],'/', 'spectro_reportController@create');
          Route::get('pytn_wht', 'uts_testController@pytnweight');
          Route::get('batch', 'spectro_reportController@getbatch');
          Route::get('get_melting_batchno' , 'spectro_reportController@get_melting_batchno');

          });

          Route::group(['prefix' =>'companyconf'], function () {
            Route::match(['get', 'post'], '/', 'companyconfController@index');        
          }); 

          Route::group(['prefix' =>'transporter'], function () {
          Route::match(['get', 'post','delete'],'/', 'TransportController@index')->middleware(['AdminAnalyst']);
          Route::match(['get', 'post'], 'create', 'TransportController@create')->middleware(['AdminAnalyst']);
          Route::match(['get', 'put'], 'update/{id}', 'TransportController@update')->middleware(['AdminAnalyst']);
          Route::delete('delete/{id}', 'TransportController@delete')->middleware(['AdminAnalyst']);
          Route::match(['get', 'post'], 'paidlist', 'TransportController@transportpaid_list');
          });

          Route::group(['prefix' =>'melting'], function () {
          Route::match(['get', 'post'],'/', 'meltingController@index');
          Route::match(['get', 'post'],'m_index', 'meltingController@m_index');
          Route::match(['get', 'post'], 'weight', 'meltingController@meltingwt');
          Route::match(['get', 'post'], 'gasrecord', 'meltingController@gasrecord');
          // Date:14-10-2020 Shradhanjali sahu :: added below line to get weight atomatically
          Route::get('m_index/pytn_wht', 'uts_testController@pytnweight');
         // Date:14-10-2020 Shradhanjali sahu :: added below line to get weight atomatically
          Route::get('weight/pytn_wht', 'uts_testController@pytnweight');
            Route::match(['get', 'post'], 'record', 'meltingController@record');
          //Anjali Omkar:09-09-2022:Added route for melting sv set  screen master
          Route::match(['get', 'post'], 'melting_sv_set', 'meltingController@melting_sv_set');
          //Anjali Omkar : 12-09-2022 :Added route for melting sv set  screen transaction
          Route::match(['get', 'post'], 'melting_sv_set_t', 'meltingController@melting_sv_set_t');
          Route::match(['get', 'post'], 'melting_sv_set_tlist', 'meltingController@melting_sv_set_tlist');
          Route::match(['get', 'post'], 'melting_m_index_list', 'meltingController@melting_m_index_list');
          Route::match(['get', 'post'], 'melting_m_data_analysis', 'meltingController@melting_m_data_analysis');
          Route::match(['get', 'post'], 'batch_melting_data_analysis', 'meltingController@batch_melting_data_analysis');
          Route::match(['get', 'post'], 'svpv_alarm_setack', 'meltingController@svpv_alarm_setack');
          Route::get('getBatchNos','meltingController@getBatchNos')->middleware('Permission');
          Route::get('get_copper_per','meltingController@get_copper_per'); 
          Route::get('display_melting_details','meltingController@display_melting_details'); 
          Route::get('insert_weight_entry','meltingController@insert_weight_entry');

        });

          //Anjali omkar 20-04-22 :SMI-128 : Route for servo programs screen
          Route::group(['prefix' =>'servo_programs'], function () {
		              Route::match(['get', 'post'],'/', 'servoprogramsController@servo_programs');
                   //Anjali omkar : 08-06-22 :SMI-143 : Route for servo load screen
                  Route::match(['get', 'post'],'servo_load', 'servoprogramsController@servo_load');
                  //Anjali omkar : 08-06-22 :SMI-143 : Route for servo load report screen
                    Route::match(['get', 'post'],'servo_load_report', 'servoprogramsController@servo_load_report');
                  //Anjali Omkar :27-03-24 : Route for servo running screen
	            Route::match(['get', 'post'],'servo_running', 'servoprogramsController@servo_running');
          });

          //Anjali omkar 03-02-23:SMI-alarms-01 : Route for all process alarms trs
          Route::group(['prefix' =>'process_alarms'], function () {
            Route::match(['get', 'post'],'/', 'process_alarmsController@index');
             //Anjali omkar : 08-06-22 :SMI-143 : Route for all process alarms masters
            Route::match(['get', 'post'],'process_alarms_m', 'process_alarmsController@process_alarms_m');

    });


          //Anjali omkar 24-04-22:SMI-129 : Route for Melting energy meter Screen
          Route::match(['get', 'post'], 'menergy', 'EnergyValueController@melting_energygraph');

          //Anjali omkar 24-04-22:SMI-130 : Route for rate calculation Screen
          Route::group(['prefix' =>'rate_calculation'], function () {

          Route::match(['get', 'post'], '/', 'RateCalculationController@index');
          Route::match(['get', 'post'], 'compo_rate_calculation', 'RateCalculationController@compo_rate_calculation');
          Route::match(['get', 'post','delete'],'master_index', 'RateCalculationController@master_index');
          Route::match(['get', 'post'], 'rate_master', 'RateCalculationController@rate_master');
          Route::match(['get'], 'get_compo_data', 'RateCalculationController@get_compo_data');
          Route::match(['get'], 'get_baic_rate', 'RateCalculationController@get_baic_rate');
          Route::match(['get', 'post'], 'rate_master_update/{id}', 'RateCalculationController@rate_master_update');
          Route::delete('delete/{id}', 'RateCalculationController@rate_master_delete');
          Route::match(['get', 'post'], 'rate_diff_master', 'RateCalculationController@rate_diff_master');

          });  //

          Route::group(['prefix' =>'weight_entry'], function () {
            Route::match(['get', 'post'], '/', 'weight_dataController@index');
            Route::match(['get', 'post'], 'list', 'weight_dataController@list');
          });  //
         
          

          

          //Anjali omkar 2-05-22:SMI-130 : Route for weight calibration Screen
          Route::group(['prefix' =>'weight_calibration'], function () {
            Route::match(['get', 'post'],'/', 'WeightCalibrationController@index');

            //Anjali omkar : 08-06-22 :SMI-144 : Route for weight_calibration report screen
            Route::match(['get', 'post'],'weight_calibration_report', 'WeightCalibrationController@weight_calibration_report');
          });
          //  Route::match(['get', 'post'], 'weight_calibration', 'WeightCalibrationController@index');

          //ringhooterbtn

          Route::group(['prefix' =>'ringhooterbtn'], function () {
            Route::match(['get', 'post'],'/', 'ringhooterbtnController@index');
          });

          Route::group(['prefix' =>'Draw'], function () {
          Route::match(['get', 'post'],'/', 'DrawController@index');
          Route::match(['get','post'], 'Rolling', 'DrawController@rolling');
          Route::match(['get','post'],'Rollingdata', 'DrawController@getRollingdata');

          // commented by Anjali:21/12/2021:Draw Planning task:jira task:SMI ERP SMI-36
          // Route::match(['get', 'post'],'planning', 'DrawController@drawplanning');

          // Added by Anjali Omkar:21/12/2021:jira task:SMI ERP SMI-36  Rollingdata
           Route::match(['get', 'post'],'planning', 'DrawController@planning');
           Route::match(['get','post'],'Pdata', 'DrawController@Pdata');
           Route::match(['get','post'],'Getcomposition', 'DrawController@getComposition');
           Route::match(['get','post'],'Getsize', 'DrawController@getSize');
           Route::match(['get','post'],'Getdiesize', 'DrawController@getDieSize');
           Route::match(['get','post'],'GetDrawcomposition', 'DrawController@getdrawComposition');
           Route::match(['get','post'],'GetDrawinletwiresize', 'DrawController@getdrawinletwiresize');
           Route::match(['get','post'],'GetDrawDieSize', 'DrawController@getdrawdiesize');
           Route::match(['get','post'],'Castingid_data', 'DrawController@Castingid_data');
           Route::match(['get','post'],'Coilno_data', 'DrawController@Coilno_data'); 




          // Route::post('delete/{id}', 'DrawController@deldraw');

           Route::match(['get','post'],'data', 'DrawController@data');
           Route::match(['get', 'post'], 'record', 'DrawController@record')->middleware('Permission');
           // Route::match(['get', 'post'], 'record', 'DrawController@record');

          });

          //Commented by Anjali Omkar:18/12/2021:Jira task SMIERP/SMI-29
          /*
          Route::group(['prefix' =>'Annealing'], function () {
          Route::match(['get', 'post'],'/', 'AnnealingController@index');
          Route::match(['get', 'post'],'start', 'AnnealingController@start');
          Route::match(['get','post'],'data', 'AnnealingController@data');
          Route::match(['get','post'],'data_start', 'AnnealingController@data_start');
          Route::match(['get', 'post'], 'record', 'AnnealingController@record')->middleware('Permission');
          Route::match(['get','post'],'profile_auto', 'AnnealingController@profile_auto');
          Route::match(['get','post'],'profile_trial', 'AnnealingController@profile_trial');
          //Route::match(['get','post'],'anneal_start', 'AnnealingController@anneal_start');
          Route::get('pytn_wht', 'uts_testController@casted_pytnweight_4');
          Route::match(['get', 'post'], 'profile_data', 'AnnealingController@profile_data');
          }); */

          //annealing_master
           //Added by Anjali Omkar:18/12/2021:Jira task SMIERP/SMI-29
           Route::group(['prefix' =>'annealing_master'], function () {
            Route::match(['get', 'post','delete'],'/',  'AnnealingController@annealing_master');
            Route::match(['get', 'post'], 'annealing_master_create', 'AnnealingController@annealing_master_create');
            Route::match(['get', 'post'], 'annealing_master_update/{id}', 'AnnealingController@annealing_master_update');
            Route::delete('delete/{id}', 'AnnealingController@annealing_master_delete');
           
           });

           Route::group(['prefix' =>'annealing_profileset_master'], function () {
            Route::match(['get', 'post','delete'],'/',  'AnnealingController@annealing_profileset_master');
            Route::match(['get', 'post'], 'annealing_profileset_master_create', 'AnnealingController@annealing_profileset_master_create');
            Route::match(['get', 'post'], 'annealing_profileset_master_update/{id}', 'AnnealingController@annealing_profileset_master_update');
            Route::delete('delete/{id}', 'AnnealingController@annealing_profileset_master_delete');
           
           });
          //Added by Anjali Omkar:18/12/2021:Jira task SMIERP/SMI-29
          Route::group(['prefix' =>'Annealing'], function () {
            Route::match(['get', 'post'],'/', 'AnnealingController@index');
            Route::match(['get', 'post'],'start', 'AnnealingController@start');
            Route::match(['get','post'],'data', 'AnnealingController@data');
            Route::match(['get','post'],'data_start', 'AnnealingController@data_start');
            Route::match(['get'],'get_profile_data', 'AnnealingController@get_profile_data');
            Route::match(['get', 'post'], 'record', 'AnnealingController@record')->middleware('Permission');
            Route::match(['get', 'post'],'profile_load', 'AnnealingController@profile_load');
            Route::match(['get','post'],'profile_auto', 'AnnealingController@profile_auto');
            Route::match(['get','post'],'profile_trial', 'AnnealingController@profile_trial');
            Route::match(['get', 'post'], 'profile_data', 'AnnealingController@profile_data');
            Route::match(['get', 'post'], 'overall_process', 'AnnealingController@overallprocess')->middleware('Analyst');
            Route::match(['get', 'post'], 'cannealing', 'AnnealingController@cannealing')->middleware('Permission');
            Route::match(['get', 'post'], 'melting_data_process', 'AnnealingController@melting_data_process')->middleware('Analyst');
            Route::match(['get', 'post'], 'annealing_data_process', 'AnnealingController@annealing_data_process')->middleware('Analyst');
            Route::get('insert_weight_entry', 'AnnealingController@insert_weight_entry');


             /*Added by anjali omkar:29/12/2021 :annealing mapping:Jira task SMI-29 */
            Route::match(['get', 'post'],'Profileset', 'AnnealingController@annprofileset');
            Route::match(['get','post'],'Pdata', 'AnnealingController@Pdata');
            Route::match(['get','post'],'mapping', 'AnnealingController@annealingmapping');
            Route::match(['get', 'post'], 'NMappingdata', 'AnnealingController@NMappingdata');
            Route::match(['get', 'post'], 'EMappingdata', 'AnnealingController@EMappingdata');
            Route::match(['get', 'post'], 'tgraph', 'AnnealingController@tgraph')->middleware('Permission');


          });


          Route::group(['prefix' =>'Mail'], function () {
          Route::match(['get','post'],'PostMail', 'MailController@PostMail')->middleware('Permission');
          Route::match(['get', 'post'], 'PreMail', 'MailController@PreMail')->middleware('Permission');
          Route::match(['get','post'],'PostList', 'MailController@post_list')->middleware('Permission');
          Route::match(['get', 'post'], 'PreList', 'MailController@pre_list')->middleware('Permission');
          });
          Route::group(['prefix' =>'Quotation'], function () {
          Route::match(['get','post'],'/', 'MailController@Quotation')->middleware('Permission');
          Route::match(['get', 'post'], 'list','MailController@quote_list')->middleware('Permission');
          Route::match(['get', 'put'], 'pdf/{id}', 'MailController@quote_pdf')->middleware('Permission');
          });
          Route::group(['prefix' =>'Proforma'], function () {
          Route::match(['get','post'],'/', 'MailController@Proforma')->middleware('Permission');
          Route::match(['get', 'post'], 'list','MailController@proforma_list')->middleware('Permission');
          Route::match(['get', 'put'], 'pdf/{id}', 'MailController@proforma_pdf')->middleware('Permission');
          Route::match(['get','post'],'get_sodata', 'MailController@get_sodata')->middleware('Permission');
          Route::match(['get','post'],'get_party_salesorders', 'MailController@get_party_salesorders')->middleware('Permission');

          });
          Route::group(['prefix' =>'Spectro'], function () {
          Route::match(['get','post'],'/', 'spectro_reportController@spectro');
          Route::match(['get', 'post'], 'list','spectro_reportController@spectro_list');
          Route::match(['get', 'post'], 'get_composition','spectro_reportController@get_composition'); ////28-06-2023 :  anjali Omkar : SMI-190 : Fetch composition on selection of batch no
          Route::match(['get', 'post'], 'get_compo_specification','spectro_reportController@get_compo_specification');////25-06-2023 :  anjali Omkar : SMI-190 : Fetch composition elements min max values
          Route::match(['get', 'post'], 'get_composition_data','spectro_reportController@get_composition_data');
          Route::match(['get', 'post'], 'get_sample_no','spectro_reportController@get_sample_no');
        });

        Route::group(['prefix' =>'die'], function () {
        Route::match(['get', 'post','delete'],'/', 'dieController@index')->middleware('Permission');
        Route::match(['get', 'post'], 'history', 'dieController@die_history')->middleware('Permission');
        Route::match(['get', 'post'], 'create', 'dieController@create')->middleware('Permission');
        Route::match(['get', 'post'], 'update/{id}', 'dieController@update')->middleware('Permission');
        Route::delete('delete/{id}', 'dieController@delete');
        });

        Route::group(['prefix' =>'testwatsapp'], function () {
          Route::match(['get', 'post'],'/', 'testwatsappController@index');

        });

        Route::group(['prefix' =>'size_list'], function ()
        {
        Route::match(['get', 'post','delete'],'/', 'size_listController@index')->middleware(['AdminAnalyst']);
        Route::match(['get', 'post'], 'create', 'size_listController@create')->middleware(['AdminAnalyst']);
        Route::match(['get', 'put'], 'update/{id}', 'size_listController@update')->middleware(['AdminAnalyst']);
        Route::delete('delete/{id}', 'size_listController@delete')->middleware(['AdminAnalyst']);
       });

        Route::group(['prefix' =>'Inward'], function () { //invoicedata
        Route::match(['get','post'],'/', 'InwardController@partycreate')->middleware('Permission');
        Route::get('data', 'InwardController@partydata')->middleware('Permission')->middleware('Permission');
        Route::get('invoicedata', 'InwardController@invoicedata')->middleware('Permission')->middleware('Permission');
        Route::match(['get', 'post'], 'entry','InwardController@inwardEntry')->middleware('Permission');
        Route::match(['get', 'post'], 'inward_net_wt','InwardController@inward_net_wt')->middleware('Permission'); //inward_net_wt
        Route::match(['get','post'],'main_purchase_orders_list' , 'InwardController@main_purchase_orders_list')->middleware('Permission');
        Route::match(['get','post'],'main_purchase_orders_create' , 'InwardController@main_purchase_orders_create')->middleware('Permission');
        Route::match(['get','post'],'main_purchase_orders_update/{id}' , 'InwardController@main_purchase_orders_update')->middleware('Permission');
        Route::match(['get','post'],'purchase_orders_list' , 'InwardController@purchase_orders_list')->middleware('Permission');
        Route::match(['get','post'],'purchase_orders_create' , 'InwardController@purchase_orders_create')->middleware('Permission');
        Route::match(['get','post'],'purchase_orders_update/{id}' , 'InwardController@purchase_orders_update')->middleware('Permission');
        Route::match(['get','post'],'GetPartyPurchaseOrders', 'InwardController@get_PartyPurchaseOrders');
        Route::match(['get','post'],'GetInwardGrossweight', 'InwardController@get_InwardGrossWeight');
        Route::match(['get','post'],'getInwardSerialNo', 'InwardController@get_InwardSerialNo');
        Route::get('NetWtdata', 'InwardController@netwtdata')->middleware('Permission')->middleware('Permission');
        Route::get('get_inv_porders','InwardController@get_inv_porders')->middleware('Permission')->middleware('Permission');
        Route::get('insert_weight_entry', 'InwardController@insert_weight_entry');

        Route::match(['get','post'],'gw_ajax/{invid}/{poid}/{devid}', 'InwardController@gw_ajax');

        Route::match(['get'],'gw_create', 'InwardController@gw_create');
        Route::match(['get'],'gw_create_post', 'InwardController@gw_create_post');


        Route::match(['get','post'],'getInwardNetWtSerialNo', 'InwardController@get_InwardNetwtSerialNo');
        Route::match(['get','post'],'getctualGrossWt', 'InwardController@getctualGrossWt');
        Route::get('get_InwardSerialNoWt', 'InwardController@get_InwardSerialNoWt')->middleware('Permission')->middleware('Permission');
        Route::match(['get','post'],'inwardlist', 'InwardController@inwardlist')->middleware('Permission');
        Route::match(['get','post'],'inwardupdate/{id}' , 'InwardController@inwardupdate')->middleware('Permission');
        Route::get('get_inpacklistdata','InwardController@netwtdone')->middleware('Permission')->middleware('Permission');


      });
      Route::group(['prefix' =>'party_package'], function () {
      Route::match(['get', 'post','delete'],'/', 'party_packageController@index')->middleware('Permission');
      Route::match(['get', 'post'], 'create', 'party_packageController@create')->middleware('Permission');
      Route::match(['get', 'put'], 'update/{id}', 'party_packageController@update')->middleware('Permission');
      Route::delete('delete/{id}', 'party_packageController@delete')->middleware('Permission');
      });
      Route::group(['prefix' =>'page'], function () {
      Route::match(['get', 'post','delete'],'/', 'pageController@index')->middleware('Permission');
      Route::match(['get', 'post'], 'create', 'pageController@create')->middleware('Permission');
      Route::match(['get', 'put'], 'update/{id}', 'pageController@update')->middleware('Permission');
      Route::delete('delete/{id}', 'pageController@delete')->middleware('Permission');
      });
      Route::group(['prefix' =>'dep_page'], function () {
      Route::match(['get', 'post','delete'],'/', 'deppageController@index');
      Route::match(['get', 'post'], 'create', 'deppageController@create');
      Route::match(['get', 'put'], 'update/{id}', 'deppageController@update');
      Route::delete('delete/{id}', 'deppageController@delete');
      });

      //routes for user control
      Route::resource('user', 'Auth\RegisterController');
      Route::match(['get', 'post','delete'],'/user', 'Auth\RegisterController@index')->middleware(['AdminAnalyst']);
      Route::match(['get', 'post'], 'user/create', 'Auth\RegisterController@create')->middleware(['AdminAnalyst']);
      Route::match(['get', 'put'], 'user/update/{id}', 'Auth\RegisterController@update')->middleware(['AdminAnalyst']);
      Route::delete('user/delete/{id}', 'Auth\RegisterController@delete')->middleware(['AdminAnalyst']);

      Route::group(['prefix' =>'employee'], function () {
        Route::match(['get', 'post', 'delete'], '/', 'EmployeeMasterController@index');    
        Route::match(['get', 'post'], 'create', 'EmployeeMasterController@create');   
        Route::match(['get', 'put'], 'update/{id}', 'EmployeeMasterController@update');   
        Route::match(['get', 'post'], 'list', 'EmployeeMasterController@list')->middleware(['ReportsM']);    
        Route::delete('delete/{id}', 'EmployeeMasterController@delete');    
      });
});
