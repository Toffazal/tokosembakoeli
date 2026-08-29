<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Website;
use Illuminate\Support\Facades\Auth;

class WebsiteController extends Controller
{
    public function index()
    {
        return view('admin.website', [
            'title' => 'Pengaturan',
            'active' => 'Website',
            'user' => Auth::user(),
            'website' => Website::first(),
        ]);
    }



    public function update(Request $request)
    {
        $website = Website::firstOrFail();

        $validated = $request->validate([
            'nama'            => 'required|string|max:255',
            'deskripsi'       => 'required|string',
            'keyword'         => 'required|string',
            'alamat'          => 'required|string',
            'api'             => 'nullable|string|max:255',
            'jadwal_training' => 'nullable|string|max:10',
            'icon'            => 'nullable|image|mimes:jpeg,png,jpg,ico,webp|max:1024',
            'logo'            => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('icon')) {
            if ($website->icon && file_exists(public_path('img/' . $website->icon))) {
                unlink(public_path('img/' . $website->icon));
            }

            $iconName = 'icon.' . $request->icon->extension();
            $request->icon->move(public_path('img'), $iconName);
            $validated['icon'] = $iconName;
        } else {
            $validated['icon'] = $website->icon;
        }

        if ($request->hasFile('logo')) {
            if ($website->logo && file_exists(public_path('img/' . $website->logo))) {
                unlink(public_path('img/' . $website->logo));
            }

            $logoName = 'logo.' . $request->logo->extension();
            $request->logo->move(public_path('img'), $logoName);
            $validated['logo'] = $logoName;
        } else {
            $validated['logo'] = $website->logo;
        }

        $website->update($validated);

        return redirect()->route('admin.website')
            ->with('success', 'Pengaturan website berhasil diperbarui.');
    }
}
