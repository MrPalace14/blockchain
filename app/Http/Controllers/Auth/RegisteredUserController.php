<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use App\Models\RegistrationInvitation;
use App\Models\Faculty;
use App\Models\Department;
use App\Models\Option;
use Illuminate\Support\Facades\Log;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }

    /**
 * Show registration form with token validation
 */
public function createWithToken(string $token): View
{
    // Find invitation by token
    $invitation = RegistrationInvitation::where('registration_token', $token)->first();

    // Check if invitation exists
    if (!$invitation) {
        abort(404, 'Invalid registration link');
    }

    // Check if already used
    if ($invitation->token_used) {
        return view('auth.register-error', [
            'message' => 'This registration link has already been used. Please login instead.',
            'showLoginButton' => true
        ]);
    }

    // Check if expired
    if ($invitation->isExpired()) {
        return view('auth.register-error', [
            'message' => 'This registration link has expired. Please contact the university registry.',
            'showLoginButton' => false
        ]);
    }

    // Get faculties for dropdown
    $faculties = Faculty::all();

    // Show registration form with pre-filled data
    return view('auth.register-with-token', [
        'invitation' => $invitation,
        'faculties' => $faculties,
    ]);
}

/**
 * Handle registration with token
 */
public function storeWithToken(Request $request, string $token): RedirectResponse
{
    // Find invitation
    $invitation = RegistrationInvitation::where('registration_token', $token)->firstOrFail();

    // Validate invitation is still valid
    if (!$invitation->isValid()) {
        return redirect()->route('login')->with('error', 'Invalid or expired registration link');
    }

    // Validate form
    $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'phone' => ['required', 'string', 'max:20'],
        'faculty_id' => ['required', 'exists:faculties,id'],
        'department_id' => ['required', 'exists:departments,id'],
        'option_id' => ['required', 'exists:options,id'],
        'password' => ['required', 'confirmed', Rules\Password::defaults()],
    ]);

    // Create user account
    $user = User::create([
        'matriculation_number' => $invitation->matriculation_number,
        'name' => $request->name,
        'email' => $invitation->email,
        'phone' => $request->phone,
        'faculty_id' => $request->faculty_id,
        'department_id' => $request->department_id,
        'option_id' => $request->option_id,
        'password' => Hash::make($request->password),
        'usertype' => 'student',
        'status' => 'pending_approval',
    ]);

    // Mark invitation as used
    $invitation->update(['token_used' => true]);

    // Fire registered event
    event(new Registered($user));

    // Log the user in
    Auth::login($user);

    return redirect()->route('dashboard')->with('info', 'Your account is pending approval by the university.');
}
}
