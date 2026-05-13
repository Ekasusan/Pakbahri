<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;

class WebsiteController extends Controller
{
    public function index()
    {
        $setting = Setting::first();

        return view('website.index', compact('setting'));
    }

    public function store(Request $request)
    {
        Setting::updateOrCreate(

            ['id' => 1],

            [

                'nama_website' => $request->nama_website,
                'email' => $request->email,
                'telepon' => $request->telepon,
                'alamat' => $request->alamat

            ]

        );

        return redirect()->back()
            ->with('success', 'Pengaturan berhasil disimpan');
    }
}