<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Staff, StaffAttendance, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        $query = Staff::with('user');
        if ($request->filled('role')) $query->where('role', $request->role);
        if ($request->filled('status')) $query->where('status', $request->status);
        $staff = $query->paginate(15);
        return view('admin.staff.index', compact('staff'));
    }

    public function create()
    {
        return view('admin.staff.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'phone' => 'required|string',
            'password' => 'required|min:6',
            'role' => 'required|in:receptionist,cleaner,manager,chef,security,maintenance',
            'salary' => 'required|numeric',
            'joining_date' => 'required|date',
            'shift' => 'required|in:morning,evening,night',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => 'staff',
        ]);

        Staff::create([
            'user_id' => $user->id,
            'role' => $request->role,
            'department' => $request->department,
            'salary' => $request->salary,
            'joining_date' => $request->joining_date,
            'shift' => $request->shift,
            'address' => $request->address,
            'emergency_contact' => $request->emergency_contact,
        ]);

        return redirect()->route('admin.staff.index')->with('success', 'Staff added successfully.');
    }

    public function edit(Staff $staff)
    {
        $staff->load('user');
        return view('admin.staff.edit', compact('staff'));
    }

    public function update(Request $request, Staff $staff)
    {
        $request->validate([
            'role' => 'required|string',
            'salary' => 'required|numeric',
            'shift' => 'required|string',
            'status' => 'required|string',
        ]);

        $staff->update($request->only(['role','department','salary','joining_date','shift','status','address','emergency_contact']));
        $staff->user->update($request->only(['name','phone']));

        return back()->with('success', 'Staff updated.');
    }

    public function destroy(Staff $staff)
    {
        $staff->user->update(['status' => 'inactive']);
        $staff->delete();
        return back()->with('success', 'Staff removed.');
    }

    public function attendance()
    {
        $staff = Staff::with(['user', 'attendance' => function($q) {
            $q->whereDate('date', today());
        }])->where('status', 'active')->get();

        return view('admin.staff.attendance', compact('staff'));
    }

    public function markAttendance(Request $request)
    {
        $request->validate([
            'staff_id' => 'required|exists:staff,id',
            'status' => 'required|in:present,absent,half_day,leave',
            'check_in' => 'nullable|date_format:H:i',
            'check_out' => 'nullable|date_format:H:i',
        ]);

        StaffAttendance::updateOrCreate(
            ['staff_id' => $request->staff_id, 'date' => today()],
            $request->only(['status','check_in','check_out','notes'])
        );

        return back()->with('success', 'Attendance marked.');
    }
}
