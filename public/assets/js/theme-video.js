(function () {
    var box = document.getElementById('bg-video');
    if (!box) return;
    var KEY = 'bg_video_off';
    var btn = document.getElementById('bg-toggle');
    var reduce = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
    var saver = navigator.connection && navigator.connection.saveData;
    var small = window.matchMedia && matchMedia('(max-width: 699px)').matches;
    var video = null;

    function isOff() { try { return localStorage.getItem(KEY) === '1'; } catch (e) { return false; } }
    function setOff(v) {
        try { if (v) localStorage.setItem(KEY, '1'); else localStorage.removeItem(KEY); } catch (e) {}
    }
    function label() {
        if (btn) btn.textContent = (video && !video.paused) ? '⏸ Vidéo' : '▶ Vidéo';
    }
    function start() {
        if (!video) {
            video = document.createElement('video');
            video.muted = true;
            video.loop = true;
            video.playsInline = true;
            video.setAttribute('muted', '');
            video.setAttribute('playsinline', '');
            video.setAttribute('aria-hidden', 'true');
            video.tabIndex = -1;
            video.src = box.getAttribute('data-video');
            video.addEventListener('playing', label);
            video.addEventListener('pause', label);
            box.appendChild(video);
        }
        var p = video.play();
        if (p && p.catch) p.catch(function () {});
        label();
    }
    function stop() { if (video) video.pause(); label(); }

    if (btn) {
        btn.hidden = false;
        btn.addEventListener('click', function () {
            if (video && !video.paused) { setOff(true); stop(); }
            else { setOff(false); start(); }
        });
    }
    if (!reduce && !saver && !small && !isOff()) start(); else label();
})();