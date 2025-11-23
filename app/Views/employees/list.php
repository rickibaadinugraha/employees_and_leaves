<h2>Employees</h2>

<form method="get" action="<?= base_url('employees') ?>" class="mb-3 d-flex">
  <input type="text" name="keyword" class="form-control me-2" placeholder="Search NIP or Name" value="<?= esc($keyword) ?>">
  <button type="submit" class="btn btn-primary">Search</button>
</form>

<a href="<?= site_url('employees/add') ?>" class="btn btn-success mb-3">Add Employee</a>

<table class="table table-striped table-bordered">
  <thead class="table-primary">
    <tr>
      <th>No</th>
      <th>NIP</th>
      <th>Name</th>
      <th>Gender</th>
      <th>Phone Number</th>
      <th>Address</th>
      <th>Date of Birth</th>
    </tr>
  </thead>
  <tbody>
    <?php if (!empty($employees)): ?>
      <?php $no = 1; ?>
      <?php foreach ($employees as $e): ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= esc($e['nip']) ?></td>
          <td><?= esc($e['name']) ?></td>
          <td><?= esc($e['gender']) ?></td>
          <td><?= esc($e['phone_number']) ?></td>
          <td><?= esc($e['address']) ?></td>
          <td><?= esc($e['date_birth']) ?></td>
        </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr>
        <td colspan="7" class="text-center">No employees found</td>
      </tr>
    <?php endif; ?>
  </tbody>
</table>