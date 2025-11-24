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
            'first_name' => 'required|string|min:3',
            'last_name' => 'required|string|min:3',
            'email' => 'required|email',
            'password' => 'required|min:8',
        ], [
            'first_name.required' => 'First name wajib diisi',
            'first_name.min' => 'First name minimal 3 karakter',
            'last_name.required' => 'Last name wajib diisi',
            'last_name.min' => 'Last name minimal 3 karakter',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Email tidak valid',
            'password.required' => 'Password wajib diisi',
            'password.min' => 'Password minimal 8 karakter',
        ]);

        $createdUser = User::create([
            'name' => $request->first_name . ' ' . $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user'
        ]);

        if ($createdUser) {
            return redirect()->route('login')->with('success', 'Berhasil membuat akun, silahkan login');
        } else {
            return redirect()->route('signup')->with('error', 'Gagal memproses data!, silahkan coba lagi');
        }
    }

    public function authentication(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ], [
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'password.required' => 'Password harus diisi',
        ]);

        $data = $request->only(['email', 'password']);

        if (Auth::attempt($data)) {
            //Jika data email cocok
            if (Auth::user()->role == 'admin') {
                //di cek lg terkait rolenya, kalau admin ke dashboard
                return redirect()->route('admin.dashboard')->with('success', 'Berhasil login');
            } elseif (Auth::user()->role == 'staff') {
                return redirect()->route('staff.dashboard')->with('success', 'Berhasil login!');
            }else {
                //kalau bukan admin ke home
                return redirect()->route('home')->with('success', 'Berhasil login!');
            }  
            } else {
                return redirect()->back()->with('error', 'Gagal! pastikan email dan password benar');
            }
        }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('home')->with('logout', 'Anda telah logout! Silahkan login kembali untuk akses lengkap');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::whereIn('role', ['admin', 'staff'])->get();
        return view('admin.staff.istaf', compact('users'));
    }

        public function datatables()
    {
        // Ambil user dengan role admin atau staff
        $users = User::whereIn('role', ['admin', 'staff']);

        return DataTables::of($users)
            ->addIndexColumn() // kolom nomor urut

            // tambahkan kolom role dengan tampilan badge biar cakep
            ->editColumn('role', function ($user) {
                if ($user->role === 'admin') {
                    return '<span class="badge bg-primary">Admin</span>';
                } elseif ($user->role === 'staff') {
                    return '<span class="badge bg-success">Staff</span>';
                }
                return '<span class="badge bg-secondary">Unknown</span>';
            })

            // kolom aksi (edit dan hapus)
            ->addColumn('action', function ($user) {
                $edit = '<a href="' . route('admin.users.estaf', $user->id) . '" class="btn btn-warning btn-sm me-2">Edit</a>';
                $delete = '<form action="' . route('admin.users.dstaf', $user->id) . '" method="POST" style="display:inline;">'
                    . csrf_field() . method_field('DELETE') . '
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm(\'Yakin ingin menghapus data ini?\')">Hapus</button>
                </form>';
                return '<div class="d-flex justify-content-center">' . $edit . $delete . '</div>';
            })

            ->rawColumns(['action', 'role']) // biar HTML-nya (badge + tombol) kebaca
            ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.staff.cstaf');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'password' => 'required'
        ], [
            'name.required' => 'Nama lengkap anda harus diisi',
            'email.required' => 'Email harus diisi',
            'password.required' => 'Password harus diisi'
        ]);
        $createData = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => hash::make($request->password),
            'role' => 'staff'
        ]);
        if ($createData) {
            return redirect()->route('admin.users.istaf')->with('success', 'Berhasil Menambah Data');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $users = User::find($id);
        return view('admin.staff.estaf', compact('users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required'
        ], [
            'name.required' => 'Nama lengkap anda harus diisi',
            'email.required' => 'Email harus diisi'
        ]);
        $updateData = User::where('id', $id)->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);
        if ($updateData) {
            return redirect()->route('admin.users.istaf')->with('success', 'Berhasil mengubah data');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        User::where('id', $id)->delete();
        return redirect()->route('admin.users.istaf')->with('success', 'Berhasil hapus data');
    }

    public function export()
    {
        //nama file yang akna di download
        // ekstensi antara xlsx/ccv
        $fileName = "data-staff.xlsx";
        //proses download
        return Excel::download(new UserExport, $fileName);
    }

    public function trash()
    {
        $users = User::onlyTrashed()->whereIn('role', ['admin', 'staff'])->get();
        return view('admin.staff.trash', compact('users'));
    }

    public function restore($id)
    {
        $users = User::withTrashed()->find($id);
        if ($users) {
            $users->restore();
            return redirect()->route('admin.users.istaf')->with('success', 'Berhasil mengembalikan data');
        } else {
            return redirect()->route('admin.users.istaf')->with('error', 'Gagal! silahkan coba lagi.');
        }
    }

    public function deletePermanent($id)
    {
        $users = User::withTrashed()->find($id);
        if ($users) {
            $users->forceDelete();
            return redirect()->route('admin.users.istaf')->with('success', 'Berhasil menghapus data secara permanen');
        } else {
            return redirect()->route('admin.users.istaf')->with('error', 'Gagal! silahkan coba lagi.');
        }
    }
}