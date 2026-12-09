<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class StaffAccountController extends Controller
{
    private function authorizeExecutive(): void
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'staff_executive',
            403,
            'Hanya Staff Executive yang dapat mengelola akun Staff.'
        );
    }

    public function index()
    {
        $this->authorizeExecutive();

        $staffAccounts = User::query()
            ->where('role', 'staff')
            ->orderBy('name')
            ->paginate(10);

        return view('accounts.index', compact('staffAccounts'));
    }

    public function create()
    {
        $this->authorizeExecutive();

        return view('accounts.form', [
            'staff' => new User(),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request)
    {
        $this->authorizeExecutive();

        $validated = $request->validate([
            'nip' => ['required', 'string', 'max:30', 'unique:users,nip'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'nip.unique' => 'NIP tersebut sudah digunakan oleh akun lain.',
            'password.min' => 'Password minimal terdiri dari 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        User::create([
            'nip' => $validated['nip'],
            'name' => $validated['name'],
            'email' => $validated['email'] ?? null,
            'password' => $validated['password'],
            'role' => 'staff',
        ]);

        return redirect()->route('staff-accounts.index')
            ->with('success', 'Akun Staff berhasil ditambahkan.');
    }

    public function edit(User $staff)
    {
        $this->authorizeExecutive();
        abort_unless($staff->role === 'staff', 404);

        return view('accounts.form', [
            'staff' => $staff,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, User $staff)
    {
        $this->authorizeExecutive();
        abort_unless($staff->role === 'staff', 404);

        $validated = $request->validate([
            'nip' => [
                'required',
                'string',
                'max:30',
                Rule::unique('users', 'nip')->ignore($staff->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [
            'nip.unique' => 'NIP tersebut sudah digunakan oleh akun lain.',
            'password.min' => 'Password minimal terdiri dari 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $staff->nip = $validated['nip'];
        $staff->name = $validated['name'];
        $staff->email = $validated['email'] ?? null;

        // Password hanya diperbarui jika kolom diisi.
        if (!empty($validated['password'])) {
            $staff->password = $validated['password'];
        }

        // Role tidak pernah diambil dari input form.
        $staff->save();

        return redirect()->route('staff-accounts.index')
            ->with('success', 'Data akun Staff berhasil diperbarui.');
    }

    public function destroy(User $staff)
    {
        $this->authorizeExecutive();
        abort_unless($staff->role === 'staff', 404);

        // Hapus akun Staff saja; akun Staff Executive tidak dapat dihapus dari sini.
        $staff->delete();

        return redirect()->route('staff-accounts.index')
            ->with('success', 'Akun Staff berhasil dihapus.');
    }
}
