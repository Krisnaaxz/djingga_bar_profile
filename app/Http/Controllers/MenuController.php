<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $menus = Menu::all();//ORM atau bisa juga pake query builder
        // if role = admin return view admin.menu.index
        // dd($menus); // debugging data
        if (auth()->user()) {
            return view('admin.menu', compact('menus'));
        }
        else{
            return view('menu.index', compact('menus'));//view: halaman menu di folder menu, data: sesuai tabel di db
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
            'name' => 'required|string|min:4|max:255',
            'description' => 'required|string',
            'category' => 'required|string',
            'price' => 'required|numeric|min:1',
            'image' => 'required|image|max:2048', // Maksimum ukuran file 2MB
        ],
        [
            'name.required' => 'Nama menu wajib diisi.',
            'name.min' => 'Nama menu minimal 4 karakter.',
            'description.required' => 'Deskripsi menu wajib diisi.',
            'category.required' => 'Kategori menu wajib diisi.',
            'price.required' => 'Harga menu wajib diisi.',
            'price.numeric' => 'Harga menu harus berupa angka.',
            'price.min' => 'Harga menu minimal 1.',
            'image.required' => 'Gambar menu wajib diisi.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.max' => 'Ukuran gambar maksimal 2MB.',
        ]);
        //simpan image
        $image = $request->file('image');
        $imageName = time() . '_' . $image->getClientOriginalName();
        $path = $image->storeAs('menuImages', $imageName, 'public');

        //simpan data ke database
        Menu::create([
            'name' => $request->name,
            'description' => $request->description,
            'category' => $request->category,
            'price' => $request->price,
            'image' => $path,
        ]);
        return redirect()->route('menu.index')->with('success', 'Menu item created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $menu = Menu::findOrFail($id);//cari data menu berdasarkan id jika tidak ada maka error 404
        return response()->json($menu);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Menu $menu)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Menu $menu)
    {
        // dd($request->all()); // debugging data
        $prevMenu = Menu::findOrFail($request->id);

        $request->validate([
            'name' => 'required|string|min:4|max:255',
            'description' => 'required|string',
            'category' => 'required|string',
            'price' => 'required|numeric|min:1',
            'image' => 'nullable|image|max:2048', // Ubah dari 'required' ke 'nullable'
        ],
        [
            'name.required' => 'Nama menu wajib diisi.',
            'name.min' => 'Nama menu minimal 4 karakter.',
            'description.required' => 'Deskripsi menu wajib diisi.',
            'category.required' => 'Kategori menu wajib diisi.',
            'price.required' => 'Harga menu wajib diisi.',
            'price.numeric' => 'Harga menu harus berupa angka.',
            'price.min' => 'Harga menu minimal 1.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        // Hanya update image jika ada file baru yang diupload
        if ($request->hasFile('image')) {
            // Hapus image lama jika ada
            if (Storage::disk('public')->exists($prevMenu->image)) {
                Storage::disk('public')->delete($prevMenu->image);
            }

            // Simpan image baru
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $path = $image->storeAs('menuImages', $imageName, 'public');

            // Update data dengan image baru
            $prevMenu->update([
                'name' => $request->name,
                'description' => $request->description,
                'category' => $request->category,
                'price' => $request->price,
                'image' => $path,
            ]);
        } else {
            // Update data tanpa mengubah image
            $prevMenu->update([
                'name' => $request->name,
                'description' => $request->description,
                'category' => $request->category,
                'price' => $request->price,
                // image tidak diupdate
            ]);
        }

        return redirect()->route('menu.index')->with('success', 'Menu item updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $prevMenu = Menu::findOrFail($id);
        //hapus image lama
        if(Storage::disk('public')->exists($prevMenu->image)){
            Storage::disk('public')->delete($prevMenu->image);
        }
        $prevMenu->delete();
        return response()->json(['success'=>'Item deleted successfully.']);
    }

    // Toggle signature status
    public function toggleSignature(Request $request, $id)
{
        try {
            $menu = Menu::findOrFail($id);
            $menu->isSignature = $request->isSignature;
            $menu->save();

            return response()->json([
                'success' => true,
                'message' => 'Signature menu status updated successfully',
                'isSignature' => $menu->isSignature
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update signature menu status: ' . $e->getMessage()
            ], 500);
        }
    }

}