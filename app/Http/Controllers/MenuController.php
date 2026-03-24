<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;

class MenuController extends Controller
{
    public function index(){
        $menu = Menu::all();
        return view('home', compact('menu'));
    }

    public function admin(){
        if(!session('login')){
            return redirect('/login');
        }

        $menu = Menu::all();
        return view('admin.dashboard', compact('menu'));
    }

    public function store(Request $request){

        $namaFile = null;

        if($request->hasFile('gambar')){
            $file = $request->file('gambar');
            $namaFile = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('images'), $namaFile);
        }

        Menu::create([
            'nama' => $request->nama,
            'kategori' => $request->kategori,
            'harga' => $request->harga,
            'gambar' => $namaFile
        ]);

        return redirect('/admin');
    }

    public function edit($id){
        $menu = Menu::findOrFail($id);
        return view('admin.edit', compact('menu'));
    }

    public function update(Request $request, $id){
        $menu = Menu::findOrFail($id);

        if($request->hasFile('gambar')){
            $file = $request->file('gambar');
            $namaFile = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('images'), $namaFile);

            if($menu->gambar && file_exists(public_path('images/'.$menu->gambar))){
                unlink(public_path('images/'.$menu->gambar));
            }

            $menu->gambar = $namaFile;
        }

        $menu->nama = $request->nama;
        $menu->kategori = $request->kategori;
        $menu->harga = $request->harga;
        $menu->save();

        return redirect('/admin');
    }

    public function delete($id){
        $menu = Menu::findOrFail($id);
        $menu->delete();

        return redirect('/admin');
    }
}