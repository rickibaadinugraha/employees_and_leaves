<h2>Add Employee</h2>
<form method="post" action="<?= base_url('employees/add') ?>" class="row g-3">

  <div class="col-md-6">
    <label for="nip" class="form-label">NIP (Auto-generated)</label>
    <input type="text" class="form-control" id="nip" name="nip" value="<?= uniqid() ?>" readonly style="background-color:darkgray;">
  </div>

  <div class="col-md-6">
    <label for="name" class="form-label">Employee Name</label>
    <input type="text" class="form-control" id="name" name="name" required>
  </div>

  <div class="col-md-6">
    <label for="gender" class="form-label">Gender</label>
    <select name="gender" id="gender" class="form-control">
      <option value="">Select Gender</option>
      <option value="Male">Male</option>
      <option value="Female">Female</option>
    </select>
  </div>

  <div class="col-md-6">
    <label for="phone_number" class="form-label">Phone Number</label>
    <input type="text" class="form-control" id="phone_number" name="phone_number">
  </div>

  <div class="col-md-6">
    <label for="address" class="form-label">Address</label>
    <textarea name="address" id="address" class="form-control"></textarea>
  </div>

  <div class="col-md-6">
    <label for="date_birth" class="form-label">Date of Birth</label>
    <input type="date" name="date_birth" id="date_birth" class="form-control">
  </div>

  <div class="col-12">
    <button type="submit" class="btn btn-primary">Save</button>
    <a href="<?= base_url('employees') ?>" class="btn btn-secondary">Cancel</a>
  </div>
</form>