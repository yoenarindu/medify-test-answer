<?php

namespace App\Http\Controllers;
use App\Models\Category;
use Barryvdh\DomPDF\Facade\Pdf;

use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Category::query();

        if ($request->filled('q_nama')){
            $query->where('nama', 'like', '%' . $request->q_nama . '%');
        }
        if ($request->filled('q_kode')){
            $query->where('kode', $request->q_kode);
        }
        $data['categories'] = $query->get();
        return view('master_items.categories.index', $data);
    }

    public function form($id = 0)
    {
        if ($id == 0){
            $data['category'] = new Category();
        } else {
            $data['category'] = Category::findOrFail($id);
        }
        return view('master_items.categories.form', $data);
    }

    public function save(Request $request, $id = 0)
    {
        $validated = $request->validate([
            'kode' => 'required|unique:categories,kode,' . $id,
            'nama' => 'required|string|max:255',
        ]);

        if ($id == 0){
            $category = new Category();
        } else {
            $category = Category::findOrFail($id);
        }

        $category->kode = $validated['kode'];
        $category->nama = $validated['nama'];
        $category->save();

        return redirect()->route('master_items.categories.index')->with('success', 'Category saved successfully.');
    }

    public function show($id)
    {
        $data['category'] = Category::with('items')->findOrFail($id);
        return view('master_items.categories.show', $data);
    }

    public function delete($id)
    {
        Category::find($id)->delete();
        return redirect()->route('master_items.categories.index')->with('success', 'Category deleted successfully.');
    }

    public function printPdf($id){
        $category = Category::with('items')->find($id);
        $pdf = Pdf::loadView('master_items.categories.print_pdf', compact('category'));
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->stream('laporan-kategori-'.$category->kode.'.pdf');

}
}
