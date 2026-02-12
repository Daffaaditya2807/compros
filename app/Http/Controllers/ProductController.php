<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductFeature;
use App\Models\ProductFeatureSpecification;
use App\Models\ProductGallery;
use App\Models\ProductStrenght;
use App\Models\ProductSubCategory;
use App\Models\Strenght;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    function index(Request $request)
    {
        // $products = Product::paginate(10);
        $query = Product::query();

        if ($request->has('q') && $request->q != '') {
            $query->where('name', 'like', '%' . $request->q . '%');
        }

        $products = $query->latest()->paginate(10)->withQueryString();
        return view(
            'admin.produk',
            [
                'products' => $products,
            ]
        );
    }

    function addProduct($id = null)
    {
        $productCategories = ProductCategory::all();
        $detailProduct = null;

        if ($id) {
            $detailProduct = Product::findOrFail($id);
        }
        return view(
            'admin.tambah_produk',
            [
                'productCategories' => $productCategories,
                'detailProduct' => $detailProduct,
            ]
        );
    }

    function getSubCategory($id)
    {
        $productSubCategories = ProductSubCategory::where('category_id', $id)->get();
        return response()->json($productSubCategories);
    }

    function storeProduct(Request $request)
    {

        try {
            if ($request->hasFile('foto')) {
                $file = $request->file('foto');
                $filename = 'produk_' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('produk', $filename);
            }
            Product::create([
                'name' => $request->name,
                'image_url' => $path,
                'description' => $request->description,
                'keywords' => $request->keywords,
                'slug' => Str::slug($request->name),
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

    function updateProduct(Request $request, $id)
    {
        try {
            $product = Product::findOrFail($id);
            $path = $product->image_url;
            $oldImageUrl = $request->oldFoto;
            $slug = $product->slug;
            if ($product->name != $request->name) {
                $slug = Str::slug($request->name);
            }
            if ($request->hasFile('foto')) {
                $file = $request->file('foto');
                $filename = 'produk_' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('produk', $filename);
                if ($oldImageUrl !== null) {
                    Storage::delete($oldImageUrl);
                }
            }

            $product->name = $request->name;
            $product->category_id = $request->categoryId;
            $product->sub_category_id = $request->subCategoryId;
            $product->slug = $slug;
            $product->image_url = $path;
            $product->description = $request->description;
            $product->keywords = $request->keywords;
            $product->save();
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

    function deleteProduct($id)
    {
        try {
            $product = Product::find($id);
            $image_url = $product->image_url;
            $galeries = ProductGallery::where('product_id', $id)->get();
            $product->delete();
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

    function productCategory(Request $request)
    {
        $count = ProductCategory::all();
        $query = ProductCategory::query();

        if ($request->has('q') && $request->q != '') {
            $query->where('name', 'like', '%' . $request->q . '%');
        }

        $productCategories = $query->latest()->paginate(10)->withQueryString();
        return view(
            'admin.product_category',
            [
                'productCategories' => $productCategories,
                'count' => $count->count(),
            ]
        );
    }

    function storeProductCategory(Request $request)
    {
        try {
            $path = null;
            if ($request->hasFile('foto')) {
                $file = $request->file('foto');
                $filename = 'kategori_produk_' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('kategori_produk', $filename);
            }
            ProductCategory::create([
                'name' => $request->name,
                'image_url' => $path,
                'slug' => Str::slug($request->name),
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

    function updateProductCategory(Request $request, $id)
    {
        try {
            $productCategory = ProductCategory::findOrFail($id);
            $path = $productCategory->image_url;
            $oldImageUrl = $productCategory->image;
            $slug = $productCategory->slug;
            if ($productCategory->name != $request->name) {
                $slug = Str::slug($request->name);
            }
            if ($request->hasFile('foto')) {
                $file = $request->file('foto');
                $filename = 'kategori_produk_' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('kategori_produk', $filename);
                if ($oldImageUrl !== null) {
                    Storage::delete($oldImageUrl);
                }
            }

            $productCategory->name = $request->name;
            $productCategory->slug = $slug;
            $productCategory->image_url = $path;
            $productCategory->save();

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

    function deleteProductCategory($id)
    {
        try {
            $category = ProductCategory::find($id);
            $category->delete();

            return redirect()->back()->with('success', 'Data Berhasil Dihapus');
        } catch (\Exception $e) {
            return redirect()->back()->with('errorServer', 'Gagal Hapus data, Hubungi TIm IT. ' . $e->getMessage());
        }
    }

    function productSubCategory(Request $request)
    {
        $productCategories = ProductCategory::all();
        // $productSubCategories = ProductSubCategory::paginate(10);
        $query = ProductSubCategory::query();

        if ($request->has('q') && $request->q != '') {
            $query->where('name', 'like', '%' . $request->q . '%');
        }

        $productSubCategories = $query->latest()->paginate(10)->withQueryString();
        return view(
            'admin.sub_kategori_produk',
            [
                'productCategories' => $productCategories,
                'productSubCategories' => $productSubCategories,
            ]
        );
    }

    function storeProductSubCategory(Request $request)
    {
        try {
            $path = null;
            if ($request->hasFile('foto')) {
                $file = $request->file('foto');
                $filename = 'sub_kategori_produk_' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('sub_kategori_produk', $filename);
            }
            ProductSubCategory::create([
                'name' => $request->name,
                'image_url' => $path,
                'slug' => Str::slug($request->name),
                'category_id' => $request->categoryId,
            ]);
            return response()->json([
                'success' => true,
                'message' => 'Sub-kategori produk berhasil disimpan',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan sub-kategori produk. Silakan hubungi tim IT.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    function updateProductSubCategory(Request $request, $id)
    {
        try {
            $productSubCategory = ProductSubCategory::findOrFail($id);
            $path = $productSubCategory->image_url;
            $oldImageUrl = $productSubCategory->image;
            $slug = $productSubCategory->slug;
            if ($productSubCategory->name != $request->name) {
                $slug = Str::slug($request->name);
            }
            if ($request->hasFile('foto')) {
                $file = $request->file('foto');
                $filename = 'sub_kategori_produk_' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('sub_kategori_produk_', $filename);
                if ($oldImageUrl !== null) {
                    Storage::delete($oldImageUrl);
                }
            }

            $productSubCategory->name = $request->name;
            $productSubCategory->slug = $slug;
            $productSubCategory->image_url = $path;
            $productSubCategory->category_id = $request->categoryId;
            $productSubCategory->save();
            return response()->json([
                'success' => true,
                'message' => 'Sub-kategori produk berhasil diperbarui',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui sub-kategori produk. Silakan hubungi tim IT.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    function deleteProductSubCategory($id)
    {
        try {
            $subCategory = ProductSubCategory::find($id);
            $subCategory->delete();

            return redirect()->back()->with('success', 'Data Berhasil Dihapus');
        } catch (\Exception $e) {
            return redirect()->back()->with('errorServer', 'Gagal Hapus data, Hubungi TIm IT. ' . $e->getMessage());
        }
    }

    function featureProduct(Request $request, $product_id)
    {
        $product = Product::where('id', $product_id)->first();
        // $features = ProductFeature::where('product_id', $product_id)->paginate(10);
        $features = ProductFeature::where('product_id', $product_id)
            ->when($request->filled('q'), function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->q . '%');
            })
            ->paginate(10)
            ->withQueryString();
        return view(
            'admin.feature_produk',
            [
                'product' => $product,
                'features' => $features,
            ]
        );
    }

    function storeFeatureProduct(Request $request)
    {
        try {
            ProductFeature::create([
                'name' => $request->name,
                'product_id' => $request->product_id,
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

    function updateFeatureProduct(Request $request, $id)
    {
        try {
            $feature = ProductFeature::where('id', $id)->first();
            $feature->name = $request->name;
            $feature->product_id = $request->product_id;
            $feature->save();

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

    function deleteFeatureProduct($id)
    {
        try {
            $feature = ProductFeature::find($id);
            $feature->delete();

            return redirect()->back()->with('success', 'Data Berhasil Dihapus');
        } catch (\Exception $e) {
            return redirect()->back()->with('errorServer', 'Gagal Hapus Data, Hubungi TIm IT. ' . $e->getMessage());
        }
    }

    function spesificationProduct(Request $request, $feature_id)
    {
        $feature = ProductFeature::where('id', $feature_id)->first();
        // $featureSpecifications = ProductFeatureSpecification::where('product_feature_id', $feature_id)->paginate(10);
        $featureSpecifications = ProductFeatureSpecification::where('product_feature_id', $feature_id)->when($request->filled('q'), function ($q) use ($request) {
            $q->where('name', 'like', '%' . $request->q . '%');
        })
            ->paginate(10)
            ->withQueryString();
        return view(
            'admin.spesifikasi_produk',
            [
                'featureSpecifications' => $featureSpecifications,
                'feature' => $feature,
            ]
        );
    }

    function storeSpecificationProduct(Request $request)
    {
        try {
            ProductFeatureSpecification::create([
                'name' => $request->name,
                'description' => $request->description,
                'product_feature_id' => $request->product_feature_id,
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

    function updateSpecificationProduct(Request $request, $id)
    {
        try {
            $feature = ProductFeatureSpecification::where('id', $id)->first();
            $feature->name = $request->name;
            $feature->description = $request->description;
            $feature->product_feature_id = $request->product_feature_id;
            $feature->save();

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

    function deleteSpecificationProduct($id)
    {
        try {
            $specification = ProductFeatureSpecification::find($id);
            $specification->delete();

            return redirect()->back()->with('success', 'Data Berhasil Dihapus');
        } catch (\Exception $e) {
            return redirect()->back()->with('errorServer', 'Gagal Hapus Data, Hubungi TIm IT. ' . $e->getMessage());
        }
    }

    function strenghtProduct(Request $request, $id)
    {
        $product = Product::where('id', $id)->first();
        // $strenghts = ProductStrenght::where('product_id', $id)->paginate(10);
        $count = ProductStrenght::where('product_id', $id)->get();
        $strenghts = ProductStrenght::where('product_id', $id)
            ->when($request->filled('q'), function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->q . '%');
            })
            ->paginate(10)
            ->withQueryString();
        return view(
            'admin.keunggulan_produk',
            [
                'strenghts' => $strenghts,
                'product' => $product,
                'count' => $count->count(),
            ]
        );
    }

    function addStrengthProduct($id = null, $strength_id = null)
    {
        $product = Product::find($id);
        $detail = ProductStrenght::find($strength_id);
        return view('admin.tambah_keunggulan_produk', [
            'product' => $product,
            'detail' => $detail,
        ]);
    }

    function storeStrenghtProduct(Request $request)
    {
        try {
            ProductStrenght::create([
                'icon' => $request->icon,
                'title' => $request->title,
                'description' => $request->description,
                'product_id' => $request->product_id,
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

    function updateStrenghtProduct(Request $request, $id)
    {
        try {
            $strenght = ProductStrenght::findOrFail($id);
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

    function deleteStrenghtProduct($id)
    {
        try {
            $strenght = ProductStrenght::findOrFail($id);
            $strenght->delete();
            return redirect()->back()->with('success', 'Data Keunggulan berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->back()->with('errorServer', 'Gagal menghapus data keunggulan. Hubungi tim IT. ' . $e->getMessage());
        }
    }

    function galeriProduct(Request $request, $product_id)
    {
        $product = Product::where('id', $product_id)->first();

        $productGalleries = ProductGallery::where('product_id', $product_id)->when($request->filled('q'), function ($q) use ($request) {
            $q->where('title', 'like', '%' . $request->q . '%');
        })->paginate(10)->withQueryString();
        return view(
            'admin.galeri_produk',
            [
                'product' => $product,
                'productGalleries' => $productGalleries,
            ]
        );
    }

    function storePhotoProduct(Request $request)
    {
        try {
            $path = null;
            if ($request->hasFile('foto')) {
                $file = $request->file('foto');
                $filename = 'fotoproduk_' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('produk', $filename);
            }
            ProductGallery::create([
                'title' => $request->title,
                'image_url' => $path,
                'product_id' => $request->product_id,
            ]);
            return response()->json([
                'success' => true,
                'message' => 'Foto produk berhasil disimpan',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambah foto produk. Silakan hubungi tim IT.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    function deletePhotoProduct($id)
    {
        try {
            $photo = ProductGallery::find($id);
            $pathImage = $photo->image_url;
            $photo->delete();
            Storage::delete($pathImage);

            return redirect()->back()->with('success', 'Foto Berhasil Dihapus');
        } catch (\Exception $e) {
            return redirect()->back()->with('errorServer', 'Gagal Hapus Foto, Hubungi TIm IT. ' . $e->getMessage());
        }
    }

    public function updateRecommended(Request $request, $id)
    {
        try {
            $product = Product::find($id);
            $product->recommended = $request->is_rekomen;
            $product->save();

            return response()->json([
                'success' => true,
                'message' => 'Recommended produk berhasil diupdate',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal update recommended produk. Silakan hubungi tim IT.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
