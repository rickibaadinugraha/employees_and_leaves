<h2>Leaves</h2>

<form method="get" action="<?= site_url('leaves') ?>" class="mb-3 d-flex">
  <input type="text" name="keyword" class="form-control me-2" placeholder="Search NIP, Name, or Date" value="<?= esc($keyword) ?>">
  <button type="submit" class="btn btn-primary">Search</button>
</form>

<a href="<?= site_url('leaves/add') ?>" class="btn btn-success mb-3">Add Leave</a>

<table class="table table-striped table-bordered">
  <thead class="table-primary">
    <tr>
      <th>No</th>
      <th>NIP</th>
      <th>Employee Name</th>
      <th>Leave Date</th>
      <th>Notes</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php if (!empty($leaves)): ?>
      <?php $no = 1; ?>
      <?php foreach ($leaves as $l): ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= esc($l['nip']) ?></td>
          <td><?= esc($l['employee_name']) ?></td>
          <td><?= esc($l['leave_date']) ?></td>
          <td><?= esc($l['notes']) ?></td>
          <td>
            <a href="<?= site_url('leaves/edit/' . $l['id']) ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="<?= site_url('leaves/delete/' . $l['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure to delete this leave?')">Delete</a>
          </td>
        </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr>
        <td colspan="6" class="text-center">No leaves found</td>
      </tr>
    <?php endif; ?>
  </tbody>
</table>