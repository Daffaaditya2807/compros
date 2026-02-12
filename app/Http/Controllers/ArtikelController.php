<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\PivotTag;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ArtikelController extends Controller
{
    function index(Request $request)
    {
        $articles = Article::when($request->filled('q'), function ($q) use ($request) {
            $search = '%' . $request->q . '%';
            $q->where(function ($query) use ($search) {
                $query->where('title', 'like', $search)
                    ->orWhere('description', 'like', $search)
                    ->orWhere('keywords', 'like', $search);
            });
        })
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->appends(['q' => $request->q]); // agar query tetap di pagination link

        return view('admin.artikel', [
            'articles' => $articles,
        ]);
    }

    function addArticle($id = null)
    {
        $detailArticle = null;
        if ($id) {
            $detailArticle = Article::findOrFail($id);
        }
        return view(
            'admin.tambah_artikel',
            [
                'detailArticle' => $detailArticle,
            ]
        );
    }

    function storeArticle(Request $request)
    {
        try {
            if ($request->hasFile('foto')) {
                $file = $request->file('foto');
                $filename = 'artikel_' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('artikel', $filename);
            }

            Article::create([
                'title' => $request->title,
                'slug' => Str::slug($request->title),
                'image_url' => $path,
                'description' => $request->description,
                'keywords' => $request->keywords,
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

    function updateArticle(Request $request, $id)
    {
        try {
            $article = Article::findOrFail($id);
            $path = $article->image_url;
            $oldImageUrl = $request->oldFoto;
            $slug = $article->slug;

            if ($article->title != $request->title) {
                $slug = Str::slug($request->title);
            }

            if ($request->hasFile('foto')) {
                $file = $request->file('foto');
                $filename = 'produk_' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('produk', $filename);
                if ($oldImageUrl !== null) {
                    Storage::delete($oldImageUrl);
                }
            }

            $article->title = $request->title;
            $article->slug = $slug;
            $article->image_url = $path;
            $article->description = $request->description;
            $article->keywords = $request->keywords;
            $article->save();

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

    function deleteArticle($id)
    {
        try {
            $article = Article::find($id);
            $image_url = $article->image_url;
            $article->delete();
            if ($image_url) {
                Storage::delete($image_url);
            }

            return redirect()->back()->with('success', 'Data Berhasil Dihapus');
        } catch (\Exception $e) {
            return redirect()->back()->with('errorServer', 'Gagal Hapus data, Hubungi TIm IT. ' . $e->getMessage());
        }
    }

    public function updateRecommended(Request $request, $id)
    {
        try {
            $article = Article::find($id);
            $article->recommended = $request->is_rekomen;
            $article->save();

            Log::info("dump article");
            Log::info($article);

            return response()->json([
                'success' => true,
                'message' => 'Recommended artikel berhasil diupdate',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal update recommended artikel. Silakan hubungi tim IT.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function tagsArticle(Request $request, $articleId)
    {
        $article = Article::where('id', $articleId)->first();
        $pivots = $article->tags()
            ->join('tags', 'pivot_tags.tag_id', '=', 'tags.id')
            ->when($request->filled('q'), function ($q) use ($request) {
                $q->where(function ($sub) use ($request) {
                    $sub->where('tags.name', 'like', '%' . $request->q . '%');
                });
            })
            ->select('pivot_tags.*', 'tags.name as tag_name')
            ->paginate(10)
            ->appends(['q' => $request->q]);


        return view(
            'admin.tag_article',
            [
                'article' => $article,
                'pivots' => $pivots,
            ]
        );
    }

    function storeTagArticle(Request $request)
    {
        try {
            $tag = Tag::where('slug', Str::slug($request->name))->first();

            if (!$tag) {
                $tag = Tag::create([
                    'slug' => Str::slug($request->name),
                    'name' => $request->name,
                ]);
            }
            PivotTag::create([
                'article_id' => $request->article_id,
                'tag_id' => $tag->id,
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

    function deleteTagArticle($id)
    {
        try {
            $tag = PivotTag::findOrFail($id);
            $tag->delete();
            return redirect()->back()->with('success', 'Data berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->back()->with('errorServer', 'Gagal menghapus data, Hubungi tim IT. ' . $e->getMessage());
        }
    }
}
