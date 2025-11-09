<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $testimonials = Testimonial::all();//ORM atau bisa juga pake query builder
        if (auth()->user()) {
            return view('admin.testimoni', compact('testimonials'));//view: halaman menu di folder menu, data: sesuai tabel di db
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
            'name' => 'required|string|min:2|max:255',
            'message' => 'required|string|max:100',
        ],
        [
            'name.required' => 'Nama wajib diisi.',
            'name.min' => 'Nama minimal 2 karakter.',
            'message.required' => 'Testimoni wajib diisi.',
        ]);

        Testimonial::create([
            'name' => $request->name,
            'message' => $request->message,
        ]);
        return redirect()->route('testimoni.index')->with('success', 'Testimoni created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $testimonial = Testimonial::findOrFail($id);
        return response()->json($testimonial);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Testimonial $testimonial)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Testimonial $testimonial)
    {
        $prevTesti = Testimonial::findOrFail($request->id);

        $request->validate([
            'name' => 'required|string|min:2|max:255',
            'message' => 'required|string|max:100',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'name.min' => 'Nama minimal 2 karakter.',
            'message.required' => 'Testimoni wajib diisi.',
        ]);

        $prevTesti->update([
            'name' => $request->name,
            'message' => $request->message,
        ]);

        return redirect()->route('testimoni.index')->with('success', 'Testimonial has been successfully updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $prevTesti = Testimonial::findOrFail($id);
        $prevTesti->delete();
        return response()->json(['success'=>'Item deleted successfully.']);
        /*
        try {

            $testimonial = Testimonial::findOrFail($id);
            $testimonialName = $testimonial->name;

            $testimonial->delete();

            return response()->json([
                'success' => true,
                'message' => "Testimonial from \"{$testimonialName}\" has been successfully deleted!"
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete testimonial: ' . $e->getMessage()
            ], 500);
        }
        */
    }
}