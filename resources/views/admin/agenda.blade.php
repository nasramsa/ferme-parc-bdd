@extends('layouts.admin')
@section('title', 'Agenda')

@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">📅 Agenda</h1>
    <p class="text-gray-500 text-sm mt-1">Visites et ordres de mission planifiés</p>
</div>

<div class="bg-white rounded-2xl shadow p-6">
    <div id="calendrier"></div>
</div>

{{-- Légende --}}
<div class="flex gap-4 mt-4 flex-wrap">
    <div class="flex items-center gap-2 text-sm text-gray-600">
        <span class="w-4 h-4 rounded-full bg-green-500 inline-block"></span>
        Visite confirmée
    </div>
    <div class="flex items-center gap-2 text-sm text-gray-600">
        <span class="w-4 h-4 rounded-full bg-yellow-500 inline-block"></span>
        Visite en attente
    </div>
    <div class="flex items-center gap-2 text-sm text-gray-600">
        <span class="w-4 h-4 rounded-full bg-blue-500 inline-block"></span>
        Ordre de mission
    </div>
</div>

{{-- FullCalendar --}}
<link href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/6.1.10/index.global.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/6.1.10/index.global.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {

    const evenements = [
        // Visites
        @foreach($visites as $visite)
        {
            title: '🗓️ {{ addslashes($visite->nom_groupe) }}',
            start: '{{ $visite->date->format('Y-m-d') }}',
            color: '{{ $visite->statut === "confirmee" ? "#16a34a" : "#f59e0b" }}',
            url: '{{ route("admin.visites.show", $visite->id) }}',
            extendedProps: {
                type: 'visite',
                statut: '{{ $visite->statut }}',
                personnes: {{ $visite->nombre_personnes }},
            }
        },
        @endforeach

        // Ordres de mission
        @foreach($missions as $mission)
        {
            title: '🚗 {{ addslashes($mission->destination) }}',
            start: '{{ $mission->date_prevue->format('Y-m-d') }}',
            color: '#3b82f6',
            url: '{{ route("admin.missions.show", $mission->id) }}',
            extendedProps: {
                type: 'mission',
                responsable: '{{ addslashes($mission->responsable->name) }}',
            }
        },
        @endforeach
    ];

    const calendrier = new FullCalendar.Calendar(document.getElementById('calendrier'), {
        initialView: 'dayGridMonth',
        locale: 'fr',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,listWeek'
        },
        buttonText: {
            today: "Aujourd'hui",
            month: 'Mois',
            list: 'Liste'
        },
        events: evenements,
        eventClick: function(info) {
            if (info.event.url) {
                info.jsEvent.preventDefault();
                window.location.href = info.event.url;
            }
        },
        eventDidMount: function(info) {
            info.el.title =
                info.event.extendedProps.type === 'visite'
                ? `${info.event.title} — ${info.event.extendedProps.personnes} personnes`
                : `${info.event.title} — ${info.event.extendedProps.responsable}`;
        },
        height: 'auto',
        firstDay: 1,
    });

    calendrier.render();
});
</script>

@endsection