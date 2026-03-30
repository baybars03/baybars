<div class="max-w-5xl mx-auto">
    <div class="flex items-center justify-between mb-4">
        <div>
            <a href="/randevular" class="text-sm text-gray-500 hover:text-gray-700">&larr; Randevulara Don</a>
            <h1 class="text-xl font-bold text-gray-900 mt-1">Video Gorusme</h1>
            <p class="text-sm text-gray-500">
                <?= \App\Core\View::e($appointment['student_name'] ?? '') ?> &mdash; <?= \App\Core\View::e($appointment['coach_name'] ?? '') ?>
            </p>
        </div>
        <span class="badge-success">Aktif</span>
    </div>

    <div id="jitsi-container" class="rounded-xl overflow-hidden shadow-lg" style="height: 600px;"></div>
</div>

<script src="https://meet.jit.si/external_api.js"></script>
<script>
    const config = <?= json_encode($jitsi_config) ?>;
    const api = new JitsiMeetExternalAPI(config.domain, {
        roomName: config.roomName,
        parentNode: document.querySelector('#jitsi-container'),
        userInfo: config.userInfo,
        configOverwrite: config.configOverwrite,
        interfaceConfigOverwrite: config.interfaceConfigOverwrite,
        width: '100%',
        height: 600
    });
</script>
