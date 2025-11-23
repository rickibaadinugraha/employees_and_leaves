<h2>Edit Leave</h2>

<form method="post" action="<?= site_url('leaves/edit/' . $leave['id']) ?>" class="row g-3">

  <div class="col-md-6">
    <label for="employee_id" class="form-label">Employee</label>
    <select name="employee_id" id="employee_id" class="form-control" required onchange="updateEmployeeInfo(this)">
      <option value="">Select Employee</option>
      <?php foreach ($employees as $e): ?>
        <option value="<?= esc($e['id']) ?>" <?= $e['id'] == $leave['employee_id'] ? 'selected' : '' ?>>
          <?= esc($e['name']) ?> (<?= esc($e['nip']) ?>)
        </option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="col-md-6">
    <label for="nip" class="form-label">NIP</label>
    <input type="text" class="form-control" id="nip" name="nip" value="<?= esc($leave['nip']) ?>" readonly>
  </div>

  <div class="col-md-6">
    <label for="employee_name" class="form-label">Employee Name</label>
    <input type="text" class="form-control" id="employee_name" name="employee_name" value="<?= esc($leave['employee_name']) ?>" readonly>
  </div>

  <div class="col-md-6">
    <label for="leave_date" class="form-label">Leave Date</label>
    <input type="date" class="form-control" id="leave_date" name="leave_date" value="<?= esc($leave['leave_date']) ?>" required>
  </div>

  <div class="col-md-12">
    <label for="notes" class="form-label">Notes</label>
    <textarea name="notes" id="notes" class="form-control"><?= esc($leave['notes']) ?></textarea>
  </div>

  <div class="col-12 mt-3">
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="<?= site_url('leaves') ?>" class="btn btn-secondary">Cancel</a>
  </div>
</form>

<script>
  function updateEmployeeInfo(select) {
    const selected = select.options[select.selectedIndex];
    const text = selected.text; // format: Name (NIP)
    const match = text.match(/\(([^)]+)\)/);
    document.getElementById('nip').value = match ? match[1] : '';
    document.getElementById('employee_name').value = selected.text.split(' (')[0];
  }
</script>