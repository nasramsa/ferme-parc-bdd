
<?php $__env->startSection('title', 'Agenda'); ?>

<?php $__env->startSection('content'); ?>

<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">📅 Agenda</h1>
    <p class="text-gray-500 text-sm mt-1">Visites et ordres de mission planifiés</p>
</div>

<div class="bg-white rounded-2xl shadow p-6">
    <div id="calendrier"></div>
</div>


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


<link href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/6.1.10/index.global.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/6.1.10/index.global.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {

    const evenements = [
        // Visites
        <?php $__currentLoopData = $visites; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $visite): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        {
            title: '🗓️ <?php echo e(addslashes($visite->nom_groupe)); ?>',
            start: '<?php echo e($visite->date->format('Y-m-d')); ?>',
            color: '<?php echo e($visite->statut === "confirmee" ? "#16a34a" : "#f59e0b"); ?>',
            url: '<?php echo e(route("admin.visites.show", $visite->id)); ?>',
            extendedProps: {
                type: 'visite',
                statut: '<?php echo e($visite->statut); ?>',
                personnes: <?php echo e($visite->nombre_personnes); ?>,
            }
        },
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        // Ordres de mission
        <?php $__currentLoopData = $missions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        {
            title: '🚗 <?php echo e(addslashes($mission->destination)); ?>',
            start: '<?php echo e($mission->date_prevue->format('Y-m-d')); ?>',
            color: '#3b82f6',
            url: '<?php echo e(route("admin.missions.show", $mission->id)); ?>',
            extendedProps: {
                type: 'mission',
                responsable: '<?php echo e(addslashes($mission->responsable->name)); ?>',
            }
        },
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ferme-parc-bdd\resources\views/admin/agenda.blade.php ENDPATH**/ ?>