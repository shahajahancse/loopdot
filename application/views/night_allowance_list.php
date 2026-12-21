<!DOCTYPE html>
<html>
<head>
	 <meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="<?php echo base_url('/assets/bootstrap/css/bootstrap.min.css') ?>">
  <link rel="stylesheet" href="<?php echo base_url('/css/dataTables.min.css'); ?>">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">

  <script src="<?php echo base_url('/js/jquery-3.5.1.min.js') ?>"></script>
  <script src="<?php echo base_url('/js/dataTables.min.js') ?>"></script>
  <script src="<?php echo base_url('/assets/bootstrap/js/bootstrap.js') ?>"></script>

<style type='text/css'>
body
{
	font-family: Arial;
	font-size: 14px;
}
a {
    color: blue;
    text-decoration: none;
    font-size: 14px;
}
a:hover
{
	text-decoration: underline;
}
.pagination a{
  padding: 7px 10px;
  margin-right:5px;
  background: #28c8d8;
  color:#fff;
}
.pagination strong{
  padding: 7px 10px;
  margin-right:5px;
  background: #0d9488;
  color:#fff;
}

.dataTables_paginate .paginate_button:hover
{
    background: #28c8d8 !important;
    color:#fff !important;
}
.paginate_button.current, .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover,
.dataTables_paginate .paginate_button:active {
    background: #0d9488 !important;
    color:#fff !important;
}

table.dataTable thead th, table.dataTable thead td {
  border-bottom: none !important;
}
table.dataTable.no-footer {
  border-bottom: none;
}
</style>
</head>
<body style="background-color:#FCE9D9;">

    <div class="container" style="padding-top: 10px;">

        <nav class="navbar navbar-inverse">
            <div class="container-fluid">
              <div class="navbar-header">
                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar" aria-expanded="false" aria-controls="navbar">
                  <span class="sr-only">Toggle navigation</span>
                  <span class="icon-bar"></span>
                  <span class="icon-bar"></span>
                  <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="#">Night Allowance</a>
              </div>
              <div id="navbar" class="navbar-collapse collapse">
                <ul class="nav navbar-nav">
                  <li class="active"><a target="_top" href="<?php echo base_url('index.php/payroll_con')?>">Home</a></li>
                </ul>
                <div class="pull-right">
                  <form class="navbar-form pull-right" role="search">
                    <div class="input-group">
                      <input id="deptSearch" type="text" class="form-control" placeholder="Search">
                      <div class="input-group-btn">
                          <button type="submit" class="btn btn-default"><span class="glyphicon glyphicon-search"></span></button>
                      </div>
                    </div>
                  </form>
                </div>

              </div><!--/.nav-collapse -->
            </div><!--/.container-fluid -->
        </nav>
      <div class="row">
        <div class="col-md-12">
          <?php
          $success = $this->session->flashdata('success');
          if ($success != "") {
           ?>
           <div class="alert alert-success"><?php echo $success; ?></div>
           <?php
            }
            $failuer = $this->session->flashdata('failuer');
            if ($failuer) {
             ?>
           <div class="alert alert-failuer"><?php echo $failuer; ?></div>
           <?php
            }
            ?>

        </div>
      </div>
      <div class="row">
          <div class="col-md-12">
              <div class="col-md-6"><h3 style="margin-top: 0px; margin-bottom: 8px;">Night Allowance</h3></div>
              <div class="col-md-6 text-right">
                  <button type="button" class="btn btn-info" data-toggle="modal" data-target="#addNightAllowanceModal">Add Night Allowance</button>
              </div>
         </div>
      </div>

        <!-- <br> -->
           <div class="row">

                <div class="col-md-12">

                    <table class="table table-striped" id="mytable">
                      <thead>
                            <tr>
                                <th>Rules Name </th>
                                <th>Unit Name </th>
                                <th>Time </th>
                                <th>Night Time 2ND </th>
                                <th>Night Allowance</th>
                                <th>Night Allowance 2ND </th>
                                <th>Designation</th>
                            </tr>
                      </thead>
                        <tbody>


                            <?php
                         // print_r($pr_line);exit('keno?');


                            if(!empty($pr_night_allowance_rules)){ foreach($pr_night_allowance_rules as $night_allowance){?>

                                <tr>
                                    <td><?php echo $night_allowance['rules_name'] ?></td>
                                    <td><?php echo $night_allowance['unit_name'] ?></td>
                                    <td><?php echo $night_allowance['night_time'] ?></td>
                                    <td><?php echo $night_allowance['night_time_2nd'] ?></td>
                                    <td><?php echo $night_allowance['night_allowance'] ?></td>
                                    <td><?php echo $night_allowance['night_allowance_2nd'] ?></td>
                                    <td><?php echo $night_allowance['desig_name'] ?></td>
                                   </tr>
                            <?php } } ?>

                    	</tbody>
                    </table>
                    <!-- <div class="pagination"><?php echo $this->pagination->create_links(); ?></div> -->
                 </div>
           </div> <br><br>

    </div>

      <!-- Add Night Allowance Modal -->
      <div id="addNightAllowanceModal" class="modal fade" role="dialog">
        <div class="modal-dialog">
          <form method="post" action="<?php echo base_url('index.php/setup_con/night_allowance_add'); ?>" onsubmit="var btn=this.querySelector('button[type=submit]'); if(btn){btn.disabled=true; btn.innerText='Saving...';}">
            <div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Add Night Allowance</h4>
              </div>
              <div class="modal-body">
                <div class="form-group">
                  <label for="na_rules_name">Rules Name</label>
                  <input type="text" class="form-control" id="na_rules_name" name="rules_name" required>
                </div>
                <div class="form-group">
                  <label for="na_unit_id">Unit Name</label>
                  <select class="form-control" id="na_unit_id" name="unit_id" required>
                    <option value="">Select Unit</option>
                    <?php if (!empty($units)): foreach ($units as $u): ?>
                      <option value="<?php echo (int)$u->unit_id; ?>"><?php echo htmlspecialchars($u->unit_name, ENT_QUOTES, 'UTF-8'); ?></option>
                    <?php endforeach; endif; ?>
                  </select>
                </div>
                <div class="row">
                  <div class="col-sm-6">
                    <div class="form-group">
                      <label for="na_night_time">Time (HH:MM:SS)</label>
                      <input type="time" step="1" class="form-control" id="na_night_time" name="night_time" value="23:00:00" required>
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="form-group">
                      <label for="na_night_time_2nd">Night Time 2ND (HH:MM:SS)</label>
                      <input type="time" step="1" class="form-control" id="na_night_time_2nd" name="night_time_2nd" value="00:00:00" required>
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-sm-6">
                    <div class="form-group">
                      <label for="na_night_allowance">Night Allowance</label>
                      <input type="number" class="form-control" id="na_night_allowance" name="night_allowance" value="0" required>
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="form-group">
                      <label for="na_night_allowance_2nd">Night Allowance 2ND</label>
                      <input type="number" class="form-control" id="na_night_allowance_2nd" name="night_allowance_2nd" value="0" required>
                    </div>
                  </div>
                </div>
                <div class="form-group">
                  <label for="na_desig_id">Designation (Ctrl + Click to select multiple)</label>
                  <select class="form-control" id="na_desig_id" name="desig_id[]" multiple style="height: 140px;" required>
                    <?php if (!empty($designations)): foreach ($designations as $d): ?>
                      <option value="<?php echo (int)$d->desig_id; ?>"><?php echo htmlspecialchars($d->desig_name, ENT_QUOTES, 'UTF-8'); ?></option>
                    <?php endforeach; endif; ?>
                  </select>
                </div>
              </div>
              <div class="modal-footer">
                <button type="submit" class="btn btn-success">Save</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
              </div>
            </div>
          </form>
        </div>
      </div>

      <script type="text/javascript">
        $(document).ready(function() {
            var oTable = $('#mytable').DataTable();
            $('#mytable_filter').css({"display": "none"});
            $('#mytable_length').css({"display": "none"});
            $('#deptSearch').keyup(function(){
              oTable.search($(this).val()).draw();
            });
        });
      </script>
</body>
</html>
