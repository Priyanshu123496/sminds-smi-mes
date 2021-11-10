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



Auth::routes();

Route::group(['middleware' => ['auth']], function ()
 {
     Route::match(['get', 'post'],'/home', 'SalesController@index');

      Route::match(['get', 'post'],'/', 'SalesController@index');
      Route::get('/ERP', 'erpController@index')->name('ERP');
      Route::get('/Manufacture', 'manufactureController@index')->name('Manufacturing');

          Route::match(['get', 'post'], 'laravel-send-custom-email', 'EmailController@customEmail');
          Route::group(['prefix' => 'lead_module'], function () {
          Route::match(['get', 'post','delete'],'/', 'lead_moduleController@index');
          Route::match(['get', 'post'], 'create', 'lead_ModuleController@create');
          Route::match(['get', 'post'], 'email', 'lead_moduleController@email');
          Route::match(['get', 'put'], 'update/{id}', 'lead_moduleController@update');
          Route::delete('delete/{id}', 'lead_moduleController@delete');
    });
          Route::group(['prefix' =>'item_ledger'], function () {
          Route::get('/', 'item_ledgerController@index');
          Route::match(['get', 'post'], 'create', 'item_ledgerController@create');
          Route::match(['get', 'put'], 'update/{id}', 'item_ledgerController@update');
          Route::delete('delete/{id}', 'item_ledgerController@delete');
  });

          Route::group(['prefix' =>'size_list'], function ()
          {
          Route::match(['get', 'post','delete'],'/', 'size_listController@index');
          Route::match(['get', 'post'], 'create', 'size_listController@create');
          Route::match(['get', 'put'], 'update/{id}', 'size_listController@update');
          Route::delete('delete/{id}', 'size_listController@delete');
         });

          Route::group(['prefix' =>'composition'], function () {
          Route::get('/', 'compositionController@index');
          Route::match(['get', 'post'], 'create', 'compositionController@create');
          Route::match(['get', 'put'], 'update/{id}', 'compositionController@update');
          Route::delete('delete/{id}', 'compositionController@delete');
          });
          Route::group(['prefix' =>'sundry_debtor'], function () {
          Route::match(['get', 'post','delete'],'/', 'Sundry_DebtorController@index');
          Route::match(['get', 'post'], 'create', 'Sundry_DebtorController@create');
          Route::match(['get', 'put'], 'update/{id}', 'Sundry_DebtorController@update');
          Route::delete('delete/{id}', 'Sundry_DebtorController@delete');
});
          Route::group(['prefix' =>'sales_order'], function () {
          Route::match(['get', 'post'],'/', 'SalesController@index');
          Route::match(['get', 'post'],'/dielist', 'SalesController@dielist');
          Route::match(['get', 'post'],'/main', 'SalesController@mainindex');
          Route::match(['get', 'post'], 'create', 'SalesController@create');
          Route::match(['get', 'post'], 'update/{id}', 'SalesController@update');
          Route::match(['get', 'post'], 'mainupdate/{id}', 'SalesController@mainupdate');
          Route::match(['get', 'post'], 'submit', 'SalesController@submit');
          Route::match(['get', 'post'], 'status', 'SalesController@status');
          Route::match(['get', 'post'], 'create_post', 'SalesController@create_post');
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
          Route::match(['get', 'post'], '/', 'work_orderController@index');
          Route::match(['get', 'post'], '/{id}/{wo}', 'work_orderController@index_delete');
          Route::match(['get', 'post'], 'bun_trans', 'work_orderController@bun_trans');
          Route::get('from_trans','work_orderController@from_trans');
          Route::get('to_trans','work_orderController@to_trans');
          Route::match(['get', 'post'], 'status', 'work_orderController@status');
          Route::match(['get', 'post'], 'list', 'work_orderController@comb_list');

          });
          Route::group(['prefix' =>'invoice'], function () {
          Route::get('/', 'invoiceController@index');
          Route::match(['get', 'post'], 'submit', 'invoiceController@submit');
          Route::match(['get', 'post'], 'inv_generate_bun','invoiceController@generate_bun');
          Route::match(['get', 'post','put'], '/inv_generate_bun/update/{id}/{bno}','invoiceController@bunupdate');
          Route::match(['get', 'post'], 'final_generate_inv','invoiceController@generate_invoice');
          Route::match(['get', 'post'], 'list','ewaybillController@inv_list');
          Route::match(['get', 'post'], 'list/update/{inv_no}', 'invoiceController@update');
          Route::get('updatenwt','invoiceController@updatenwt');
          Route::get('updategwt','invoiceController@updategwt');
          });

          Route::group(['prefix' =>'ewaybill'], function () {
          Route::match(['get', 'post'],'/', 'ewaybillController@index');
          Route::match(['get', 'post'], 'update','ewaybillController@ewbupdate');

          });

          Route::group(['prefix' =>'sendmail'], function () {
          Route::match(['get', 'post'],'/', 'SendMailController@index');
          //Route::match(['get', 'post'], 'update','ewaybillController@ewbupdate');

          });

          Route::group(['prefix' =>'net_weight'], function () {
          Route::match(['get','post'],'/', 'uts_testController@create');
          Route::get('pytn_wht', 'uts_testController@pytnweight_2');
          Route::get('net_wht', 'uts_testController@netwt');

          });

          Route::group(['prefix' =>'casted_weight'], function () {
          Route::match(['get','post'],'/', 'uts_testController@casted_create');
          Route::get('pytn_wht', 'uts_testController@casted_pytnweight_4');
          Route::get('net_wht', 'uts_testController@casted_netwt');
          });

          Route::group(['prefix' =>'gross_weight'], function () {
          Route::match(['get','post'],'/', 'uts_testController@grosscreate');
          Route::get('pytn_wht', 'uts_testController@pytnweight_2');
          Route::match(['get','post'],'gross_wht', 'uts_testController@grosswt');
          //Route::post('gross_wht','uts_testController@grosswt');

          });

          Route::group(['prefix' =>'uts'], function () {
          Route::match(['get','post'],'/', 'uts_testController@utsentry');
          Route::get('pytn_wht', 'uts_testController@pytnweight');
          Route::get('get_utsvalues', 'uts_testController@getutsvalues');
          Route::get('uts_detail', 'uts_testController@utsdetail');
          Route::match(['get','post'],'/Testing', 'uts_testController@wo_uts_rcd');


          });
          Route::group(['prefix' =>'MasterRecord'], function () {
          Route::match(['get', 'post','delete'],'/', 'uts_testController@utsmaster');
          Route::match(['get', 'post'], 'create', 'uts_testController@mrcreate');
          Route::match(['get', 'put'], 'update/{id}', 'uts_testController@mrupdate');
          Route::delete('delete/{id}', 'uts_testController@delete');
          });
          Route::group(['prefix' =>'wo_galai'], function () {
          Route::match(['get','post'],'/', 'spectro_reportController@create');
          Route::get('pytn_wht', 'uts_testController@pytnweight');
          Route::get('batch', 'spectro_reportController@getbatch');

          });
          Route::group(['prefix' =>'transporter'], function () {
          Route::match(['get', 'post','delete'],'/', 'TransportController@index');
          Route::match(['get', 'post'], 'create', 'TransportController@create');
          Route::match(['get', 'put'], 'update/{id}', 'TransportController@update');
          Route::delete('delete/{id}', 'TransportController@delete');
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
          });
          Route::group(['prefix' =>'Draw'], function () {
          Route::match(['get', 'post'],'/', 'DrawController@index');
          Route::match(['get', 'post'],'planning', 'DrawController@planning');
          Route::match(['get','post'],'data', 'DrawController@data');
          Route::match(['get', 'post'], 'record', 'DrawController@record');
          });
          Route::group(['prefix' =>'Annealing'], function () {
          Route::match(['get', 'post'],'/', 'AnnealingController@index');
          Route::match(['get', 'post'],'start', 'AnnealingController@start');
          Route::match(['get','post'],'data', 'AnnealingController@data');
          Route::match(['get','post'],'data_start', 'AnnealingController@data_start');
          Route::match(['get', 'post'], 'record', 'AnnealingController@record');
          Route::match(['get','post'],'profile_auto', 'AnnealingController@profile_auto');
          Route::match(['get','post'],'profile_trial', 'AnnealingController@profile_trial');
          //Route::match(['get','post'],'anneal_start', 'AnnealingController@anneal_start');
          Route::get('pytn_wht', 'uts_testController@casted_pytnweight_4');
          Route::match(['get', 'post'], 'profile_data', 'AnnealingController@profile_data');
          });
          Route::group(['prefix' =>'Mail'], function () {
          Route::match(['get','post'],'PostMail', 'MailController@PostMail');
          Route::match(['get', 'post'], 'PreMail', 'MailController@PreMail');
          Route::match(['get','post'],'PostList', 'MailController@post_list');
          Route::match(['get', 'post'], 'PreList', 'MailController@pre_list');
          });
          Route::group(['prefix' =>'Quotation'], function () {
          Route::match(['get','post'],'/', 'MailController@Quotation');
          Route::match(['get', 'post'], 'list','MailController@quote_list');
          Route::match(['get', 'put'], 'pdf/{id}', 'MailController@quote_pdf');
          });
          Route::group(['prefix' =>'Proforma'], function () {
          Route::match(['get','post'],'/', 'MailController@Proforma');
          Route::match(['get', 'post'], 'list','MailController@proforma_list');
          Route::match(['get', 'put'], 'pdf/{id}', 'MailController@proforma_pdf');
          });
          Route::group(['prefix' =>'Spectro'], function () {
          Route::match(['get','post'],'/', 'spectro_reportController@spectro');
          Route::match(['get', 'post'], 'list','spectro_reportController@spectro_list');
        });

        Route::group(['prefix' =>'die'], function () {
        Route::match(['get', 'post','delete'],'/', 'dieController@index');
        Route::match(['get', 'post'], 'history', 'dieController@die_history');
        Route::match(['get', 'post'], 'create', 'dieController@create');
        Route::match(['get', 'post'], 'update/{id}', 'dieController@update');
        Route::delete('delete/{id}', 'dieController@delete');
        });
        Route::group(['prefix' =>'Inward'], function () {
        Route::match(['get','post'],'/', 'InwardController@partycreate');
        Route::get('data', 'InwardController@partydata');
        Route::match(['get', 'post'], 'entry','InwardController@inwardEntry');
      });
      Route::group(['prefix' =>'party_package'], function () {
      Route::match(['get', 'post','delete'],'/', 'party_packageController@index');
      Route::match(['get', 'post'], 'create', 'party_packageController@create');
      Route::match(['get', 'put'], 'update/{id}', 'party_packageController@update');
      Route::delete('delete/{id}', 'party_packageController@delete');
      });
      Route::group(['prefix' =>'page'], function () {
      Route::match(['get', 'post','delete'],'/', 'pageController@index');
      Route::match(['get', 'post'], 'create', 'pageController@create');
      Route::match(['get', 'put'], 'update/{id}', 'pageController@update');
      Route::delete('delete/{id}', 'pageController@delete');
      });
      Route::group(['prefix' =>'dep_page'], function () {
      Route::match(['get', 'post','delete'],'/', 'deppageController@index');
      Route::match(['get', 'post'], 'create', 'deppageController@create');
      Route::match(['get', 'put'], 'update/{id}', 'deppageController@update');
      Route::delete('delete/{id}', 'deppageController@delete');
      });
      //routes for user control
      Route::resource('user', 'Auth\RegisterController');
      Route::match(['get', 'post','delete'],'/user', 'Auth\RegisterController@index');
      Route::match(['get', 'post'], 'user/create', 'Auth\RegisterController@create');
      Route::match(['get', 'put'], 'user/update/{id}', 'Auth\RegisterController@update');
      Route::delete('user/delete/{id}', 'Auth\RegisterController@delete');
});
