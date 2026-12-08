<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless(Auth::user()?->isAdmin(), 403);

        $query = User::query();
        if ($role = $request->string('role')->value()) {
            $query->where('role', $role);
        }
        if ($q = $request->string('q')->trim()->value()) {
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('company_name', 'like', "%{$q}%");
            });
        }

        $users = $query->orderBy('role')->orderBy('name')->paginate(20)->withQueryString();

        $summary = [
            'total_users' => User::count(),
            'admins' => User::where('role', 'admin')->count(),
            'operators' => User::where('role', 'operator')->count(),
            'customers' => User::where('role', 'customer')->count(),
            'total_orders' => Order::count(),
            'total_shipments' => Shipment::count(),
        ];

        return view('admin.users.index', compact('users', 'summary'));
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless(Auth::user()?->isAdmin(), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', 'in:admin,operator,customer'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'company_name' => $validated['company_name'] ?? null,
            'phone' => $validated['phone'] ?? null,
        ]);

        return back()->with('success', "Akun {$validated['name']} ({$validated['role']}) berhasil ditambahkan.");
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        abort_unless(Auth::user()?->isAdmin(), 403);

        $validated = $request->validate([
            'role' => ['required', 'in:admin,operator,customer'],
        ]);

        if ($user->id === Auth::id() && $validated['role'] !== 'admin') {
            return back()->withErrors(['role' => 'Anda tidak dapat menurunkan peran akun Admin yang sedang aktif.']);
        }

        $user->update(['role' => $validated['role']]);

        return back()->with('success', "Peran {$user->name} diperbarui menjadi {$validated['role']}.");
    }
}
