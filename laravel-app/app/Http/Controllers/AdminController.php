<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function index()
    {
        $users  = DB::select('CALL GetUsersByRole(?)', ['user']);
        $admins = DB::select('CALL GetUsersByRole(?)', ['admin']);
        $photos = \App\Models\Photo::all();

        return view('admin.index', compact('users', 'admins','photos'));
    }

    public function deleteUser($id)
    {
        DB::statement('CALL DeleteUser(?)', [$id]);

        return redirect()->route('admin')->with('success', 'Utilizatorul a fost sters!');
    }

    public function changeRole(Request $request, $id)
    {
        $request->validate([
            'rol' => 'required|in:user,admin',
        ]);

        DB::statement('CALL ChangeUserRole(?, ?)', [$id, $request->rol]);

        return redirect()->route('admin')->with('success', 'Rolul a fost schimbat!');
    }

    public function logs()
    {
        $logs = DB::select('SELECT * FROM update_users ORDER BY logged_at DESC');
        return view('admin.logs', compact('logs'));
    }
}