<?php

namespace App\Http\Controllers;

use App\Models\Formation;
use Illuminate\Http\Request;

class FormationController extends Controller
{
    // عرض جميع التكوينات
    public function index()
    {
        $formations = Formation::all();
        return view('formations.index', compact('formations'));
    }

    // فورم الإضافة
    public function create()
    {
        return view('formations.create');
    }

    // تخزين التكوين
    public function store(Request $request)
    {
        $request->validate([
            'titre_ar' => 'required',
            'titre_fr' => 'required',
            'description_ar' => 'required',
            'description_fr' => 'required',
        ]);

        Formation::create($request->all());

        return redirect('/formations')->with('success', 'Formation ajoutée');
    }

    // فورم التعديل
    public function edit($id)
    {
        $formation = Formation::findOrFail($id);
        return view('formations.edit', compact('formation'));
    }

    // تحديث التكوين
    public function update(Request $request, $id)
    {
        $formation = Formation::findOrFail($id);

        $request->validate([
            'titre_ar' => 'required',
            'titre_fr' => 'required',
            'description_ar' => 'required',
            'description_fr' => 'required',
        ]);

        $formation->update($request->all());

        return redirect('/formations')->with('success', 'Formation modifiée');
    }

    // حذف التكوين
    public function destroy($id)
    {
        $formation = Formation::findOrFail($id);
        $formation->delete();

        return redirect('/formations')->with('success', 'Formation supprimée');
    }
}