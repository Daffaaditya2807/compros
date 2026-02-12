<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Team;
use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\Product;
use App\Models\Portfolio;
use App\Models\Article;
use App\Models\Sosmed;
use App\Models\Strenght;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CompanyController extends Controller
{
    function index()
    {
        $company = Company::first();
        $productCount = Product::count();
        $portfolioCount = Portfolio::count();
        $articleCount = Article::count();
        $months = collect(range(11, 0))->map(function ($i) {
            return Carbon::now()->subMonths($i);
        });

        $labels = $months->map(fn($date) => $date->format('M'));

        $productView = [];
        $portfolioView = [];
        $articleView = [];

        foreach ($months as $month) {
            $year = $month->year;
            $monthNumber = $month->month;

            $productView[] = DB::table('product_stats')
                ->where('category', 'view')
                ->where('month', $monthNumber)
                ->where('year', $year)
                ->sum('count');

            $portfolioView[] = DB::table('portfolio_views')
                ->where('month', $monthNumber)
                ->where('year', $year)
                ->sum('view_count');

            $articleView[] = DB::table('article_views')
                ->where('month', $monthNumber)
                ->where('year', $year)
                ->sum('view_count');
        }

        $topLeadsProduct = [];

        $productNames = DB::table('products')->pluck('name', 'id');

        foreach ($productNames as $id => $name) {
            $topLeadsProduct[$name] = array_fill(0, $months->count(), 0);
        }

        foreach ($months as $monthIndex => $month) {
            $top3 = DB::table('product_stats')
                ->select('product_id', DB::raw('SUM(count) as total_lead'))
                ->where('category', 'lead')
                ->where('month', $month->month)
                ->where('year', $month->year)
                ->groupBy('product_id')
                ->orderBy('total_lead', 'desc')
                ->limit(3)
                ->get();

            foreach ($top3 as $item) {
                $productName = $productNames[$item->product_id] ?? null;
                if ($productName) {
                    $topLeadsProduct[$productName][$monthIndex] = (int) $item->total_lead;
                }
            }
        }

        $leadProductsChart = collect($topLeadsProduct)
            ->filter(fn($data) => array_sum($data) > 0)
            ->map(function ($data, $name) {
                return [
                    'name' => $name,
                    'data' => $data,
                    'total' => array_sum($data), // kita butuh ini untuk sorting
                ];
            })
            ->sortByDesc('total') // urutkan berdasarkan total lead
            ->map(fn($item) => [
                'name' => $item['name'],
                'data' => $item['data'],
            ])
            ->values();

        $topViewsArticle = [];

        $articleTitles = DB::table('articles')->pluck('title', 'id');

        foreach ($articleTitles as $id => $title) {
            $topViewsArticle[$title] = array_fill(0, $months->count(), 0);
        }
        foreach ($months as $monthIndex => $month) {
            $top3 = DB::table('article_views')
                ->select('article_id', DB::raw('SUM(view_count) as total_view'))
                ->where('month', $month->month)
                ->where('year', $month->year)
                ->groupBy('article_id')
                ->orderBy('total_view', 'desc')
                ->limit(3)
                ->get();

            foreach ($top3 as $item) {
                $articleTitle = $articleTitles[$item->article_id] ?? null;
                if ($articleTitle) {
                    $topViewsArticle[$articleTitle][$monthIndex] = (int) $item->total_view;
                }
            }
        }

        $viewArticlesChart = collect($topViewsArticle)
            ->filter(fn($data) => array_sum($data) > 0)
            ->map(function ($data, $title) {
                return [
                    'title' => $title,
                    'data' => $data,
                    'total' => array_sum($data), // kita butuh ini untuk sorting
                ];
            })
            ->sortByDesc('total') // urutkan berdasarkan total view
            ->map(fn($item) => [
                'title' => $item['title'],
                'data' => $item['data'],
            ])
            ->values();

        // dd($leadProductsChart);
        return view(
            'admin.dashboard',
            [
                'company' => $company,
                'productCount' => $productCount,
                'portfolioCount' => $portfolioCount,
                'articleCount' => $articleCount,
                'labels' => $labels,
                'productView' => $productView,
                'portfolioView' => $portfolioView,
                'articleView' => $articleView,
                'topLeadProducts' => $leadProductsChart,
                'topViewsArticles' => $viewArticlesChart,
            ]
        );
    }

    function settingCompany()
    {
        $company = Company::first();
        return view(
            'admin.setting_perusahaan',
            [
                'company' => $company,
            ]
        );
    }

    function storeCompany(Request $request)
    {
        $validateData = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|max:255',
            'no_telp' => 'max:12',
            'no_whatsapp' => 'required|max:12',
            'address' => 'required|max:255',
            'iframe_gmaps' => 'required',
            'tagline' => 'required',
            'description' => 'required',
            'visi' => 'required',
            'misi' => 'required',
            'keywords' => 'required',
        ], [
            'name_company.required' => 'Nama Perusahaan tidak boleh kosong.',
            'name_company.max' => 'Nama Perusahaan maksimal 255 karakter.',
            'email.required' => 'Email tidak boleh kosong.',
            'email.max' => 'Email maksimal 255 karakter.',
            'no_telp.max' => 'Nomor Telepon maksimal 12 karakter.',
            'no_whatsapp.required' => 'Nomor WhatsApp tidak boleh kosong.',
            'no_whatsapp.max' => 'Nomor WhatsApp maksimal 12 karakter.',
            'address.required' => 'Alamat tidak boleh kosong.',
            'address.max' => 'Alamat maksimal 255 karakter.',
            'iframe_gmaps.required' => 'Iframe Google Maps tidak boleh kosong.',
            'tagline.required' => 'Tagline Perusahaan tidak boleh kosong.',
            'description.required' => 'Deskripsi Perusahaan tidak boleh kosong.',
            'visi.required' => 'Deskripsi Perusahaan tidak boleh kosong.',
            'misi.required' => 'Deskripsi Perusahaan tidak boleh kosong.',
            'keywords.required' => 'Deskripsi Perusahaan tidak boleh kosong.'
        ]);

        $company = Company::first();

        try {
            if ($company !== null) {
                $company->name = $validateData['name'];
                $company->email = $validateData['email'];
                $company->no_telp = $validateData['no_telp'];
                $company->no_whatsapp = $validateData['no_whatsapp'];
                $company->address = $validateData['address'];
                $company->iframe_gmaps = $validateData['iframe_gmaps'];
                $company->tagline = $validateData['tagline'];
                $company->description = $validateData['description'];
                $company->keywords = $validateData['keywords'];
                $company->visi = $validateData['visi'];
                $company->misi = $validateData['misi'];
                $company->save();

                return redirect()->back()->with('success', 'Data Perusahaan Berhasil Diubah');
            } else {
                $company = Company::create([
                    'name' => $validateData['name'],
                    'email' => $validateData['email'],
                    'no_telp' => $validateData['no_telp'],
                    'no_whatsapp' => $validateData['no_whatsapp'],
                    'address' => $validateData['address'],
                    'iframe_gmaps' => $validateData['iframe_gmaps'],
                    'tagline' => $validateData['tagline'],
                    'description' => $validateData['description'],
                    'keywords' => $validateData['keywords'],
                    'visi' => $validateData['visi'],
                    'misi' => $validateData['misi'],
                ]);

                return redirect()->back()->with('success', 'Data Perusahaan Berhasil Ditambahkan');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('errorServer', 'Gagal Update Data Perusahaan, Hubungi TIm IT. ' . $e->getMessage());
        }
    }

    function logo()
    {
        $company = Company::first();
        return view(
            'admin.setting_logo',
            [
                'company' => $company,
            ]
        );
    }

    function storeLogo(Request $request)
    {
        $request->validate([
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048|required_without:logo_text',
            'logo_text' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048|required_without:logo',
        ], [
            'logo.required_without' => 'Logo Perusahaan harus diisi atau Logo Teks harus diisi.',
            'logo_text.required_without' => 'Logo Teks Perusahaan harus diisi atau Logo harus diisi.',
            'logo.image' => 'File logo harus berupa gambar.',
            'logo.mimes' => 'Format file logo tidak valid. Hanya diperbolehkan: jpeg, png, jpg, gif, svg.',
            'logo.max' => 'Ukuran file logo maksimal 2MB.',
            'logo_text.image' => 'File logo teks harus berupa gambar.',
            'logo_text.mimes' => 'Format file logo teks tidak valid. Hanya diperbolehkan: jpeg, png, jpg, gif, svg.',
            'logo_text.max' => 'Ukuran file logo teks maksimal 2MB.'
        ]);

        try {

            $company = Company::first();

            if ($company !== null) {

                // Update Logo
                $oldLogo = $company->logo;
                $oldLogoText = $company->logo_text;

                $pathLogo = $company->logo;
                $pathLogoText = $company->logo_text;

                if ($request->hasFile('logo')) {
                    // $pathLogo = $request->file('logo')->store('logos');
                    $file = $request->file('logo');
                    $filename = 'logo_' . time() . '.' . $file->getClientOriginalExtension();
                    $pathLogo = $file->storeAs('logos', $filename);
                    if ($oldLogo !== null) {
                        Storage::delete($oldLogo);
                    }
                }

                if ($request->hasFile('logo_text')) {
                    // $pathLogoText = $request->file('logo_text')->store('logos');
                    $file = $request->file('logo_text');
                    $filename = 'logo_text_' . time() . '.' . $file->getClientOriginalExtension();
                    $pathLogoText = $file->storeAs('logos', $filename);
                    if ($oldLogoText !== null) {
                        Storage::delete($oldLogoText);
                    }
                }

                $company->logo = $pathLogo;
                $company->logo_text = $pathLogoText;
                $company->save();

                return redirect()->back()->with('success', 'Logo Company Berhasil Dirubah');
            } else {

                // Store Logo
                $pathLogo = null;
                $pathLogoText = null;
                if ($request->hasFile('logo')) {
                    // $pathLogo = $request->file('logo')->store('logos');
                    $file = $request->file('logo');
                    $filename = 'logo_' . time() . '.' . $file->getClientOriginalExtension();
                    $pathLogo = $file->storeAs('logos', $filename);
                }
                if ($request->hasFile('logo_text')) {
                    // $pathLogoText = $request->file('logo_text')->store('logos');
                    $file = $request->file('logo_text');
                    $filename = 'logo_text_' . time() . '.' . $file->getClientOriginalExtension();
                    $pathLogoText = $file->storeAs('logos', $filename);
                }

                $company = Company::create([
                    'logo' => $pathLogo ?? null,
                    'logo_text' => $pathLogoText ?? null,
                ]);

                return redirect()->back()->with('success', 'Logo Company Berhasil Ditambahkan');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('errorServer', 'Gagal Update Data Company, Hubungi TIm IT. ' . $e->getMessage());
        }
    }

    function account()
    {
        $user = Auth::user();

        $user = User::find($user->id);
        return view(
            'admin.setting_akun',
            [
                'user' => $user,
            ]
        );
    }

    public function storeAccount(Request $request)
    {
        $validateData = $request->validate([
            'email' => 'required|email',
            'old_password' => 'nullable',
            'new_password' => 'nullable|min:6',
            'konfirmasi_password' => 'nullable|same:new_password',
        ]);

        $data = User::find(Auth::user()->id);

        if ($request->old_password !== null) {
            $request->validate([
                'new_password' => 'required|min:6',
                'konfirmasi_password' => 'required|same:new_password',
            ]);

            if (Hash::check($request->old_password, $data->password)) {
                $data->password = Hash::make($request->new_password);
                $data->email = $request->email;
                $data->save();

                return redirect()->back()->with('success', 'Berhasil Ganti Password');
            } else {
                return redirect()->back()->with('errorServer', 'Password Lama Tidak Cocok');
            }
        }

        $data->email = $request->email;
        $data->save();

        return redirect()->back()->with('success', 'Berhasil Update Email');
    }

    function sosmed()
    {
        $sosmed = Sosmed::first();
        return view(
            'admin.setting_sosmed',
            [
                'sosmed' => $sosmed,
            ]
        );
    }

    function storeSosmed(Request $request)
    {
        $validateData = $request->validate([
            'instagram' => 'nullable',
            'facebook' => 'nullable',
            'youtube' => 'nullable',
            'twitter' => 'nullable',
            'tiktok' => 'nullable',
        ]);

        try {
            $sosmed = Sosmed::first();
            if ($sosmed !== null) {
                $sosmed->instagram = $validateData['instagram'];
                $sosmed->facebook = $validateData['facebook'];
                $sosmed->youtube = $validateData['youtube'];
                $sosmed->twitter = $validateData['twitter'];
                $sosmed->tiktok = $validateData['tiktok'];
                $sosmed->save();

                return redirect()->back()->with('success', 'Data Sosmed Berhasil Diubah');
            } else {
                $sosmed = Sosmed::create([
                    'instagram' => $validateData['instagram'],
                    'facebook' => $validateData['facebook'],
                    'youtube' => $validateData['youtube'],
                    'twitter' => $validateData['twitter'],
                    'tiktok' => $validateData['tiktok'],
                ]);

                return redirect()->back()->with('success', 'Data Sosmed Berhasil Ditambahkan');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('errorServer', 'Gagal Update Data Sosmed, Hubungi TIm IT. ' . $e->getMessage());
        }
    }

    function strenght(Request $request)
    {
        // $strenghts = Strenght::paginate(10);
        $count = Strenght::all();
        $query = Strenght::query();

        if ($request->has('q') && $request->q != '') {
            $query->where('title', 'like', '%' . $request->q . '%');
        }

        $strenghts = $query->paginate(10)->withQueryString();
        return view(
            'admin.keunggulan',
            [
                'strenghts' => $strenghts,
                'count' => $count->count(),
            ]
        );
    }

    function addStrenght($id = null)
    {
        $detail = Strenght::find($id);
        return view('admin.tambah_keunggulan', [
            'detail' => $detail,
        ]);
    }

    function storeStrenght(Request $request)
    {
        try {
            Strenght::create([
                'icon' => $request->icon,
                'title' => $request->title,
                'description' => $request->description,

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

    function updateStrenght(Request $request, $id)
    {
        try {
            $strenght = Strenght::findOrFail($id);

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

    function deleteStrenght($id)
    {
        try {
            $strenght = Strenght::find($id);
            $strenght->delete();

            return redirect()->back()->with('success', 'Keunggulan Berhasil Dihapus');
        } catch (\Exception $e) {
            return redirect()->back()->with('errorServer', 'Gagal Hapus Keunggulan, Hubungi TIm IT. ' . $e->getMessage());
        }
    }

    function team(Request $request)
    {
        // $teams = Team::paginate(10);
        $count = Team::all();

        $query = Team::query();

        if ($request->has('q') && $request->q != '') {
            $query->where('name', 'like', '%' . $request->q . '%');
        }

        $teams = $query->paginate(10)->withQueryString();
        return view(
            'admin.team',
            [
                'teams' => $teams,
                'count' => $count->count(),
            ]
        );
    }

    function storeTeam(Request $request)
    {
        try {
            if ($request->hasFile('foto')) {
                $file = $request->file('foto');
                $filename = 'tim_' . time() . '.' . $file->getClientOriginalExtension();
                $pathFoto = $file->storeAs('team', $filename);
            }
            Team::create([
                'name' => $request->name,
                'image_url' => $pathFoto,
                'position' => $request->position,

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

    function updateTeam(Request $request, $id)
    {
        try {
            $team = Team::findOrFail($id);
            if ($request->hasFile('foto')) {
                $file = $request->file('foto');
                $filename = 'tim_' . $request->page . '_' . time() . '.' . $file->getClientOriginalExtension();
                $pathFoto = $file->storeAs('team', $filename);
                if ($team->image_url) {
                    Storage::delete($team->image_url);
                }
                $team->image_url = $pathFoto;
            }
            $team->name = $request->name;
            $team->position = $request->position;
            $team->save();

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

    function deleteTeam($id)
    {
        try {
            $team = Team::find($id);
            $image_url = $team->image_url;
            $team->delete();
            if ($image_url) {
                Storage::delete($image_url);
            }

            return redirect()->back()->with('success', 'Tim Berhasil Dihapus');
        } catch (\Exception $e) {
            return redirect()->back()->with('errorServer', 'Gagal Hapus Tim, Hubungi TIm IT. ' . $e->getMessage());
        }
    }

    function message()
    {
        $messages = Message::paginate(10)->withQueryString();
        return view(
            'admin.message',
            [
                'messages' => $messages,
            ]
        );
    }
}
