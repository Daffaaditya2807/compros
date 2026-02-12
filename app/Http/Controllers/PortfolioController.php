<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\PivotClient;
use App\Models\Portfolio;
use App\Models\PortfolioStrenght;
use App\Models\ProductCategory;
use App\Models\PortfolioGallery;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class PortfolioController extends Controller
{
    function index(Request $request)
    {
        // $portfolios = Portfolio::paginate(10);
        $query = Portfolio::query();

        if ($request->has('q') && $request->q != '') {
            $query->where('name', 'like', '%' . $request->q . '%');
        }

        $portfolios = $query->latest()->paginate(10)->withQueryString();
        return view(
            'admin.portfolio',
            [
                'portfolios' => $portfolios,
            ]
        );
    }

    function addPortfolio($id = null)
    {
        $productCategories = ProductCategory::all();
        $clients = Client::all();
        $detailPortfolio = null;

        if ($id) {
            $detailPortfolio = Portfolio::findOrFail($id);
        }
        return view(
            'admin.tambah_portofolio',
            [
                'productCategories' => $productCategories,
                'clients' => $clients,
                'detailPortfolio' => $detailPortfolio,
            ]
        );
    }

    function storePortfolio(Request $request)
    {
        try {
            if ($request->hasFile('foto')) {
                $file = $request->file('foto');
                $filename = 'portofolio_' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('portofolio', $filename);
            }
            Portfolio::create([
                'name' => $request->name,
                'image_url' => $path,
                'description' => $request->description,
                'keywords' => $request->keywords,
                'slug' => Str::slug($request->name),
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'category_id' => $request->categoryId,
                'sub_category_id' => $request->subCategoryId,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil disimpan',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambah data. Silakan hubungi tim IT.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    function updatePortfolio(Request $request, $id)
    {
        try {
            $portfolio = Portfolio::findOrFail($id);
            $path = $portfolio->image_url;
            $oldImageUrl = $request->oldFoto;
            $slug = $portfolio->slug;
            if ($portfolio->name != $request->name) {
                $slug = Str::slug($request->name);
            }
            if ($request->hasFile('foto')) {
                $file = $request->file('foto');
                $filename = 'portofolio_' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('portofolio', $filename);
                if ($oldImageUrl !== null) {
                    Storage::delete($oldImageUrl);
                }
            }

            $portfolio->name = $request->name;
            $portfolio->category_id = $request->categoryId;
            $portfolio->sub_category_id = $request->subCategoryId;
            $portfolio->slug = $slug;
            $portfolio->image_url = $path;
            $portfolio->description = $request->description;
            $portfolio->keywords = $request->keywords;
            $portfolio->start_date = $request->start_date;
            $portfolio->end_date = $request->end_date;
            $portfolio->save();
            return response()->json([
                'success' => true,
                'message' => 'Data berhasil diupdate',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal update data. Silakan hubungi tim IT.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    function deletePortfolio($id)
    {
        try {
            $portofolio = Portfolio::find($id);
            $image_url = $portofolio->image_url;
            $galeries = PortfolioGallery::where('portfolio_id', $id)->get();
            $portofolio->delete();
            if ($image_url) {
                Storage::delete($image_url);
            }
            if ($galeries) {
                foreach ($galeries as $item) {
                    Storage::delete($item->image_url);
                }
            }

            return redirect()->back()->with('success', 'Portofolio Berhasil Dihapus');
        } catch (\Exception $e) {
            return redirect()->back()->with('errorServer', 'Gagal Hapus Portofolio, Hubungi TIm IT. ' . $e->getMessage());
        }
    }

    function clientPortfolio(Request $request, $id)
    {
        $portfolio = Portfolio::findOrFail($id);
        $clients = Client::all();

        $pivots = $portfolio->clients()
            ->join('clients', 'clients.id', '=', 'pivot_clients.client_id')
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where(function ($sub) use ($request) {
                    $sub->where('clients.pic_name', 'like', '%' . $request->q . '%')
                        ->orWhere('clients.company_name', 'like', '%' . $request->q . '%')
                        ->orWhere('pivot_clients.feedback', 'like', '%' . $request->q . '%');
                });
            })
            ->select('pivot_clients.*', 'clients.pic_name as client_name', 'clients.company_name as client_email')
            ->paginate(10)
            ->appends(['q' => $request->q]);

        return view('admin.client_portofolio', [
            'pivots' => $pivots,
            'clients' => $clients,
            'portfolio' => $portfolio,
        ]);
    }


    function storeClientPortfolio(Request $request)
    {
        try {
            PivotClient::create([
                'client_id' => $request->client_id,
                'portfolio_id' => $request->portfolio_id,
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

    function updateClientPortfolio(Request $request, $id)
    {
        try {
            $pivot = PivotClient::findOrFail($id);
            $cekClient = PivotClient::where('portfolio_id', $request->portfolio_id)
                ->where('client_id', $request->client_id)
                ->exists();
            if ($pivot->client_id != $request->client_id) {
                if ($cekClient) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Klien sudah ada di portofolio ini.',
                    ]);
                }
            }

            $pivot->client_id = $request->client_id;
            $pivot->feedback = $request->feedback;
            $pivot->save();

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

    function deleteClientPortfolio($id)
    {
        try {
            $client = PivotClient::findOrFail($id);
            $client->delete();
            return redirect()->back()->with('success', 'Data berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->back()->with('errorServer', 'Gagal menghapus data, Hubungi tim IT. ' . $e->getMessage());
        }
    }

    function strenghtPortfolio(Request $request, $id)
    {
        $portfolio = Portfolio::where('id', $id)->first();
        // $strenghts = PortfolioStrenght::paginate(10);
        $count = PortfolioStrenght::all();
        $strenghts = PortfolioStrenght::where('portfolio_id', $id)
            ->when($request->filled('q'), function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->q . '%');
            })
            ->paginate(10)
            ->withQueryString();
        return view(
            'admin.keunggulan_portofolio',
            [
                'strenghts' => $strenghts,
                'portfolio' => $portfolio,
                'count' => $count,
            ]
        );
    }

    function addStrengthPortfolio($id = null, $strength_id = null)
    {
        $portfolio = Portfolio::find($id);
        $detail = PortfolioStrenght::find($strength_id);
        return view('admin.tambah_keunggulan_portofolio', [
            'portfolio' => $portfolio,
            'detail' => $detail,
        ]);
    }

    function storeStrenghtPortfolio(Request $request)
    {
        try {
            PortfolioStrenght::create([
                'icon' => $request->icon,
                'title' => $request->title,
                'description' => $request->description,
                'portfolio_id' => $request->portfolio_id,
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

    function updateStrenghtPortfolio(Request $request, $id)
    {
        try {
            $strenght = PortfolioStrenght::findOrFail($id);
            $strenght->icon = $request->icon;
            $strenght->title = $request->title;
            $strenght->description = $request->description;
            $strenght->save();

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

    function deleteStrenghtPortfolio($id)
    {
        try {
            $strenght = PortfolioStrenght::findOrFail($id);
            $strenght->delete();
            return redirect()->back()->with('success', 'Data Keunggulan berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->back()->with('errorServer', 'Gagal menghapus data keunggulan. Hubungi tim IT. ' . $e->getMessage());
        }
    }

    function galeriPortfolio(Request $request, $portfolio_id)
    {
        $portfolio = Portfolio::where('id', $portfolio_id)->first();
        $portfolioGalleries = PortfolioGallery::where('portfolio_id', $portfolio_id)->paginate(10)->withQueryString();
        return view(
            'admin.galeri_portfolio',
            [
                'portfolio' => $portfolio,
                'portfolioGalleries' => $portfolioGalleries,
            ]
        );
    }

    function storePhotoPortfolio(Request $request)
    {
        try {
            $path = null;
            if ($request->hasFile('foto')) {
                $file = $request->file('foto');
                $filename = 'foto_portofolio_' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('portofolio', $filename);
            }
            PortfolioGallery::create([
                'title' => $request->title,
                'image_url' => $path,
                'portfolio_id' => $request->portfolio_id,
            ]);
            return response()->json([
                'success' => true,
                'message' => 'Foto berhasil disimpan',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambah foto, silakan hubungi tim IT.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    function deletePhotoPortfolio($id)
    {
        try {
            $photo = PortfolioGallery::find($id);
            $pathImage = $photo->image_url;
            $photo->delete();
            Storage::delete($pathImage);

            return redirect()->back()->with('success', 'Foto Berhasil Dihapus');
        } catch (\Exception $e) {
            return redirect()->back()->with('errorServer', 'Gagal Hapus Foto, Hubungi TIm IT. ' . $e->getMessage());
        }
    }
}
