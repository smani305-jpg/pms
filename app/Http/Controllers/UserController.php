<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\User;
use App\Models\Parking;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\ParkingController;

class UserController extends Controller
{

 
// -------------------------------------

public function admin_dashboard() 
{
    return view('admin_dashboard', ParkingController::getParkingStats());
}
// -------------------------------------


// -------------------------------------

  // -------------------------------------
  public function add_employee()
    {
    return view('add_employee');
  } 
  // -------------------------------------
    public function userlist()
  {
    $users = User::simplePaginate(10);
    return view('user_list', compact('users'));
  }
  // -------------------------------------
 
  // -------------------------------------
public function employee_dashboard()
  {
    return view('employee_dashboard', ParkingController::getParkingStats());
  }
  // -------------------------------------

    // -------------------------------------      

  

  //register employee
 public function register_employee(Request $request)
{
    $validatedData = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'role' => 'required|in:admin,employee',
        'password' => 'required|string|min:2',
    ]);

    // This one line replaces the manual mapping above
    User::create([
        'name' => $validatedData['name'],
        'email' => $validatedData['email'],
        'role' => $validatedData['role'],
        'password' => Hash::make($validatedData['password']),
        'joined_at' => now(),
    ]);

    return redirect()->back()->with('success', 'Employee added!');
}
public function fetch_users(Request $request)
{
    $users = User::paginate(10);
    return view('user_list', compact('users'));
}
// delete user
public function delete_user($id)
{
    $user = User::find($id);
    if ($user) {
        $user->delete();
        return redirect()->back()->with('success', 'User deleted successfully.');
    } else {
        return redirect()->back()->with('error', 'User not found.');  
     
    }
}
// -------------------------------------
public function edit_user($id)
{
    $user = User::find($id);
    if (!$user) {
        return redirect()->route('UserList')->with('error', 'User not found.');
    }
    return view('edit_employee', compact('user'));
}

public function update_user(Request $request, $id)
{
    $user = User::find($id);
    if (!$user) {
        return redirect()->route('UserList')->with('error', 'User not found.');
    }

    $validatedData = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users,email,'.$id,
        'role' => 'required|in:admin,employee',
        'password' => 'nullable|string|min:2',
    ]);

    $data = [
        'name' => $validatedData['name'],
        'email' => $validatedData['email'],
        'role' => $validatedData['role'],
    ];

    if (!empty($validatedData['password'])) {
        $data['password'] = Hash::make($validatedData['password']);
    }

    $user->update($data);

    return redirect()->route('UserList')->with('success', 'User updated successfully!');
}
}