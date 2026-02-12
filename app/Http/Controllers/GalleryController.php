<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    function index(Request $request)
    {
        // $galeries = Gallery::paginate(10);
        $query = Gallery::query();

        if ($request->has('q') && $request->q != '') {
            $query->where('title', 'like', '%' . $request->q . '%');
        }

        $galeries = $query->latest()->paginate(10)->withQueryString();
        return view(
            'admin.gallery',
            [
                'galeries' => $galeries,
            ]
        );
    }

    function storePhoto(Request $request)
    {
        try {
            $path = null;
            if ($request->hasFile('foto')) {
                $file = $request->file('foto');
                $filename = 'foto_galeri_' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('galeri', $filename);
            }
            Gallery::create([
                'title' => $request->title,
                'image_url' => $path,
            ]);
            return response()->json([
                'success' => true,
                'message' => 'Foto berhasil disimpan',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambah foto. Silakan hubungi tim IT.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    function deletePhoto($id)
    {
        try {
            $photo = Gallery::find($id);
            $pathImage = $photo->image_url;
            $photo->delete();
            Storage::delete($pathImage);

            return redirect()->back()->with('success', 'Foto Berhasil Dihapus');
        } catch (\Exception $e) {
            return redirect()->back()->with('errorServer', 'Gagal Hapus Foto, Hubungi TIm IT. ' . $e->getMessage());
        }
    }
}
