<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Employee;

class EmployeeController extends Controller
{   // Get all employees
    public function index(){
        return response()->json(Employee::all());
    }

    //Add new employee
    public function store(Request $request){
        $employee = Employee::create($request->all());

        return response()->json($employee, 201);
    }

    //Payroll Calculation

    public function payroll($id){
        $emp = Employee::findOrFail($id);
        $hra = $emp->basic_salary * 0.20;
        $pf = $emp->basic_salary * 0.12;
        $tax = $emp->basic_salary * 0.10;

        $gross = $emp->basic_salary + $hra;

        $deductions = $pf + $tax;

        $net = $gross -$deductions;

        return response()->json([
            'name' => $emp->name,
            'designation' => $emp->designation,
            'basic_salary' => $emp->basic_salary,
            'hra' => $hra,
            'pf' => $pf,
            'tax' => $tax,
            'net_salary' =>$net
        ]);
    }
}
