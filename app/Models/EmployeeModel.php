<?php

namespace App\Models;

use CodeIgniter\Model;

class EmployeeModel extends Model
{
  protected $table = 'employees';
  protected $primaryKey = 'id';
  protected $allowedFields = ['nip', 'name', 'gender', 'phone_number', 'address', 'date_birth', 'created_at', 'updated_at'];
  protected $useTimestamps = true;
}
