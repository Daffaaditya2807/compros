<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Banner;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    function index()
    {
        $banners = Banner::all();
        return view(
            'admin.banner'
            ,
            [
                'banners' => $banners,
            ]
        );
    }

    function store(Request $request)
    {
        try {
            $exists = Banner::where('page', $request->page)->exists();
            if ($exists) {
                return response()->json([
                    'success' => false,
                    'message' => "Halaman {$request->page} sudah memiliki banner."
                ]);
            }
            if ($request->hasFile('banner')) {
                // $pathLogo = $request->file('logo')->store('logos');
                $file = $request->file('banner');
                $filename = 'banner_' . $request->page . '_' . time() . '.' . $file->getClientOriginalExtension();
                $pathBanner = $file->storeAs('banners', $filename);
            }
            Banner::create([
                'title' => $request->title,
                'image_url' => $pathBanner,
                'page' => $request->page,

            ]);
            return response()->json([
                'success' => true,
                'message' => 'Data berhasil disimpan',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui data. Silakan hubungi tim IT.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    function update(Request $request, $id)
    {
        try {
            $exists = Banner::where('page', $request->page)
                ->where('id', '!=', $id) // jangan cek dirinya sendiri
                ->exists();

            if ($exists) {
                return response()->json([
                    'success' => false,
                    'message' => "Halaman {$request->page} sudah memiliki banner."
                ]);
            }
            $banner = Banner::findOrFail($id);
            if ($request->hasFile('banner')) {
                // $pathLogo = $request->file('logo')->store('logos');
                $file = $request->file('banner');
                $filename = 'banner_' . $request->page . '_' . time() . '.' . $file->getClientOriginalExtension();
                $pathBanner = $file->storeAs('banners', $filename);
                // Hapus banner lama jika ada
                if ($banner->image_url) {
                    Storage::delete($banner->image_url);
                }
                $banner->image_url = $pathBanner;
            }
            $banner->title = $request->title;
            $banner->page = $request->page;
            $banner->save();

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil diperbarui',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui data. Silakan hubungi tim IT.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
