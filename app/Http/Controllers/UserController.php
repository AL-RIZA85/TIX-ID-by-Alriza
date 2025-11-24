<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UserExport;
use Yajra\DataTables\Facades\DataTables;


class UserController extends Controller
{

    public function register(Request $request)
    {
        $request->validate([
            'first_name' => 'required|min:3',
            'last_name' => 'required|min:3',
            'email' => 'required|email:dns|unique:users,email',
            'password' => 'required|min:8'
        ]);

        $createData = User::create([
            'name' => $request->first_name . ' ' . $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user'
        ]);

        if ($createData) {
            return redirect()->route('login')->with('success', 'Berhasil membuat akun, silahkan login');
        } else {
            return redirect()->route('signup')->with('failed', 'Gagal memproses data!, silahkan coba lagi');
        }
    }

public function datatables()
{

    $users = User::whereIn('role', ['staff', 'admin']);

    return DataTables::of($users)
        ->addIndexColumn()
        ->addColumn('role_badge', function ($user) {
            if ($user->role == 'admin') {
                return '<span class="badge bg-primary">Admin</span>';
            } else {
                return '<span class="badge bg-success">Staff</span>';
            }
        })
        ->addColumn('action', function ($user) {
            $btnEdit = '<a href="' . route('admin.staff.edit', $user->id) . '" class="btn btn-primary me-2">Edit</a>';

            $btnDelete = '<form action="' . route('admin.staff.delete', $user->id) . '" method="POST" style="display:inline">
                ' . csrf_field() . method_field('DELETE') . '
                <button type="submit" class="btn btn-danger" onclick="return confirm(\'Yakin hapus user ini?\')">Hapus</button>
            </form>';

            return $btnEdit . $btnDelete;
        })
        ->rawColumns(['role_badge', 'action'])
        ->make(true);
}
    public function authentication(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);

        $data = $request->only(['email', 'password']);

        if (Auth::attempt($data)) {
            if (Auth::user()->role == 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'Berhasil login');
            } elseif (Auth::user()->role == 'staff') {
                return redirect()->route('staff.dashboard')->with('success', 'Berhasil login');

            } else {
                return redirect()->route('home')->with('success', 'Berhasil login');
            }
        } else {

            return redirect()->back()->with('error', 'Gagal, pastikan email dan password benar');
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('home')->with('logout', 'Anda telah logout, silahkan login kembali untuk akses lengkap');
    }

 

    // Index
    public function index()
    {
        $staffs = User::whereIn('role', ['staff', 'admin'])->get();
        return view('admin.staff.index', compact('staffs'));
    }

    // Create
    public function create()
    {
        return view('admin.staff.create');
    }

    // Store
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'role' => 'required|in:staff,admin',
        ]);

        $createData = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role
        ]);

        if ($createData) {
            return redirect()->route('admin.staff.index')->with('success', 'Staff berhasil ditambahkan');
        } else {
            return redirect()->back()->with('error', 'Gagal menambah staff');
        }
    }

    // Edit
    public function edit(string $id)
    {
        $staff = User::findOrFail($id);
        return view('admin.staff.edit', compact('staff'));
    }

    // Update
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|in:staff,admin',
        ]);

        $staff = User::findOrFail($id);

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ];

        if ($request->filled('password')) {
            $request->validate(['password' => 'min:8']);
            $updateData['password'] = Hash::make($request->password);
        }

        $staff->update($updateData);

        return redirect()->route('admin.staff.index')->with('success', 'Staff berhasil diupdate');
    }

    // Delete
    public function destroy($id)
    {
        $staff = User::findOrFail($id);
        $staff->delete();

        return redirect()->route('admin.staff.index')->with('success', 'Staff berhasil dihapus');
    }



    public function trash()
    {
        $userTrash = User::onlyTrashed()->get();
        return view('admin.staff.trash', compact('userTrash'));
    }

    public function restore($id)
    {
        User::onlyTrashed()->where('id', $id)->restore();
        return redirect()->route('admin.staff.trash')->with('success', 'Data staff berhasil dikembalikan');
    }

    public function deletePermanent($id)
    {
        $user = User::onlyTrashed()->find($id);

        if (!$user) {
            return redirect()->route('admin.staff.trash')
                ->with('error', 'Data tidak ditemukan.');
        }

        $user->forceDelete();
        return redirect()->route('admin.staff.trash')
            ->with('success', 'Data staff berhasil dihapus permanen');
    }

    public function export()
    {
        $filename = "data-user.xlsx";
        return Excel::download(new UserExport, $filename);
    }
}
