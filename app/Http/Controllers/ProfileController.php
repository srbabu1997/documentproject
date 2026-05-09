<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Document;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
         return view('admin.profile');
    }
   

    public function dashboard()
{
    $totalDocuments = Document::count();
    $paidDocuments = Document::where('is_paid', 1)->count();
    $freeDocuments = Document::where('is_paid', 0)->count();

    $totalRevenue = Order::where('status', 'paid')->sum('amount');

    $recentOrders = Order::with('document')
                        ->latest()
                        ->take(5)
                        ->get();

    return view('admin.dashboard', compact(
        'totalDocuments',
        'paidDocuments',
        'freeDocuments',
        'totalRevenue',
        'recentOrders'
    ));
}


public function index()
{
    $orders = Order::with('document')
                ->latest()
                ->paginate(10);

    return view('admin.orders.index', compact('orders'));
}
    /**
     * Update the user's profile information.
     */


     public function passwordupdate(Request $request)
    {
        // Validate inputs
        $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'string', 'min:8', 'confirmed'], 
        ]);

        $user = $request->user();

     
        if (!Hash::check($request->current_password, $user->password)) {
        
            throw ValidationException::withMessages([
                'current_password' => ['The current password is incorrect.'],
            ]);
        }

        // Update password
        $user->password = Hash::make($request->password);
        $user->save();

        // Redirect back with success message
        return redirect()->back()->with('status', 'Password updated successfully!');
    }
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
