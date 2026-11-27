@extends('layouts.app')

@section('titre', $publication->titre)

@section('contenu')
    <div style="max-width: 800px; margin: 0 auto;">
        
        <h1 style="margin-bottom: 10px;">{{ $publication->titre }}</h1>
        
        <p style="color: #555; margin-bottom: 20px;">
            <strong>Catégorie:</strong> {{ $publication->categorie?->nom ?? 'Aucune catégorie' }} | 
            <strong>Auteur:</strong> {{ $publication->auteur?->name ?? 'Auteur inconnu' }}
        </p>
        
        {{-- AFFICHAGE DE L'IMAGE --}}
        @if($publication->image)
            <div style="margin-bottom: 20px; text-align: center;">
                <img src="{{ asset('storage/' . $publication->image) }}" alt="{{ $publication->titre }}" style="max-width: 100%; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
            </div>
        @endif

        {{-- AFFICHAGE DU MEDIA (Audio/Vidéo) --}}
        @if($publication->media)
            <div style="margin-bottom: 20px; padding: 15px; background: #f9f9f9; border-radius: 8px;">
                <h3 style="margin-top: 0;">Média attaché :</h3>
                @if(Str::contains($publication->media, ['.mp4', '.webm', '.ogg']))
                    <video controls style="max-width: 100%; border-radius: 5px;">
                        <source src="{{ asset('storage/' . $publication->media) }}" type="video/mp4">
                        Votre navigateur ne supporte pas la vidéo.
                    </video>
                @elseif(Str::contains($publication->media, ['.mp3', '.wav']))
                    <audio controls style="width: 100%;">
                        <source src="{{ asset('storage/' . $publication->media) }}" type="audio/mpeg">
                        Votre navigateur ne supporte pas l'audio.
                    </audio>
                @else
                    <a href="{{ asset('storage/' . $publication->media) }}" target="_blank" style="color: #007bff;">Télécharger le fichier média</a>
                @endif
            </div>
        @endif
        
        {{-- CONTENU TEXTUEL --}}
        <div style="background: white; padding: 25px; border-radius: 8px; margin-bottom: 30px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); line-height: 1.6;">
            {!! nl2br(e($publication->contenu)) !!} 
            {{-- nl2br permet de garder les sauts de ligne tapés dans le textarea --}}
        </div>

        {{-- BOUTONS MODIFIER / SUPPRIMER --}}
        <div style="margin-bottom: 30px; padding: 15px; background: #f4f4f4; border-radius: 8px;">
            <a href="{{ route('contenus.edit', ['publication' => $publication->id]) }}" style="color: #007bff; text-decoration: none; font-weight: bold; margin-right: 20px;">✏️ Modifier cette publication</a>
            
            <form action="{{ route('contenus.destroy', ['publication' => $publication->id]) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette publication ?')" style="color: #dc3545; background:none; border:none; cursor:pointer; font-weight: bold; font-size: 1em; text-decoration: underline;">
                    🗑️ Supprimer
                </button>
            </form>
        </div>

        {{-- SECTION COMMENTAIRES --}}
        <h3 style="border-bottom: 2px solid #eee; padding-bottom: 10px;">Commentaires ({{ $publication->commentaires->count() }})</h3>
        
        @forelse ($publication->commentaires as $commentaire)
            <div style="border-bottom: 1px solid #eee; padding: 15px 0;">
                <strong style="color: #333;">{{ $commentaire->auteur?->name ?? 'Anonyme' }}</strong>
                <span style="color: #999; font-size: 0.8em; margin-left: 10px;">{{ $commentaire->created_at->diffForHumans() }}</span>
                <p style="margin-top: 5px; color: #555;">{{ $commentaire->contenu }}</p>
            </div>
        @empty
            <p style="color: #777; font-style: italic;">Aucun commentaire pour le moment.</p>
        @endforelse

    </div>
@endsection