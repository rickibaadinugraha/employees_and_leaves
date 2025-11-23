<?php

namespace App\Controllers;

use App\Models\LeaveModel;
use App\Models\EmployeeModel;
use CodeIgniter\Controller;

class LeaveController extends Controller
{
  public function index()
  {
    $model = new LeaveModel();

    // Ambil keyword search
    $keyword = $this->request->getGet('keyword');

    if ($keyword) {
      $leaves = $model
        ->like('nip', $keyword)
        ->orLike('employee_name', $keyword)
        ->orLike('leave_date', $keyword)
        ->orderBy('leave_date', 'ASC')
        ->findAll();
    } else {
      $leaves = $model->orderBy('leave_date', 'ASC')->findAll();
    }

    $data['leaves'] = $leaves;
    $data['keyword'] = $keyword;

    echo view('templates/header');
    echo view('leaves/list', $data);
    echo view('templates/footer');
  }

  public function add()
  {
    $employeeModel = new EmployeeModel();
    $leaveModel = new LeaveModel();

    if ($this->request->getPost()) {
      $employee_id = $this->request->getPost('employee_id');
      $employee = $employeeModel->find($employee_id);
      $employee_name = $employee['name'];
      $nip = $employee['nip'];
      $start_date = $this->request->getPost('leave_date');
      $days = (int)$this->request->getPost('leave_days');

      for ($i = 0; $i < $days; $i++) {
        $date = date('Y-m-d', strtotime($start_date . " +$i days"));
        $leaveModel->save([
          'employee_id' => $employee_id,
          'nip' => $nip,
          'employee_name' => $employee_name,
          'leave_date' => $date,
          'notes' => $this->request->getPost('notes')
        ]);
      }

      return redirect()->to('/leaves');
    }

    $data['employees'] = $employeeModel->findAll();
    echo view('templates/header');
    echo view('leaves/add', $data);
    echo view('templates/footer');
  }

  public function edit($id)
  {
    $leaveModel = new LeaveModel();
    $employeeModel = new EmployeeModel();

    if ($this->request->getPost()) {
      $leaveModel->update($id, [
        'employee_id' => $this->request->getPost('employee_id'),
        'nip' => $this->request->getPost('nip'),
        'employee_name' => $this->request->getPost('employee_name'),
        'leave_date' => $this->request->getPost('leave_date'),
        'notes' => $this->request->getPost('notes')
      ]);
      return redirect()->to('/leaves');
    }

    $data['leave'] = $leaveModel->find($id);
    $data['employees'] = $employeeModel->findAll();

    echo view('templates/header');
    echo view('leaves/edit', $data);
    echo view('templates/footer');
  }

  public function delete($id)
  {
    $leaveModel = new LeaveModel();
    $leaveModel->delete($id);
    return redirect()->to('/leaves');
  }

  public function popupEmployee()
  {
    $model = new EmployeeModel();
    $data['employees'] = $model->findAll();
    echo view('leaves/popup_employee', $data);
  }
}
