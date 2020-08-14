@extends('layouts.plane')

@section('body')
            <ul class="nav navbar-top-links navbar-relative-top navbar-left">
                <!-- /.dropdown -->
                                      <li>
                                          <a href="{{ url ('/sales_order/main') }}"><font color='royal blue'><b> SMINDS</b></Font></a>
                                      </li>
                                      <li class="nav-item dropdown ">
                                         <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                           <b>  Master Records </b><span class="caret"></span>
                                         </a>

                                         <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                                             <a class="dropdown-item" href="{{ url ('/lead_module') }}">
                                                 <b> Lead Module </b>
                                             </a>
                                             <br>
                                             <br>
                                             <a class="dropdown-item" href="{{ url ('/sundry_debtor') }}">
                                                 <b> Contact </b>
                                             </a>
                                             <br>
                                             <br>
                                             <a class="dropdown-item" href="{{ url ('/transporter') }}">
                                                 <b> Transporter </b>
                                             </a>
                                             <br>
                                             <br>
                                             <a class="dropdown-item" href="{{ url ('/MasterRecord') }}">
                                                 <b> Uts Master Record </b>
                                             </a>
                                             <br>
                                             <br>
                                             <a class="dropdown-item" href="{{ url ('/item_ledger') }}">
                                                 <b> Item ledger </b>
                                             </a>
                                             <br>
                                             <br>
                                             <a class="dropdown-item" href="{{ url ('/size_list') }}">
                                                 <b> Size List </b>
                                             </a>
                                             <br>
                                             <br>
                                             <a class="dropdown-item" href="{{ url ('/composition') }}">
                                                 <b> composition List </b>
                                             </a>
                                          </div>

                                     </li>
                                     <li class="nav-item dropdown ">
                                        <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                          <b>  Sales </b><span class="caret"></span>
                                        </a>

                                        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                                          <a class="dropdown-item" href="{{ url ('/sales_order/main') }}">
                                              <b> Main Sales Order </b>
                                          </a>
                                          <br>
                                          <br>
                                            <a class="dropdown-item" href="{{ url ('/sales_order') }}">
                                                <b> Sales Order </b>
                                            </a>
                                            <br>
                                            <br>
                                            <a class="dropdown-item" href="{{ url ('/work_order') }}">
                                                <b> Work Order </b>
                                            </a>
                                            <br>
                                            <br>
                                            <a class="dropdown-item" href="{{ url ('/Quotation') }}">
                                                <b> Quotation </b>
                                            </a>
                                            <br>
                                            <br>
                                            <a class="dropdown-item" href="{{ url ('/Proforma') }}">
                                                <b> Proforma </b>
                                            </a>
                                            <br>
                                            <br>
                                            <a class="dropdown-item" href="{{ url ('/sales_order/status') }}">
                                                <b> Client Order History </b>
                                            </a>
                                            <br>
                                            <br>
                                            <a class="dropdown-item" href="{{ url ('/work_order/status') }}">
                                                <b> Wo Status </b>
                                            </a>
                                            <br>
                                            <br>
                                            <a class="dropdown-item" href="{{ url ('/Quotation/list') }}">
                                                <b> Quotation List </b>
                                            </a>
                                            <br>
                                            <br>
                                            <a class="dropdown-item" href="{{ url ('/Proforma/list') }}">
                                                <b> Proforma List </b>
                                            </a>
                                         </div>

                                    </li>
                                    <li class="nav-item dropdown ">
                                       <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                         <b>  Quality </b><span class="caret"></span>
                                       </a>

                                       <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                                           <a class="dropdown-item" href="{{ url ('/net_weight') }}">
                                               <b> Net Weight </b>
                                           </a>
                                           <br>
                                           <br>
                                           <a class="dropdown-item" href="{{ url ('/gross_weight') }}">
                                               <b> Gross Weight </b>
                                           </a>
                                           <br>
                                           <br>
                                           <a class="dropdown-item" href="{{ url ('/work_order/bun_trans') }}">
                                               <b> Bundle Transfer </b>
                                           </a>
                                           <br>
                                           <br>
                                           <a class="dropdown-item" href="{{ url ('/uts') }}">
                                               <b> Uts Testing Entry </b>
                                           </a>
                                           <br>
                                           <br>
                                           <a class="dropdown-link" href="{{ url ('/MasterRecord') }}">
                                               <b> Uts Master Record </b>
                                           </a>
                                           <br>
                                           <br>
                                           <a class="dropdown-item" href="{{ url ('/Spectro') }}">
                                               <b> Spectro </b>
                                           </a>

                                        </div>

                                   </li>
                                   <li class="nav-item dropdown ">
                                      <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                        <b>  Dispatch </b><span class="caret"></span>
                                      </a>

                                      <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                                          <a class="dropdown-item" href="{{ url ('/Mail/PreMail') }}">
                                              <b> Pre_Dispatch </b>
                                          </a>
                                          <br>
                                          <br>
                                          <a class="dropdown-item" href="{{ url ('/Mail/PostMail') }}">
                                              <b> Post_Dispatch </b>
                                          </a>
                                          <br>
                                          <br>
                                          <a class="dropdown-item" href="{{ url ('/work_order/bun_trans') }}">
                                              <b> Bundle Transfer </b>
                                          </a>
                                          <br>
                                          <br>
                                          <a class="dropdown-item" href="{{ url ('/invoice') }}">
                                              <b> Invoice Generating </b>
                                          </a>
                                          <br>
                                          <br>
                                          <a class="dropdown-item" href="{{ url ('/MasterRecord') }}">
                                              <b> MasterRecord </b>
                                          </a>
                                          <br>
                                          <br>
                                          <a class="dropdown-item" href="{{ url ('/ewaybill') }}">
                                              <b> EwayBill Generate </b>
                                          </a>
                                          <br>
                                          <br>
                                          <a class="dropdown-item" href="{{ url ('/invoice/list') }}">
                                              <b> EwayBill No.Update </b>
                                          </a>
                                          <br>
                                          <br>
                                          <a class="dropdown-item" href="{{ url ('/invoice/list') }}">
                                              <b> Cancel EwayBill </b>
                                          </a>
                                          <br>
                                          <br>
                                          <a class="dropdown-item" href="{{ url ('/invoice/list') }}">
                                              <b> Change LR No. </b>
                                          </a>
                                       </div>

                                  </li>
                                  <li class="nav-item dropdown ">
                                     <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                       <b>  Reports </b><span class="caret"></span>
                                     </a>

                                     <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                                         <a class="dropdown-item" href="{{ url ('/melting/record') }}">
                                             <b> Melting Record </b>
                                         </a>
                                         <br>
                                         <br>
                                         <a class="dropdown-item" href="{{ url ('/melting/gasrecord') }}">
                                             <b> Melting Gas Record </b>
                                         </a>
                                         <br>
                                         <br>
                                         <a class="dropdown-item" href="{{ url ('/Annealing/record') }}">
                                             <b> Annealing Record </b>
                                         </a>
                                         <br>
                                         <br>
                                         <a class="dropdown-item" href="{{ url ('/Draw/record') }}">
                                             <b> Draw Record </b>
                                         </a>
                                         <br>
                                         <br>
                                         <a class="dropdown-item" href="{{ url ('/uts/Testing') }}">
                                             <b> Uts Testing List </b>
                                         </a>
                                         <br>
                                         <br>
                                         <a class="dropdown-item" href="{{ url ('/Quotation/list') }}">
                                             <b> Quotation </b>
                                         </a>
                                         <br>
                                         <br>
                                         <a class="dropdown-item" href="{{ url ('/Proforma/list') }}">
                                             <b> Proforma </b>
                                         </a>
                                         <br>
                                         <br>
                                         <a class="dropdown-item" href="{{ url ('/invoice/list') }}">
                                             <b> Invoice List </b>
                                         </a>
                                         <br>
                                         <br>
                                         <a class="dropdown-item" href="{{ url ('/Mail/PreList') }}">
                                             <b> Pre Mail List </b>
                                         </a>
                                         <br>
                                         <br>
                                         <a class="dropdown-item" href="{{ url ('/Mail/PostList') }}">
                                             <b> Dispatch Mail List </b>
                                         </a>
                                         <br>
                                         <br>
                                         <a class="dropdown-item" href="{{ url ('/work_order/status') }}">
                                             <b> Wo Status </b>
                                         </a>
                                         <br>
                                         <br>
                                         <a class="dropdown-item" href="{{ url ('/Spectro/list') }}">
                                             <b> Spectro Details </b>
                                         </a>
                                         <br>
                                         <br>
                                         <a class="dropdown-item" href="{{ url ('/sales_order/status') }}">
                                             <b> Client Order History </b>
                                         </a>
                                      </div>

                                 </li>
                                 <li class="nav-item dropdown ">
                                    <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                      <b>  Shop Floor </b><span class="caret"></span>
                                    </a>

                                    <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                                        <a class="dropdown-item" href="{{ url ('/wo_galai') }}">
                                            <b> Wo V/S Galai </b>
                                        </a>
                                        <br>
                                        <br>
                                        <a class="dropdown-item" href="{{ url ('/Annealing') }}">
                                            <b> Annealing </b>
                                        </a>
                                        <br>
                                        <br>
                                        <a class="dropdown-item" href="{{ url ('/Draw') }}">
                                            <b> Draw Entry </b>
                                        </a>
                                        <br>
                                        <br>
                                        <a class="dropdown-item" href="{{ url ('/Annealing/profile') }}">
                                            <b> Annealing Profile </b>
                                        </a>
                                        <br>
                                        <br>
                                        <a class="dropdown-item" href="{{ url ('/melting/m_index') }}">
                                            <b> Melting Wt</b>
                                        </a>
                                        <br>
                                        <br>
                                        <a class="dropdown-item" href="{{ url ('/melting/weight') }}">
                                            <b> Galai Mela </b>
                                        </a>
                                      </div>

                                </li>

                                <li class="nav-item dropdown ">
                                   <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                     <b>  Inventory </b><span class="caret"></span>
                                   </a>

                                   <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                                       <a class="dropdown-item" href="{{ url ('/die/history') }}">
                                           <b> Die History </b>
                                       </a>
                                       <br>
                                       <br>
                                       <a class="dropdown-item" href="{{ url ('/Inward') }}">
                                           <b> Inward </b>
                                       </a>
                                       <br>
                                       <br>
                                       <a class="dropdown-item" href="{{ url ('/Inward/entry') }}">
                                           <b> Inward Material Entry </b>
                                       </a>
                                       <br>
                                       <br>
                                       <a class="dropdown-item" href="{{ url ('/page') }}">
                                           <b> Page </b>
                                       </a>
                                       <br>
                                       <br>
                                       <a class="dropdown-item" href="{{ url ('/party_package') }}">
                                           <b> Party Package </b>
                                       </a>
                                       <br>
                                       <br>
                                       <a class="dropdown-item" href="{{ url ('/die') }}">
                                           <b> Die Entry </b>
                                       </a>
                                     </div>

                               </li>
                               <li class="nav-item dropdown ">
                                  <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    <b>  Analytics </b><span class="caret"></span>
                                  </a>

                                  <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                                      <a class="dropdown-item" href="{{ url ('/') }}">
                                          <b> Melting Graph </b>
                                      </a>
                                      <br>
                                      <br>
                                      <a class="dropdown-item" href="{{ url ('/') }}">
                                          <b> Sales Graph </b>
                                      </a>


                                    </div>

                              </li>
                              @if(Auth::user()->type == 'Admin' || Auth::user()->type == 'admin')
                                      <li><a href="{{ url ('/user') }}"><i class="fa fa-sitemap fa-fw"></i><font color='#AB5187'><b>Users</b></Font></a></li>
                                       @endif
                                       <li class="nav-item dropdown ">
                                          <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                            <b>  {{ Auth::user()->name }} </b><span class="caret"></span>
                                          </a>

                                          <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                                              <a class="dropdown-item" href="{{ route('logout') }}"
                                                 onclick="event.preventDefault();
                                                               document.getElementById('logout-form').submit();">
                                                  <b> {{ __('Logout') }} </b>
                                              </a>
                                              <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                                  @csrf
                                              </form>
                                              @if(isset($pending_mso))
                                                    <li><a href="{{ url ('/sales_order/main') }}"><font color='red'><b>New order</b></Font></a></li>
                                              @endif
                                          </div>
                                      </li>
            </ul>
        <div  class="container">
			 <div class="row">
                <div class="col-lg-24">
                    <h1 class="page-header">@yield('page_heading')</h1>
                </div>
                <!-- /.col-lg-12 -->
           </div>

				@yield('section')

            <!-- /#page-wrapper -->
        </div>
    </div>
@stop
@section('js')
    <script src="{{asset('js/ajax-crud-modal-form.js')}}"></script>
    <script text="javascript">
	setInterval(function(){
		$(".blinker").fadeOut(500).fadeIn(500)
	}, 1000);
</script>

@endsection
