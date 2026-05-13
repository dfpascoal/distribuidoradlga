<?php
namespace App\Http\Controllers;

use App\Models\Distributor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DistributorController extends Controller
{
    public function index()
    {
        $distributor = Distributor::first();
        return view('distributor.index', compact('distributor'));
    }

    public function edit()
    {
        $distributor = Distributor::firstOrNew([]);
        return view('distributor.edit', compact('distributor'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'logo'  => 'nullable|image|max:2048',
        ]);

        $distributor = Distributor::firstOrNew([]);
        $data = $request->except('logo');

        if ($request->hasFile('logo')) {
            if ($distributor->logo) {
                Storage::disk('public')->delete($distributor->logo);
            }
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $distributor->fill($data)->save();

        return redirect()->route('distributor.index')
            ->with('success', 'Dados da distribuidora atualizados!');
    }
}
