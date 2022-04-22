  @guest

  @else
@extends('layouts.dashboard')
@section('section')

  <!-- For Die History -->
<form method="post" action="{{action('dieController@die_history')}}" class="form form-inline">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">


<center>
 <font size='5px'><b>Die History</b></font>
</center>

<div class="userflex-container">


<div>
<label style='font-weight: normal;font-size: 13px;'>DIE NUMBER :&nbsp;</label><input class="form-control" id="searchoutdate" placeholder="Search Die Number" name="searchdie" type="number"  step='0.001' value='<?php echo $die; ?>'/>  
</div>


<div>
<input type="submit" id="submit" name="submit" class="btn btn-primary"  value="Display" style='margin-top:0px'>
</div>

<div>
<input type="submit" id="submit" name="submit" class="btn btn-primary"  value="Clear Selection" style='margin-top:0px'>  
</div>

<div>

</div>

<?php
error_reporting(0);
 ?>
</div>


<div class="container-fluid table-responsive" style="padding: 0;border:0px;overflow-x:scroll;clear:both;padding:0px" align="center" >
      <table class="table table-bordered table-responsive" style='border: 1px solid #ddd;' >
        <thead>
        <tr>
            <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
            <th style="vertical-align: middle;">
             Die Old Size
            </th>
            <th style="vertical-align: middle;">
             Out Date
            </th>
            <th style="vertical-align: middle;">
             Die New Size
            </th>

            <th style="vertical-align: middle;">
              In Date
            </th>

        </tr>
        </thead>
        <tbody>
          <tr>
            <td>
                      <input class="form-control" id="searcholdsize"  placeholder="Search" style='width:100%' name="searcholdsize" type="text" value='<?php echo $old_size;?>'/>
            </td>
            <td>
                                <input class="form-control" id="searchoutdate"
                                           placeholder="Search" name="searchoutdate"
                                           type="date" value='<?php echo $outdate; ?>' style='width:100%'/>
            </td>
            <td>
                                    <input class="form-control" id="searchnewsize"
                                           placeholder="Search" name="searchnewsize"
                                           type="text" value='<?php echo $new_size; ?>' style='width:100%' />
            </td>
            <td>
                                    <input class="form-control" id="searchindate"
                                           placeholder="Search" name="searchindate"
                                           type="date" value='<?php echo $indate; ?>' style='width:100%'/>
            </td>

          </tr>

        <?php

      if(empty($die_history[0]))
      {
        ?>
        <tr>
        <td style='vertical-align: middle' align='center' colspan="4"><font color='red'><h3><b>NO DATA FOUND</b></h3></font></td>";
        </tr>
      <?php
    }
      //
        ?>
        @foreach($die_history as $die)
            <tr>

                <td style="vertical-align: middle">{{$die->size }}</td>
                <td style="vertical-align: middle">{{date('d-m-Y',strtotime($die->outdate))}}</td>
                <td style="vertical-align: middle">{{$die->newsize }}</td>
                @if($die->indate != '')
                <td style="vertical-align: middle">{{date('d-m-Y',strtotime($die->indate))}}</td>
                @else
                <td style="vertical-align: middle"></td>
                @endif
            </tr>
        @endforeach
        </tbody>
    </table>
    <nav>

    </nav>
@endguest
@stop
</div>
