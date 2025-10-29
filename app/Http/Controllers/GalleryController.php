<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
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
            'url' => 'required|url|regex:/instagram\.com\/p\//',
            'image' => 'required|image|mimes:jpeg,jpg,png,gif,webp|max:5120', // max 5MB
        ], [
            'title.required' => 'Title wajib diisi.',
            'title.min' => 'Title minimal 3 karakter.',
            'url.required' => 'Instagram URL wajib diisi.',
            'url.url' => 'Format URL tidak valid.',
            'url.regex' => 'URL harus berupa link Instagram.',
            'image.required' => 'Preview image wajib diupload.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format gambar yang diperbolehkan: jpeg, jpg, png, gif, webp.',
            'image.max' => 'Ukuran gambar maksimal 5MB.',
        ]);

        // Handle image upload
        $imagePath = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = 'gallery/' . date('Y/m/') . Str::uuid() . '.' . $image->getClientOriginalExtension();
            
            // Ensure directory exists
            $directory = dirname($filename);
            if (!Storage::disk('public')->exists($directory)) {
                Storage::disk('public')->makeDirectory($directory);
            }
            
            // Store the image
            $path = $image->storeAs('', $filename, 'public');
            $imagePath = Storage::url($path);
            
            Log::info('Image uploaded successfully: ' . $imagePath);
        }

        Gallery::create([
            'title' => $request->title,
            'url' => $request->url,
            'image' => $imagePath,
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
    public function update(Request $request, $id)
    {
        $gallery = Gallery::findOrFail($id);

        $request->validate([
            'title' => 'required|string|min:3|max:255',
            'url' => 'required|url|regex:/instagram\.com\/p\//',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:5120', // optional saat update
        ], [
            'title.required' => 'Title wajib diisi.',
            'title.min' => 'Title minimal 3 karakter.',
            'url.required' => 'Instagram URL wajib diisi.',
            'url.url' => 'Format URL tidak valid.',
            'url.regex' => 'URL harus berupa link Instagram.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format gambar yang diperbolehkan: jpeg, jpg, png, gif, webp.',
            'image.max' => 'Ukuran gambar maksimal 5MB.',
        ]);

        $imagePath = $gallery->image; // Default gunakan image yang sudah ada

        // Cek apakah ada upload image baru
        if ($request->hasFile('image')) {
            Log::info('New image uploaded, replacing old image');

            // Hapus gambar lama jika ada di storage
            if ($gallery->image && str_starts_with($gallery->image, '/storage/')) {
                $oldFilename = str_replace('/storage/', '', $gallery->image);
                Storage::disk('public')->delete($oldFilename);
                Log::info('Deleted old image: ' . $oldFilename);
            }

            // Upload gambar baru
            $image = $request->file('image');
            $filename = 'gallery/' . date('Y/m/') . Str::uuid() . '.' . $image->getClientOriginalExtension();
            
            // Ensure directory exists
            $directory = dirname($filename);
            if (!Storage::disk('public')->exists($directory)) {
                Storage::disk('public')->makeDirectory($directory);
            }
            
            // Store the image
            $path = $image->storeAs('', $filename, 'public');
            $imagePath = Storage::url($path);
            
            Log::info('New image uploaded: ' . $imagePath);
        }

        $gallery->update([
            'title' => $request->title,
            'url' => $request->url,
            'image' => $imagePath,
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
            Log::info('Starting Instagram image download for: ' . $postUrl);

            // Ambil HTML dengan headers "manusiawi"
            $res = Http::withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
                    'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,image/webp,*/*;q=0.8',
                    'Accept-Language' => 'en-US,en;q=0.9',
                    'Accept-Encoding' => 'gzip, deflate, br',
                    'Connection' => 'keep-alive',
                    'Upgrade-Insecure-Requests' => '1',
                ])
                ->timeout(15)
                ->retry(2, 500)
                ->get($postUrl);

            if (!$res->ok()) {
                Log::warning('Failed to fetch Instagram page: ' . $res->status());
                return $this->generatePlaceholder($postUrl);
            }

            $html = $res->body();

            // Cari og:image dengan multiple patterns
            $patterns = [
                '/<meta\s+property=["\']og:image["\']\s+content=["\']([^"\']+)["\']/i',
                '/<meta\s+content=["\']([^"\']+)["\']\s+property=["\']og:image["\']/i',
                '/"display_url":"([^"]+)"/i', // Instagram specific pattern
                '/"display_resources":\[{"src":"([^"]+)"/i', // Pattern baru
            ];

            $imageUrl = null;
            foreach ($patterns as $pattern) {
                if (preg_match($pattern, $html, $matches)) {
                    $imageUrl = html_entity_decode($matches[1]);
                    // Decode unicode escapes
                    $imageUrl = preg_replace_callback('/\\\\u([0-9a-fA-F]{4})/', function ($match) {
                        return mb_convert_encoding(pack('H*', $match[1]), 'UTF-8', 'UCS-2BE');
                    }, $imageUrl);
                    break;
                }
            }

            if (!$imageUrl) {
                Log::warning('No image URL found in Instagram page');
                return $this->generatePlaceholder($postUrl);
            }

            Log::info('Found image URL: ' . $imageUrl);

            // Download binary gambarnya
            $imgRes = Http::withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
                    'Referer' => 'https://www.instagram.com/',
                    'Accept' => 'image/webp,image/apng,image/*,*/*;q=0.8',
                ])
                ->timeout(30)
                ->get($imageUrl);

            if (!$imgRes->ok()) {
                Log::warning('Failed to download image: ' . $imgRes->status());
                return $this->generatePlaceholder($postUrl);
            }

            // Tentukan ekstensi dari Content-Type
            $ext = 'jpg'; // default
            $contentType = $imgRes->header('Content-Type');
            if ($contentType) {
                if (str_contains($contentType, 'png')) $ext = 'png';
                elseif (str_contains($contentType, 'webp')) $ext = 'webp';
                elseif (str_contains($contentType, 'gif')) $ext = 'gif';
            }

            // Generate unique filename
            $filename = 'gallery/' . date('Y/m/') . Str::uuid() . '.' . $ext;

            // Pastikan direktori ada
            $directory = dirname($filename);
            if (!Storage::disk('public')->exists($directory)) {
                Storage::disk('public')->makeDirectory($directory);
            }

            // Simpan file
            Storage::disk('public')->put($filename, $imgRes->body());

            $fullUrl = Storage::url($filename);
            Log::info('Successfully saved image: ' . $fullUrl);

            return $fullUrl;

        } catch (\Exception $e) {
            Log::error('Instagram download error: ' . $e->getMessage(), [
                'url' => $postUrl,
                'trace' => $e->getTraceAsString()
            ]);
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

    public function testUrl(Request $request)
    {
        $request->validate([
            'url' => 'required|url|regex:/instagram\.com/i',
        ]);

        try {
            $imageUrl = $this->downloadInstagramImage($request->url);

            return response()->json([
                'success' => true,
                'image_url' => $imageUrl,
                'message' => 'Image downloaded successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to download image: ' . $e->getMessage()
            ], 400);
        }
    }
}