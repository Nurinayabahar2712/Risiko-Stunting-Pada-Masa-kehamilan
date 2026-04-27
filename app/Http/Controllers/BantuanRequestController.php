<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BantuanRequest;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class BantuanRequestController extends Controller
{
    // Tampilkan daftar permintaan bantuan untuk superadmin
    public function index()
    {
        $user = Auth::user();

        if (!$user->hasRole('superadmin')) {
            abort(403);
        }

        // Ambil data bantuan dengan relasi requestedBy (user pengirim)
        $bantuanRequests = BantuanRequest::with('requestedBy')->orderBy('created_at', 'desc')->get();

        return inertia('Superadmin/BantuanRequests', [
            'bantuanRequests' => $bantuanRequests,
        ]);
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        // Izinkan user dengan role TPK atau admin
        if (!$user->hasRole('TPK') && !$user->hasRole('admin')) {
            abort(403, 'Hanya TPK dan Admin yang bisa mengirim permintaan bantuan.');
        }

        $request->validate([
            'deskripsi' => 'required|string',
        ]);

        BantuanRequest::create([
            'user_nik' => $user->NIK,
            'deskripsi' => $request->deskripsi,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Permintaan bantuan berhasil dikirim.');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,diproses,selesai',
        ]);

        $bantuan = BantuanRequest::findOrFail($id);
        $bantuan->status = $request->status;
        $bantuan->save();

        return Inertia::render('Superadmin/BantuanRequests', [
            'bantuanRequests' => BantuanRequest::with('requestedBy')->orderBy('created_at', 'desc')->get(),
            'flash' => ['success' => 'Status berhasil diperbarui'],
        ]);
    }
}
