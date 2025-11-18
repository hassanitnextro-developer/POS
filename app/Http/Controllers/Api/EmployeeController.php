<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\Employee;

class EmployeeController extends Controller
{
    // ✅ 1. Create Employee
    public function storeEmp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'fname'   => 'required|string|max:255',
            'lname'   => 'required|string|max:255',
            'email'   => 'required|email|unique:employees,email',
            'image'   => 'nullable|image',
            'phone' => 'required|string|max:15',
            'address' => 'required|string',
            'country' => 'required|string',
            'state'   => 'required|string',
            'city'    => 'nullable|string',
            'postal'  => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        $emp = new Employee();
        $emp->user_id = Auth::id();
        $emp->fill($request->only([
            'fname', 'lname', 'email', 'phone',
            'country', 'city', 'state', 'address', 'postal'
        ]));

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = uniqid().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('uploads/employees'), $imageName);
            $emp->image = 'uploads/employees/'.$imageName;
        }

        $emp->save();

        return response()->json([
            'status' => true,
            'message' => 'Employee created successfully!',
            'employee' => $emp
        ]);
    }

    // ✅ 2. List Employees (Admin/User)
    public function listEmp()
    {
        $user = Auth::user();

        if ($user->role->has_full_access) {
            $employees = Employee::with('user')->latest()->get();
        } else {
            $employees = Employee::where('user_id', $user->id)->with('user')->latest()->get();
        }

        return response()->json([
            'status' => true,
            'employees' => $employees
        ]);
    }

    // ✅ 3. Update Employee
    public function updateEmp(Request $request, $id)
    {
        $user = Auth::user();

if ($user->role->has_full_access) {
    $emp = Employee::find($id);
} else {
    $emp = Employee::where('user_id', $user->id)->find($id);
}

        if (!$emp) {
            return response()->json(['status' => false, 'message' => 'Employee not found'], 404);
        }
        $validator = Validator::make($request->all(), [
            'fname'   => 'required|string|max:255',
            'lname'   => 'required|string|max:255',
          'email' => 'required|email|unique:employees,email,' . $id,

            'image'   => 'nullable|image',
            'phone' => 'required|string|max:15',
            'address' => 'required|string',
            'country' => 'required|string',
            'state'   => 'required|string',
            'city'    => 'nullable|string',
            'postal'  => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        $emp->user_id = Auth::id();
        $emp->fill($request->only([
            'fname', 'lname', 'email', 'phone',
            'country', 'city', 'state', 'address', 'postal'
        ]));

        if ($request->hasFile('image')) {
            if ($emp->image && file_exists(public_path($emp->image))) {
                unlink(public_path($emp->image));
            }
            $image = $request->file('image');
            $imageName = uniqid().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('uploads/employees'), $imageName);
            $emp->image = 'uploads/employees/'.$imageName;
        }

        $emp->save();

        return response()->json([
            'status' => true,
            'message' => 'Employee updated successfully!',
            'employee' => $emp
        ]);
    }

    // ✅ 4. Delete Employee
    public function deleteEmp($id)
    {
        $user = Auth::user();

if ($user->role->has_full_access) {
    $emp = Employee::find($id);
} else {
    $emp = Employee::where('user_id', $user->id)->find($id);
}

        if (!$emp) {
            return response()->json(['status' => false, 'message' => 'Employee not found'], 404);
        }

        if ($emp->image && file_exists(public_path($emp->image))) {
            unlink(public_path($emp->image));
        }
        $emp->delete();
        return response()->json([
            'status' => true,
            'message' => 'Employee deleted successfully!'
        ]);
    }

    // ✅ 5. Get Single Employee (optional)
    public function editEmp($id)
    {
        $user=Auth::user();
        if ($user->role->has_full_access) {
            $employees = Employee::find($id);
        } else {
            $employees = Employee::where('user_id', $user->id)->find($id);
        }
        if (!$employees) {
            return response()->json(['status' => false, 'message' => 'Employee not found'], 404);
        }

        return response()->json([
            'status' => true,
            'employee' => $employees
        ]);
    }
}
