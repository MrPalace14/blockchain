<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation_invitation;
use App\Models\Faculty;
use App\Models\Department;
use App\Models\RegistrationInvitation;
use App\Mail\RegistrationInvitationEmail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Routing\Controller;


class AdminController extends Controller


{
    public function admindashboard()
    {
        $facultyCount = Faculty::count(); // get total number of faculties
           $departmentCount = Department::count();
        return view('admin.dashboard', compact('facultyCount', 'departmentCount'));
    }
        // public function viewfaculty()
        // {
        //     return view('admin.viewfaculties');
        // }
        // add faculty
  
//This function is to view the faculty page

public function faculty()
{
    $faculties = Faculty::all();   // ✅ FETCH DATA
    return view('admin.viewfaculty4', compact('faculties')); // ✅ SEND DATA
}

//testing addfaculty
public function addfaculty(Request $request)
{
    // 1️⃣ Validate the inputs
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:faculties,email',
    ]);

    // 2️⃣ Insert into the database
    Faculty::create([
        'name' => $request->name,
        'email' => $request->email,
    ]);

    // 3️⃣ Redirect back with a success message
    return redirect()->back()->with('success', 'Faculty added successfully!');
        
    
}
//to view and send invitations
//to view and send invitations
public function invitations()
{
    $invitations = RegistrationInvitation::latest()->paginate(10);
    return view('admin.invitation', compact('invitations'));
}
//to save and generate token for invitation

 public function sendInvite(Request $request)
{
    // Validate
    $request->validate([
        'matriculation_number' => 'required|unique:registration_invitations,matriculation_number',
        'email' => 'required|email|unique:registration_invitations,email',
    ]);

    // Create invitation
    $invitation = RegistrationInvitation::create([
        'matriculation_number' => $request->matriculation_number,
        'email' => $request->email,
        'registration_token' => RegistrationInvitation::generateToken(),
        'token_expires_at' => Carbon::now()->addDays(7),
        'token_used' => false,
    ]);

    // Send email
    try {
        $registrationLink = $invitation->getRegistrationUrl();
        Mail::to($invitation->email)->send(new RegistrationInvitationEmail($invitation, $registrationLink));
        
        return redirect()->back()->with('success', 'Invitation sent successfully to ' . $invitation->email);
    } catch (\Exception $e) {
        Log::error('Failed to send invitation: ' . $e->getMessage());
        
        return redirect()->back()->with('error', 'Failed to send invitation email: ' . $e->getMessage());
    }
}

//view all faculties

//departments start here
//view department function

//ffunction to see departments table
public function viewfaculties()
{
    //get all faculties
    $faculties = Faculty::all();//view all faculties
    $deps = Department::all();//to view the table down
    return view('admin.department', compact('faculties', 'deps'));
}
// public function adddepartment(Request $request)
// {
//      $faculties = Faculty::all();
//      if ($request->isMethod('post')){
//           // 2️⃣ Insert into the database
//     Department::create([
//         'name' => $request->name,
//         'email' => $request->email,
//         'faculty_id' => $request->faculty_id,
//     ]);
 

//      }
//     // 1️⃣ Validate the inputs
//     $request->validate([
//         'name' => 'required|string|max:255',
//         'email' => 'required|email|unique:departments,email',
//          'faculty_id' => 'required|'
//     ]);

  
//     return redirect()->back()->with('success', 'Department added successfully!');

        
    
// }
public function adddepartment(Request $request)
{
    // 1️⃣ Validate FIRST
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:departments,email',
        'faculty_id' => 'required'
    ]);

    // 2️⃣ Save to database
    Department::create([
        'name' => $request->name,
        'email' => $request->email,
        'faculty_id' => $request->faculty_id,
    ]);

    // 3️⃣ Redirect with success message
    return redirect()->back()->with('success', 'Department added successfully!');
}
//search department
public function viewDepartmentsByFaculty($faculty_id)
{
    $faculty = Faculty::findOrFail($faculty_id);
    $deps = Department::where('faculty_id', $faculty_id)->get();
    return view('admin.department-by-faculty', compact('faculty', 'deps'));
}


//options controllers starts here
public function options(Department $department)
{
    return view('admin.options', compact('department'));

}
public function storeOption(Request $request, Department $department)
{
    // 1️⃣ Validate the input
    $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string|max:50', // optional
    ]);

    // 2️⃣ Save to database
    $department->options()->create([
        'name' => $request->name,
        'description' => $request->description,
    ]);

    // 3️⃣ Redirect back with a success message
    return redirect()->back()->with('success', 'Option added successfully!');
}

//for metrices


}