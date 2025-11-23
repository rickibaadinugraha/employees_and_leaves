<h2>Add Leave</h2>
<form method="post" action="<?= base_url('leaves/add') ?>" class="row g-3">
  <div class="col-md-6">
    <label for="employee_id" class="form-label">Employee</label>
    <select class="form-select" id="employee_id" name="employee_id" required>
      <?php foreach ($employees as $e): ?>
        <option value="<?= $e['id'] ?>"><?= esc($e['name']) ?> (<?= esc($e['nip']) ?>)</option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-6">
    <label for="leave_date" class="form-label">Leave Start Date</label>
    <input type="date" class="form-control" id="leave_date" name="leave_date" required>
  </div>
  <div class="col-md-6">
    <label for="leave_days" class="form-label">Leave Duration (days)</label>
    <input type="number" class="form-control" id="leave_days" name="leave_days" value="1" min="1">
  </div>
  <div class="col-md-12">
    <label for="notes" class="form-label">Notes</label>
    <textarea class="form-control" id="notes" name="notes"></textarea>
  </div>
  <div class="col-12">
    <button type="submit" class="btn btn-primary">Save</button>
    <a href="<?= base_url('leaves') ?>" class="btn btn-secondary">Cancel</a>
  </div>
</form>