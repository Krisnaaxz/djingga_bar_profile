<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Container\Attributes\Log;

use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $galleries = Gallery::all();//ORM atau bisa juga pake query builder
        if (auth()->user()) {
            return view('admin.gallery', compact('galleries'));//view: halaman menu di folder menu, data: sesuai tabel di db
        }
        else{
            return view('welcome');//view: halaman menu di folder menu, data: sesuai tabel di db
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all()); // debugging data
        $request->validate([
            'title' => 'required|string|min:3|max:255',
            'url' => 'required|url|regex:/instagram\.com/i',
        ], [
            'title.required' => 'Title wajib diisi.',
            'title.min' => 'Title minimal 3 karakter.',
            'url.required' => 'Instagram URL wajib diisi.',
            'url.url' => 'Format URL tidak valid.',
            'url.regex' => 'URL harus berupa link Instagram.',
        ]);

        // Extract image from Instagram URL
        // $imageUrl = $this->extractInstagramImage($request->url);
        $imageUrl = $this->downloadInstagramImage($request->url);

        Gallery::create([
            'title' => $request->title,
            'url' => $request->url,
            'image' => $imageUrl,
            'isActive' => $request->has('isActive'),
        ]);

        return redirect()->route('gallery.index')->with('success', 'Gallery item has been successfully added!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $gallery = Gallery::findOrFail($id);
        return response()->json($gallery);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Gallery $gallery)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Gallery $id)
    {
        $gallery = Gallery::findOrFail($id);

        $request->validate([
            'title' => 'required|string|min:3|max:255',
            'url' => 'required|url|regex:/instagram\.com/i',
        ], [
            'title.required' => 'Title wajib diisi.',
            'title.min' => 'Title minimal 3 karakter.',
            'url.required' => 'Instagram URL wajib diisi.',
            'url.url' => 'Format URL tidak valid.',
            'url.regex' => 'URL harus berupa link Instagram.',
        ]);

        // Re-extract image if URL changed
        $imageUrl = $request->url !== $gallery->url
            ? $this->extractInstagramImage($request->url)
            : $gallery->image_url;

        $gallery->update([
            'title' => $request->title,
            'url' => $request->url,
            'image' => $imageUrl,
            'isActive' => $request->has('isActive'),
        ]);

        return redirect()->route('gallery.index')->with('success', 'Gallery item has been successfully updated!');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $gallery = Gallery::findOrFail($id);
            $galleryTitle = $gallery->title;

        // Hapus file gambar jika ada di storage
        if ($gallery->image && str_starts_with($gallery->image, '/storage/')) {
            $filename = str_replace('/storage/', '', $gallery->image);
            Storage::disk('public')->delete($filename);
        }

            $gallery->delete();

            return response()->json([
                'success' => true,
                'message' => "Gallery item \"{$galleryTitle}\" has been successfully deleted!"
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete gallery item: ' . $e->getMessage()
            ], 500);
        }
    }

        /**
     * Extract Instagram image URL (simplified approach)
     */
    protected function downloadInstagramImage(string $postUrl): string
    {
        try {
            // Ambil HTML dengan headers "manusiawi"
            $res = Http::withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome Safari',
                    'Accept-Language' => 'en-US,en;q=0.9',
                ])
                ->timeout(15)
                ->retry(2, 500)
                ->get($postUrl);

            if (!$res->ok()) {
                // Return fallback placeholder instead of abort
                return $this->generatePlaceholder($postUrl);
            }

            $html = $res->body();

            // Cari og:image
            if (!preg_match('/<meta\s+property=["\']og:image["\']\s+content=["\']([^"\']+)["\']/i', $html, $m)) {
                // Return fallback placeholder instead of abort
                return $this->generatePlaceholder($postUrl);
            }

            $imageUrl = html_entity_decode($m[1]);

            // Download binary gambarnya
            $imgRes = Http::withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome Safari',
                    'Referer'    => $postUrl,
                ])
                ->timeout(20)
                ->get($imageUrl);

            if (!$imgRes->ok()) {
                // Return fallback placeholder instead of abort
                return $this->generatePlaceholder($postUrl);
            }

            // Tentukan ekstensi sederhana
            $ext = 'jpg';
            $ctype = $imgRes->header('Content-Type');
            if ($ctype && str_contains($ctype, 'png')) $ext = 'png';
            if ($ctype && str_contains($ctype, 'webp')) $ext = 'webp';

            // Simpan ke storage/public/gallery
            $filename = 'gallery/'.date('Y/m/').Str::uuid().'.'.$ext;
            Storage::disk('public')->put($filename, $imgRes->body());

            // PERBAIKI: Return full URL untuk akses public
            return Storage::url($filename); // Ini akan return /storage/gallery/2024/12/uuid.jpg

        } catch (\Exception $e) {
            \Log::error('Instagram download error: ' . $e->getMessage());
            return $this->generatePlaceholder($postUrl);
        }
    }

    private function generatePlaceholder($url)
    {
        // Extract post ID for placeholder
        preg_match('/instagram\.com\/p\/([a-zA-Z0-9_-]+)/', $url, $matches);
        $postId = isset($matches[1]) ? $matches[1] : 'Unknown';

        // Return CSS gradient as base64 data URL
        $svg = '<svg width="600" height="600" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <linearGradient id="grad" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" style="stop-color:#E1306C;stop-opacity:1" />
                            <stop offset="100%" style="stop-color:#F56040;stop-opacity:1" />
                        </linearGradient>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#grad)"/>
                    <text x="50%" y="45%" font-family="Arial" font-size="20" fill="white" text-anchor="middle">Instagram Post</text>
                    <text x="50%" y="55%" font-family="Arial" font-size="14" fill="white" text-anchor="middle">' . $postId . '</text>
                </svg>';

        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }
}