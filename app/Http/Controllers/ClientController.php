<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    function index(Request $request)
    {
        // $clients = Client::paginate(10);
        $query = Client::query();

        if ($request->has('q') && $request->q != '') {
            $query->where('company_name', 'like', '%' . $request->q . '%');
        }

        $clients = $query->latest()->paginate(10)->withQueryString();
        return view(
            'admin.client',
            [
                'clients' => $clients,
            ]
        );
    }

    function store(Request $request)
    {
        try {
            $pathLogo = null;
            $pathPic = null;
            if ($request->hasFile('foto_company')) {
                $file = $request->file('foto_company');
                $filename = 'foto_klien_' . time() . '.' . $file->getClientOriginalExtension();
                $pathLogo = $file->storeAs('sub_kategori_produk', $filename);
            }
            if ($request->hasFile('foto_pic')) {
                $file = $request->file('foto_pic');
                $filename = 'foto_pic_' . time() . '.' . $file->getClientOriginalExtension();
                $pathPic = $file->storeAs('klien', $filename);
            }
            Client::create([
                'company_name' => $request->company_name,
                'image_client' => $pathLogo,
                'pic_name' => $request->pic_name,
                'image_pic' => $pathPic,
                'feedback' => $request->feedback,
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
            $client = Client::findOrFail($id);
            $imageClient = $client->image_client;
            $imagePic = $client->image_pic;
            $pathLogo = $client->image_client;
            $pathPic = $client->image_pic;

            if ($request->hasFile('foto_company')) {
                $file = $request->file('foto_company');
                $filename = 'foto_klien_' . time() . '.' . $file->getClientOriginalExtension();
                $pathLogo = $file->storeAs('sub_kategori_produk', $filename);
                if ($imageClient !== null) {
                    \Storage::delete($imageClient);
                }
            }
            if ($request->hasFile('foto_pic')) {
                $file = $request->file('foto_pic');
                $filename = 'foto_pic_' . time() . '.' . $file->getClientOriginalExtension();
                $pathPic = $file->storeAs('klien', $filename);
                if ($imagePic !== null) {
                    \Storage::delete($imagePic);
                }
            }

            $client->update([
                'company_name' => $request->company_name,
                'image_client' => $pathLogo,
                'pic_name' => $request->pic_name,
                'image_pic' => $pathPic,
                'feedback' => $request->feedback,
            ]);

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

    function delete($id)
    {
        try {
            $client = Client::find($id);
            $pathImageClient = $client->image_client;
            $pathImagePic = $client->image_pic;
            $client->delete();
            \Storage::delete($pathImageClient);
            \Storage::delete($pathImagePic);

            return redirect()->back()->with('success', 'Data Berhasil Dihapus');
        } catch (\Exception $e) {
            return redirect()->back()->with('errorServer', 'Gagal Hapus data, Hubungi TIm IT. ' . $e->getMessage());
        }
    }
}
