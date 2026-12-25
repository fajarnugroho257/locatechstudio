<?php

namespace App\Http\Controllers\website;

use App\Http\Controllers\Controller;
use App\Models\website\Artikel;
use App\Models\website\Banner;
use App\Models\website\Faq;
use App\Models\website\Galery;
use App\Models\website\Kategori;
use App\Models\website\Order;
use App\Models\website\Pref;
use App\Models\website\Produk;
use App\Models\website\Produk_image;
use App\Models\website\ProdukDetail;
use App\Models\website\Testimoni;
use App\Models\website\VisiMisi;
use App\Models\website\Why;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class WebsiteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['title'] = 'home';
        $data['title_meta'] = 'LokaTechStudio | Jasa Pembuatan Website & Aplikasi Bisnis';
        $data['meta_description'] = 'Bangun website cepat, aplikasi custom, dan sistem digital bersama LokaTechStudio. Solusi pengembangan web & IT terukur untuk bisnis dan UMKM di Indonesia.';
        // 
        $data['cta_title'] = Pref::where('pref_name', 'cta_title')->first();
        $data['cta_desc'] = Pref::where('pref_name', 'cta_desc')->first();
        $data['no_wa'] = Pref::where('pref_name', 'no_wa')->first();
        $data['rs_produk'] = Produk::get();
        // dd($data);
        return view('website.index', $data);
    }

    public function katalog()
    {
        $data['title'] = 'katalog';
        $data['title_meta'] = 'Portofolio & Studi Kasus | LokaTechStudio';
        $data['meta_description'] = 'Lihat proyek website, aplikasi custom, dan sistem digital yang telah dibangun LokaTechStudio. Studi kasus nyata, hasil, dan solusi untuk berbagai bisnis.';
        $data['no_wa'] = Pref::where('pref_name', 'no_wa')->first();
        // 
        $data['rs_produk'] = Produk::get();
        // dd($data);
        return view('website.katalog', $data);
    }

    public function katalog_detail(string $slug)
    {
        $detail = Produk::where('slug', $slug)->first();
        if (empty($detail)) {
            return redirect()->route('home');
        }
        $data['title'] = 'katalog';
        $data['title_meta'] = 'Produk ' . $detail->produk_nama . '| LocaTech';
        $data['meta_description'] = 'Produk ' . $detail->produk_short_desc . '| LocaTech';
        $data['no_wa'] = Pref::where('pref_name', 'no_wa')->first();
        $data['rs_produk'] = Produk::where('id', '<>', $detail->id)->get();
        $data['detail'] = $detail;
        $data['rs_image'] = Produk_image::where('produk_id', $detail->id)->get();
        $data['rs_desc'] = ProdukDetail::where('detail_jenis', 'desc')->where('produk_id', $detail->id)->get();
        $data['rs_detail'] = ProdukDetail::where('detail_jenis', 'detail')->where('produk_id', $detail->id)->get();
        // dd($data);
        return view('website.katalog_detail', $data);
    }

    public function about()
    {
        $data['title'] = 'about';
        $data['title_meta'] = 'Tentang LocaTech | Partner Bisnis Cabai Berpengalaman di Indonesia';
        $data['meta_description'] = 'Kenali lebih dekat LocaTech, dedikasi kami dalam menyediakan hasil tani cabai terbaik. Kami berkomitmen menghubungkan petani dengan pasar melalui distribusi yang cepat dan aman';
        $data['no_wa'] = Pref::where('pref_name', 'no_wa')->first();
        // 
        $data['aboutme'] = Pref::where('pref_name', 'aboutme')->first();
        $data['pref_image'] = Pref::where('pref_name', 'pref_image')->first();
        return view('website.about', $data);
    }

    
    public function order()
    {
        $data['title'] = 'order';
        $data['title_meta'] = 'Cara Pemesanan Cabai di LocaTech - Mudah, Cepat & Aman';
        $data['meta_description'] = 'Bingung cara memesan cabai di LocaTech? Ikuti langkah-langkah mudah order cabai secara online di sini. Kami menjamin proses transaksi yang transparan dan pengiriman tepat waktu.';
        $data['no_wa'] = Pref::where('pref_name', 'no_wa')->first();
        // 
        $data['rs_order'] = Order::orderBy('urut')->get();
        return view('website.order', $data);
    }

    public function kontak()
    {
        $data['title'] = 'kontak';
        $data['title_meta'] = 'Hubungi LocaTech | Layanan Pelanggan & Informasi Harga Cabai';
        $data['meta_description'] = 'Butuh info harga cabai hari ini atau ingin melakukan pemesanan? Hubungi tim LocaTech sekarang melalui WhatsApp atau telepon. Kami siap melayani kebutuhan pengiriman Anda';
        $data['no_wa'] = Pref::where('pref_name', 'no_wa')->first();
        // 
        $data['no_wa'] = Pref::where('pref_name', 'no_wa')->first();
        $data['no_wa_zero'] = Pref::where('pref_name', 'no_wa_zero')->first();
        return view('website.kontak', $data);
    }

    public function artikel()
    {
        $data['title'] = 'artikel';
        $data['title_meta'] = 'Artikel & Tips Seputar Cabai | Update Harga & Pertanian - LocaTech';
        $data['meta_description'] = 'Dapatkan informasi terbaru seputar harga cabai, tips menjaga kesegaran cabai, hingga tren pasar pertanian hanya di blog resmi LocaTech. Sumber info cabai terpercaya';
        $data['no_wa'] = Pref::where('pref_name', 'no_wa')->first();
        // 
        $data['rs_artikel'] = Artikel::with('kategori', 'author')->orderBy('artikel_date', 'desc')->paginate(10);
        $data['rs_kategori'] = DB::select("SELECT a.id, a.name, a.color, res.total
                                FROM artikel_kategori a 
                                LEFT JOIN (
                                    SELECT b.kategori_id, COUNT(*) 'total'
                                    FROM artikel b GROUP BY b.kategori_id
                                ) res ON a.id = res.kategori_id
                                ORDER BY res.total DESC
                                ");
        $data['rs_most'] = DB::select("SELECT a.*, DATEDIFF(CURRENT_DATE, artikel_date) AS selisih_hari FROM artikel a 
                                WHERE MONTH(a.artikel_date) = MONTH(CURRENT_DATE) 
                                AND YEAR(a.artikel_date) = YEAR(CURRENT_DATE)
                                ORDER BY a.artikel_views DESC 
                                LIMIT 3 ");
        // dd($data);
        return view('website.artikel', $data);
    }

    public function artikel_detail(string $slug)
    {
        $data['title'] = 'artikel';
        $data['no_wa'] = Pref::where('pref_name', 'no_wa')->first();
        $detail = Artikel::with('kategori', 'author')->where('artikel_slug', $slug)->first();
        if (empty($detail)) {
            return redirect()->route('artikel');
        }
        $data['title_meta'] = 'Artikel | ' . $detail->artikel_title ;
        $data['meta_description'] = $detail->artikel_title;
        // tambah view
        $data['detail'] = $detail;
        $view = $detail->artikel_views + 1;
        $detail->artikel_views = $view;
        $detail->save();
        // 
        $data['rs_kategori'] = DB::select("SELECT a.id, a.name, a.color, res.total
                                FROM artikel_kategori a 
                                LEFT JOIN (
                                    SELECT b.kategori_id, COUNT(*) 'total'
                                    FROM artikel b GROUP BY b.kategori_id
                                ) res ON a.id = res.kategori_id
                                ORDER BY res.total DESC
                                ");
        $data['rs_populer'] = DB::select("SELECT a.*, DATEDIFF(CURRENT_DATE, artikel_date) AS selisih_hari FROM artikel a 
                            WHERE MONTH(a.artikel_date) = MONTH(CURRENT_DATE) 
                            AND YEAR(a.artikel_date) = YEAR(CURRENT_DATE)
                            AND a.id <> ?
                            ORDER BY a.artikel_views DESC 
                            LIMIT 5", [$detail->id]);
        // dd($data);
        return view('website.artikel_detail', $data);
    }
    public function layanan()
    {
        $data['title'] = 'service';
        $data['title_meta'] = 'Layanan Pengembangan Web & Aplikasi | LokaTechStudio';
        $data['meta_description'] = 'Jasa pembuatan website, aplikasi custom, UI/UX design, dan integrasi sistem bisnis oleh LokaTechStudio. Solusi tepat guna, cepat, dan siap skala.';
        $data['no_wa'] = Pref::where('pref_name', 'no_wa')->first();
        // 
        $data['rs_artikel'] = Artikel::with('kategori', 'author')->orderBy('artikel_date', 'desc')->paginate(10);
        $data['rs_kategori'] = DB::select("SELECT a.id, a.name, a.color, res.total
                                FROM artikel_kategori a 
                                LEFT JOIN (
                                    SELECT b.kategori_id, COUNT(*) 'total'
                                    FROM artikel b GROUP BY b.kategori_id
                                ) res ON a.id = res.kategori_id
                                ORDER BY res.total DESC
                                ");
        $data['rs_most'] = DB::select("SELECT a.*, DATEDIFF(CURRENT_DATE, artikel_date) AS selisih_hari FROM artikel a 
                                WHERE MONTH(a.artikel_date) = MONTH(CURRENT_DATE) 
                                AND YEAR(a.artikel_date) = YEAR(CURRENT_DATE)
                                ORDER BY a.artikel_views DESC 
                                LIMIT 3 ");
        // dd($data);
        return view('website.layanan', $data);
    }

    public function layanan_detail(string $slug)
    {
        $data['title'] = 'service';
        $data['no_wa'] = Pref::where('pref_name', 'no_wa')->first();
        if ($slug == 'website-landing-page') {
            $data['title_meta'] = 'Jasa Pembuatan Landing Page Konversi Tinggi | LokaTechStudio';
            $data['meta_description'] = 'Bangun landing page cepat, responsif, dan SEO-friendly untuk kampanye iklan atau produk Anda bersama LokaTechStudio. Konsultasi gratis.';
            return view('website.layanan_landing_page', $data);
        } else if($slug == 'web-app'){
            $data['title_meta'] = 'Jasa Pembuatan Web App Custom Bisnis | LokaTechStudio';
            $data['meta_description'] = 'Kembangkan web app custom untuk operasional bisnis Anda bersama LokaTechStudio. Cepat, aman, siap skala, dan terintegrasi penuh. Konsultasi gratis.';
            return view('website.layanan_web_app', $data);
        } else if($slug == 'e-commerce'){
            $data['title_meta'] = 'Jasa Pembuatan Website E-Commerce & Toko Online | LokaTechStudio';
            $data['meta_description'] = 'Bangun toko online cepat, aman, dan siap skala bersama LokaTechStudio. Dukungan katalog, checkout, pembayaran, dan optimasi SEO untuk tingkatkan penjualan.';
            return view('website.layanan_e_commerce', $data);
        } else if($slug == 'pwa-business-system'){
            $data['title_meta'] = 'Jasa Pembuatan PWA Business System Offline | LokaTechStudio';
            $data['meta_description'] = 'Bangun sistem bisnis berbasis PWA yang cepat, bisa diakses offline, dan sinkron otomatis bersama LokaTechStudio. Cocok untuk POS, kasir, stok, dan tim lapangan.';
            return view('website.layanan_pwa', $data);
        }
    }

    public function cari_artikel(Request $request)
    { 
        $data['title'] = 'artikel';
        $data['title_meta'] = 'Artikel & Tips Seputar Cabai | Update Harga & Pertanian - LocaTech';
        $data['meta_description'] = 'Dapatkan informasi terbaru seputar harga cabai, tips menjaga kesegaran cabai, hingga tren pasar pertanian hanya di blog resmi LocaTech. Sumber info cabai terpercaya';
        $data['no_wa'] = Pref::where('pref_name', 'no_wa')->first();
        // 
        $keyword = $request->keyword;
        if (empty($keyword)) {
            return redirect()->route('artikel');
        }
        $type = $request->type;
        if ($type == 'reset') {
            return redirect()->route('artikel');
        }
        // 
        $data['rs_artikel'] = Artikel::with('kategori', 'author')
                            ->where(function($query) use ($keyword) {
                                $query->where('artikel_title', 'LIKE', '%' . $keyword . '%')->orWhere('artikel_desc', 'LIKE', '%' . $keyword . '%');
                            })
                            ->orderBy('artikel_date', 'desc')
                            ->paginate(10);
        $data['rs_kategori'] = DB::select("SELECT a.id, a.name, a.color, res.total
                                FROM artikel_kategori a 
                                LEFT JOIN (
                                    SELECT b.kategori_id, COUNT(*) 'total'
                                    FROM artikel b GROUP BY b.kategori_id
                                ) res ON a.id = res.kategori_id
                                ORDER BY res.total DESC
                                ");
        $data['keyword'] = $keyword;
        $data['rs_most'] = DB::select("SELECT a.*, DATEDIFF(CURRENT_DATE, artikel_date) AS selisih_hari FROM artikel a 
                                WHERE MONTH(a.artikel_date) = MONTH(CURRENT_DATE) 
                                AND YEAR(a.artikel_date) = YEAR(CURRENT_DATE)
                                ORDER BY a.artikel_views DESC 
                                LIMIT 3 ");
        // dd($data);
        return view('website.artikel', $data);
    }
    
    public function generate()
    {
        $sitemap = Sitemap::create()
        ->add(Url::create('/')
            ->setPriority(1.0)
            ->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY))
        ->add(Url::create('/portfolio')
            ->setPriority(0.8)
            ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY))
        ->add(Url::create('/tentang-kami')
            ->setPriority(0.8)
            ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY))
        ->add(Url::create('/layanan')
            ->setPriority(0.8)
            ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY))
        ->add(Url::create('/kontak-kami')
            ->setPriority(0.8)
            ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY))
        ->add(Url::create('/artikel')
            ->setPriority(0.8)
            ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY));
        
        // Gunakan render untuk mengecek apakah error 'hint path' hilang
        return $sitemap->render('xml'); 
    }

}
