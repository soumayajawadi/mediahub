@extends('layouts.app')

@section('titre', 'Liste des publications')

@section('contenu')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h1>Contenus multimédias</h1>
        <a href="{{ route('contenus.create') }}" style="padding: 10px 15px; background-color: #007bff; color: white; text-decoration: none; border-radius: 5px;">+ Ajouter une publication</a>
    </div>

    @if(session('success'))
        <div style="background-color: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
            {{ session('success') }}
        </div>
    @endif

    <div style="display: flex; flex-wrap: wrap; gap: 20px;">
        @forelse($publications as $publication)
            <div style="border: 1px solid #ddd; padding: 15px; width: 300px; border-radius: 8px; background: white; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                <h2 style="margin-top: 0; font-size: 1.2em;">
                    <a href="{{ route('contenus.show', $publication) }}" style="text-decoration: none; color: #333;">{{ $publication->titre }}</a>
                </h2>
                
                {{-- AFFICHAGE DE L'IMAGE --}}
                @if($publication->image)
                    <img src="{{ asset('storage/' . $publication->image) }}" alt="{{ $publication->titre }}" style="width: 100%; height: 180px; object-fit: cover; border-radius: 5px; margin-bottom: 10px;">
                @else
                    <div style="width: 100%; height: 180px; background: #eee; border-radius: 5px; margin-bottom: 10px; display: flex; align-items: center; justify-content: center; color: #999;">
                        Pas d'image
                    </div>
                @endif

                <p style="color: #666; font-size: 0.85em; margin-bottom: 10px;">
                    Catégorie: <strong>{{ $publication->categorie?->nom ?? 'Aucune' }}</strong><br>
                    Auteur: <strong>{{ $publication->auteur?->name ?? 'Inconnu' }}</strong>
                </p>
                
                <p style="font-size: 0.9em; line-height: 1.4;">{{ Str::limit($publication->contenu, 100) }}</p>
                
                <a href="{{ route('contenus.show', $publication) }}" style="display: inline-block; margin-top: 10px; color: #007bff; text-decoration: none; font-weight: bold;">Lire la suite &rarr;</a>
            </div>
        @empty
            <p>Aucune publication pour le moment. Cliquez sur "+ Ajouter une publication" pour commencer.</p>
        @endforelse
    </div>

    <div style="margin-top: 30px;">
        {{ $publications->links() }} {{-- Pour la pagination --}}
    </div>
@endsection