<?php

namespace App\Http\Controllers;

use App\Models\Contenu;
use App\Models\Categorie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // N'oublie pas cet import

class ContenuController extends Controller
{
    public function index()
    {
        $publications = Contenu::latest()->paginate(10);
        return view('contenus.index', compact('publications'));
    }

    public function create()
    {
        $categories = Categorie::all();
        return view('contenus.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'contenu' => 'required',
            'categorie_id' => 'nullable|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'media' => 'nullable|file|max:20480', // 20MB max
        ]);

        $data = $request->all();

        // Gestion de l'image
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('images', 'public');
        }

        // Gestion du média (audio/vidéo)
        if ($request->hasFile('media')) {
            $data['media'] = $request->file('media')->store('medias', 'public');
        }

        // Création avec l'utilisateur connecté
        $request->user()->contenus()->create($data);

        return redirect()->route('contenus.index')->with('success', 'Publication créée avec succès.');
    }

    public function show(Contenu $publication)
    {
        return view('contenus.show', compact('publication'));
    }

    public function edit(Contenu $publication)
    {
        $categories = Categorie::all();
        return view('contenus.edit', compact('publication', 'categories'));
    }

    public function update(Request $request, Contenu $publication)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'contenu' => 'required',
            'categorie_id' => 'nullable|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'media' => 'nullable|file|max:20480',
        ]);

        $data = $request->all();

        // Gestion de la nouvelle image
        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image si elle existe
            if ($publication->image) {
                Storage::disk('public')->delete($publication->image);
            }
            $data['image'] = $request->file('image')->store('images', 'public');
        }

        // Gestion du nouveau média
        if ($request->hasFile('media')) {
            if ($publication->media) {
                Storage::disk('public')->delete($publication->media);
            }
            $data['media'] = $request->file('media')->store('medias', 'public');
        }

        $publication->update($data);

        return redirect()->route('contenus.show', $publication->id)
                         ->with('success', 'Publication mise à jour avec succès.');
    }

    public function destroy(Contenu $publication)
    {
        // Supprimer les fichiers physiques avant de supprimer la ligne en BDD
        if ($publication->image) Storage::disk('public')->delete($publication->image);
        if ($publication->media) Storage::disk('public')->delete($publication->media);

        $publication->delete();
        return redirect()->route('contenus.index')->with('success', 'Publication supprimée.');
    }
    
}