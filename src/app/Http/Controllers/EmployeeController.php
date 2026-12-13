<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;

class EmployeeController extends Controller
{
 public function index() {
        $employees=Employee::all();
        return view('employees.index',['employees'=>$employees]);
}


public function filterById() {
$employees = Employee::orderBy('emp_id','asc')->get();

return view('employees.index', compact('employees'));
}

public function filterByLastName(){
    $employees=Employee::orderBy('emp_lastname','asc')->orderBy('emp_firstname','asc')->get();
    return view('employees.index', compact('employees'));

}

public function filterByLastNameStartsWith(){
    $employees=Employee::where('emp_lastname','like','A%')->orderBy('emp_lastname','asc')->orderBy('emp_firstname','asc')->get();
        return view('employees.index', compact('employees'));

}

public function filterByBornIn(){
    $employees=Employee::whereYear('emp_birth_date','=',1990)->orderBy('emp_lastname','asc')->orderBy('emp_firstname','asc')->get();
        return view('employees.index', compact('employees'));

}
//
}
