@extends('layouts.app')
@section('title', 'Réclamations — Administration Khadamati')
@section('content')
    <section class="form-page"><span class="eyebrow">ADMINISTRATION</span><h1>Suivre les <em>réclamations.</em></h1>
        <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Signalement</th><th>Utilisateur</th><th>Lieu</th><th>Statut</th><th>Mettre à jour</th></tr></thead><tbody>
            @foreach ($complaints as $complaint)
                <tr><td><a href="{{ route('complaints.show', $complaint) }}">{{ $complaint->title }}</a><small>{{ ucfirst(str_replace('_', ' ', $complaint->category)) }}</small></td><td>{{ $complaint->user->name }}</td><td>{{ $complaint->city }}, {{ $complaint->region }}</td><td>{{ $complaint->status }}</td><td>
                    <form class="status-form" method="post" action="{{ route('admin.complaints.update', $complaint) }}">@csrf @method('PATCH')
                        <x-select name="status" label="Statut" label-class="sr-only" placeholder="Choisir un statut" :options="['pending' => 'En attente', 'in_progress' => 'En cours', 'resolved' => 'Résolue', 'rejected' => 'Rejetée']" :value="$complaint->status" :required="true" />
                        <button class="btn btn-outline">Enregistrer</button>
                    </form>
                </td></tr>
            @endforeach
        </tbody></table></div>{{ $complaints->links() }}
    </section>
@endsection
