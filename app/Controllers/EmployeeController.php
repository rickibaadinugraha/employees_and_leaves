<?php

namespace App\Controllers;

use App\Models\EmployeeModel;
use CodeIgniter\Controller;

class EmployeeController extends Controller
{
  public function index()
  {
    $model = new EmployeeModel();

    $keyword = $this->request->getGet('keyword'); // get search input

    if ($keyword) {
      $employees = $model
        ->like('nip', $keyword)
        ->orLike('name', $keyword)
        ->orderBy('nip', 'ASC')
        ->findAll();
    } else {
      $employees = $model->orderBy('nip', 'ASC')->findAll();
    }

    $data['employees'] = $employees;
    $data['keyword'] = $keyword; // to keep input value
    echo view('templates/header');
    echo view('employees/list', $data);
    echo view('templates/footer');
  }

  public function add()
  {
    // dd($this->request->getPost(), $this->request->getMethod());
    // dd($this->request->getPost());
    $model = new EmployeeModel();

    if ($this->request->getPost()) {
      $model = new EmployeeModel();
      $data = [
        'nip' => uniqid(),
        'name' => $this->request->getPost('name'),
        'gender' => $this->request->getPost('gender'),
        'phone_number' => $this->request->getPost('phone_number'),
        'address' => $this->request->getPost('address'),
        'date_birth' => $this->request->getPost('date_birth')
      ];

      if (!$model->save($data)) {
        dd($model->errors());  // Shows validation / DB errors
      } else {
        dd('Saved!', $data);
      }
    }


    echo view('templates/header');
    echo view('employees/add');
    echo view('templates/footer');
  }
}
