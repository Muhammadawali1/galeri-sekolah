<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Photo;
use App\Models\Comment;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    /**
     * Menyimpan komentar baru dari user.
     */
    public function store(Request $request, $photoId)
    {
        $request->validate([
            'content' => 'required|string|max:255',
        ]);

        $photo = Photo::findOrFail($photoId);

        Comment::create([
            'photo_id' => $photo->id,
            'user_id' => Auth::id(),
            'content' => $request->content,
        ]);

        return redirect()->back()->with('success', 'Komentar berhasil ditambahkan!');
    }

    /**
     * Menampilkan semua komentar
     */
    public function index()
    {
        if (Auth::user()->role === 'user') {
            // User biasa = lihat komentarnya sendiri
            $comments = Comment::with(['user', 'photo'])
                ->where('user_id', Auth::id())
                ->latest()
                ->get();
        } else {
            // Admin & super_admin = lihat semua
            $comments = Comment::with(['user', 'photo'])
                ->latest()
                ->get();
        }

        return view('admin.comment.index', compact('comments'));
    }

    /**
     * Detail komentar
     */
    public function show($id)
    {
        $comment = Comment::with(['user', 'photo'])->findOrFail($id);
        return view('admin.comment.show', compact($comment));
    }

    /**
     * Menghapus komentar
     * - User biasa → hanya komentarnya sendiri
     * - Admin → tidak boleh hapus komentar admin lain atau super_admin
     * - super_admin → bebas hapus semua
     */
    public function destroy($id)
    {
        $comment = Comment::findOrFail($id);
        $commentOwner = $comment->user; // user pemilik komentar
        $currentUser = Auth::user();

        // ================================
        // 🔥 1. User biasa: hanya hapus miliknya sendiri
        // ================================
        if ($currentUser->role === 'user') {
            if ($currentUser->id !== $comment->user_id) {
                return redirect()->back()->with('error', 'Kamu tidak memiliki izin menghapus komentar ini.');
            }

            $comment->delete();
            return redirect()->back()->with('success', 'Komentar berhasil dihapus.');
        }

        // ================================
        // 🔥 2. Admin biasa: tidak boleh hapus admin lain / super_admin
        // ================================
        if ($currentUser->role === 'admin') {

            // Jika komentar milik super_admin → dilarang
            if ($commentOwner && $commentOwner->role === 'super_admin') {
                return redirect()->back()->with('error', 'Admin biasa tidak dapat menghapus komentar Super Admin.');
            }

            // Jika komentar milik admin lain → dilarang
            if ($commentOwner && $commentOwner->role === 'admin' && $commentOwner->id !== $currentUser->id) {
                return redirect()->back()->with('error', 'Admin tidak dapat menghapus komentar Admin lain.');
            }

            // Jika komentar milik user biasa → boleh
            $comment->delete();
            return redirect()->back()->with('success', 'Komentar berhasil dihapus.');
        }

        // ================================
        // 🔥 3. Super Admin → bebas hapus apapun
        // ================================
        if ($currentUser->role === 'super_admin') {
            $comment->delete();
            return redirect()->back()->with('success', 'Komentar berhasil dihapus oleh Super Admin.');
        }

        return redirect()->back()->with('error', 'Akses tidak valid.');
    }
}
