<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Skill Process</title>
  <link rel="shortcut icon" href="<?php echo base_url('awedget/assets/img/loopdot.png'); ?>" />
  <link rel="stylesheet" href="<?php echo base_url('/assets/bootstrap/css/bootstrap.min.css'); ?>">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
  <script src="<?php echo base_url('/js/jquery-3.5.1.min.js'); ?>"></script>
  <script src="<?php echo base_url('/js/dataTables.min.js'); ?>"></script>
  <script src="<?php echo base_url('/assets/bootstrap/js/bootstrap.js'); ?>"></script>
  <style type="text/css">
    body {
      font-family: Arial, sans-serif;
      font-size: 14px;
      background-color: #FCE9D9;
    }
    .panel-custom {
      margin-top: 15px;
    }
  </style>
</head>
<body>
  <div class="container" style="padding-top: 10px;">
    <nav class="navbar navbar-inverse">
      <div class="container-fluid">
        <div class="navbar-header">
          <span class="navbar-brand" style="color: #fff;">Skill Process</span>
        </div>
        <div class="collapse navbar-collapse">
          <ul class="nav navbar-nav">
            <li class="active"><a target="_top" href="<?php echo base_url('index.php/payroll_con'); ?>">Home</a></li>
          </ul>
          <div class="pull-right" style="padding-top: 8px;">
            <button type="button" class="btn btn-success btn-sm" data-toggle="modal" data-target="#addSkillModal">
              + Add Skill Process
            </button>
          </div>
        </div>
      </div>
    </nav>

    <?php if ($this->session->flashdata('success')): ?>
      <div class="alert alert-success alert-dismissible">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <?php echo htmlspecialchars($this->session->flashdata('success'), ENT_QUOTES, 'UTF-8'); ?>
      </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
      <div class="alert alert-danger alert-dismissible">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <?php echo htmlspecialchars($this->session->flashdata('error'), ENT_QUOTES, 'UTF-8'); ?>
      </div>
    <?php endif; ?>

    <div class="panel panel-default panel-custom">
      <div class="panel-heading"><strong>Skill Process List</strong></div>
      <div class="panel-body">
        <table id="skillProcessTable" class="table table-striped table-bordered">
          <thead>
            <tr>
              <th style="width: 80px;">SL</th>
              <th>Skill Process</th>
              <th style="width: 120px;">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($skill_processes)): ?>
              <?php $sl = 1; foreach ($skill_processes as $row): ?>
                <tr>
                  <td><?php echo $sl++; ?></td>
                  <td><?php echo htmlspecialchars($row->skill_process, ENT_QUOTES, 'UTF-8'); ?></td>
                  <td>
                    <button
                      type="button"
                      class="btn btn-primary btn-xs edit-skill-btn"
                      data-id="<?php echo (int)$row->id; ?>"
                      data-name="<?php echo htmlspecialchars($row->skill_process, ENT_QUOTES, 'UTF-8'); ?>"
                    >Edit</button>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Add Modal -->
  <div id="addSkillModal" class="modal fade" role="dialog">
    <div class="modal-dialog">
      <form method="post" action="<?php echo base_url('index.php/setup_con/skill_process_add'); ?>">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title">Add Skill Process</h4>
          </div>
          <div class="modal-body">
            <div class="form-group">
              <label for="add_skill_process">Skill Process Name</label>
              <input type="text" class="form-control" id="add_skill_process" name="skill_process" required>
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

  <!-- Edit Modal -->
  <div id="editSkillModal" class="modal fade" role="dialog">
    <div class="modal-dialog">
      <form id="editSkillForm" method="post" action="">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title">Edit Skill Process</h4>
          </div>
          <div class="modal-body">
            <div class="form-group">
              <label for="edit_skill_process">Skill Process Name</label>
              <input type="text" class="form-control" id="edit_skill_process" name="skill_process" required>
            </div>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-primary">Update</button>
            <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <script>
    $(document).ready(function () {
      $('#skillProcessTable').DataTable();

      $(document).on('click', '.edit-skill-btn', function () {
        var id = $(this).data('id');
        var name = $(this).data('name');
        $('#edit_skill_process').val(name);
        $('#editSkillForm').attr('action', '<?php echo base_url('index.php/setup_con/skill_process_edit'); ?>/' + id);
        $('#editSkillModal').modal('show');
      });
    });
  </script>
</body>
</html>
