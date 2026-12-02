(function () {
    var KEY = 'cookie_notice_ok';
    var box = document.getElementById('cookie-notice');
    var btn = document.getElementById('cookie-ok');
    if (!box || !btn) return;
    var seen = false;
    try { seen = localStorage.getItem(KEY) === '1'; } catch (e) {}
    if (!seen) box.hidden = false;
    btn.addEventListener('click', function () {
        try { localStorage.setItem(KEY, '1'); } catch (e) {}
        box.hidden = true;
    });
})();