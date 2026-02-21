<?php

namespace App\Http\Controllers;

use App\Models\CategoryItem;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class CategoryItemController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['data_category'] = CategoryItem::all();
        return view('category.index',$data);
    }

    public function singleView($id)
{
    $data['kategori'] = CategoryItem::with('masterItems')->findOrFail($id);
    return view('category.single.data', $data);
}

    public function printPdF($id)
    {
        $kategori = CategoryItem::with('masterItems')->findOrFail($id);
        $pdf      = Pdf::loadView('kategori.pdf', compact('kategori'));
        return $pdf->download('kategori-' . $kategori->kode. '.pdf');
    }

    public function formView()
    {
        return view('category.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|string|max:100|unique:categories_item,kode',
            'name' => 'required|string|max:255',
        ]);

        $data = new CategoryItem();
        $data->kode = $request->kode;
        $data->name = $request->name;
        $data->save();

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil ditambahkan');
    }
    public function delete($id)
    {
        CategoryItem::findOrFail($id)->delete();
        return redirect('categories-item')->with('success', 'Kategori berhasil dihapus');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('category.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    // public function store(Request $request)
    // {
    //     //
    // }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\CategoryItem  $categoryItem
     * @return \Illuminate\Http\Response
     */
    public function show(CategoryItem $categoryItem)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\CategoryItem  $categoryItem
     * @return \Illuminate\Http\Response
     */
    public function edit(CategoryItem $categoryItem)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\CategoryItem  $categoryItem
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, CategoryItem $categoryItem)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\CategoryItem  $categoryItem
     * @return \Illuminate\Http\Response
     */
    public function destroy(CategoryItem $categoryItem)
    {
        //
    }
}
