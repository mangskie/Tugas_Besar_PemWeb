<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\EmployeeModel;

class Employee extends BaseController
{
    protected $employee;

    public function __construct()
    {
        $this->employee = new EmployeeModel();
    }

    public function index()
    {
        $data['employees'] = $this->employee->findAll();
        return view('employee/index', $data);
    }

    public function create()
    {
        return view('employee/create');
    }

    public function store()
    {
        $this->employee->save($this->request->getPost());
        return redirect()->to('/employee')->with('success', 'Data berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data['employee'] = $this->employee->find($id);
        return view('employee/edit', $data);
    }

    public function update($id)
    {
        $this->employee->update($id, $this->request->getPost());
        return redirect()->to('/employee')->with('success', 'Data berhasil diupdate.');
    }

    public function delete($id)
    {
        $this->employee->delete($id);
        return redirect()->to('/employee')->with('success', 'Data berhasil dihapus.');
    }
}
