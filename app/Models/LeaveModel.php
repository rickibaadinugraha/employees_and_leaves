<?php

namespace App\Models;

use CodeIgniter\Model;

class LeaveModel extends Model
{
  protected $table = 'leaves';
  protected $primaryKey = 'id';
  protected $allowedFields = ['employee_id', 'nip', 'employee_name', 'leave_date', 'notes', 'created_at'];
  protected $useTimestamps = true;
}
