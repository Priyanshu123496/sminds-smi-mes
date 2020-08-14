  @guest

  @else
@extends('layouts.dashboard')
@section('section')
  <!-- For Die History -->
<form method="post" action="{{action('dieController@die_history')}}" class="form">

<input type="hidden"  name="_token" value="{{ csrf_token() }}">

<!--<div class="container">
--><div class="float-left">
<input type="submit" id="submit" name="submit" class="btn btn-primary" style="color: white" value="Display">
<input type="submit" id="submit" name="submit" class="btn btn-primary" style="color: white" value="Clear Selection">
<br>
  <b>DIE NUMBER:</b><input class="form-control" id="searchoutdate"
             placeholder="Search Die Number" name="searchdie"
             type="number" style='width:25%' step='0.001' value='<?php echo $die; ?>'/>
      <center><h1 style="font-size: 2.5rem">Die History</h1></center>
</div>
<?php
error_reporting(0);
 ?>
<div class="table-responsive">
<table class="table table-bordered bg-light">
        <thead class="bg-dark">
        <tr>
            <!--<th width="60px" style="vertical-align: middle;text-align: center">No</th>-->
            <th style="vertical-align: middle">
             Die Old Size
            </th>
            <th style="vertical-align: middle">
             Out Date
            </th>
            <th style="vertical-align: middle">
             Die New Size
            </th>

            <th style="vertical-align: middle">
              In Date
            </th>

        </tr>
        </thead>
        <tbody>
          <tr>
            <td>
                      <input class="form-control" id="searcholdsize"  placeholder="Search" name="searcholdsize" type="text" value='<?php echo $old_size;?>'/>
            </td>
            <td>
                                <input class="form-control" id="searchoutdate"
                                           placeholder="Search" name="searchoutdate"
                                           type="date" value='<?php echo $outdate; ?>'/>
            </td>
            <td>
                                    <input class="form-control" id="searchnewsize"
                                           placeholder="Search" name="searchnewsize"
                                           type="text" value='<?php echo $new_size; ?>'/>
            </td>
            <td>
                                    <input class="form-control" id="searchindate"
                                           placeholder="Search" name="searchindate"
                                           type="date" value='<?php echo $indate; ?>'/>
            </td>

          </tr>

        <?php

      if(empty($die_history[0]))
      {
        ?>
        <td style='vertical-align: middle' align='center' colspan="6"><font color='red'><h3><b>NO DATA FOUND</b></h3></font></td>";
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
