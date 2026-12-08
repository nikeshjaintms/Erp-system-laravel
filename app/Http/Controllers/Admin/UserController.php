<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Symfony\Component\HttpFoundation\StreamedResponse;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = User::with('roles')->latest();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $users = $query->paginate(10)->withQueryString();
        $roles = Role::all();
        $statuses = UserStatus::cases();

        return view('admin.users.index', compact('users', 'roles', 'statuses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return redirect()->route('admin.users');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        $user = User::create([
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'phone' => $request->validated('phone'),
            'status' => $request->validated('status'),
            'password' => Hash::make($request->validated('password')),
        ]);

        if ($role = $request->validated('role')) {
            $user->assignRole($role);
        }

        return redirect()->route('admin.users')
            ->with('success', "User '{$user->name}' created successfully!");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return redirect()->route('admin.users');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return redirect()->route('admin.users');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        $data = [
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'phone' => $request->validated('phone'),
            'status' => $request->validated('status'),
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->validated('password'));
        }

        $user->update($data);

        if ($request->has('role')) {
            $role = $request->validated('role');
            if ($role) {
                $user->syncRoles([$role]);
            } else {
                $user->syncRoles([]);
            }
        }

        return redirect()->route('admin.users')
            ->with('success', "User '{$user->name}' updated successfully.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        if (auth()->id() === $user->id) {
            if (request()->wantsJson()) {
                return response()->json(['error' => 'You cannot delete your own active administrator account.'], 403);
            }

            return redirect()->route('admin.users')->with('error', 'You cannot delete your own active administrator account.');
        }

        $userName = $user->name;
        $user->delete();

        if (request()->wantsJson()) {
            return response()->json(['message' => "User '{$userName}' deleted successfully."]);
        }

        return redirect()->route('admin.users')
            ->with('success', "User '{$userName}' deleted successfully.");
    }

    /**
     * Export all users to CSV.
     */
    public function export(Request $request): StreamedResponse
    {
        $users = User::with('roles')->latest()->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="users-directory-'.now()->format('Y-m-d').'.csv"',
        ];

        return response()->stream(function () use ($users) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Sr No.', 'Name', 'Email', 'Phone', 'Role', 'Status', 'Joined Date']);

            foreach ($users as $index => $u) {
                fputcsv($handle, [
                    $index + 1,
                    $u->name,
                    $u->email,
                    $u->phone ?? '—',
                    $u->roles->pluck('name')->implode(', ') ?: 'User',
                    ucfirst($u->status?->value ?? 'active'),
                    $u->created_at ? $u->created_at->format('Y-m-d H:i') : '',
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }
}
