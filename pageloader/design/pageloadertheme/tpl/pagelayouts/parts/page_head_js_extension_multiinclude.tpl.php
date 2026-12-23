<?php
include_once 'extension/pageloader/classes/pageloadersettings.php';
$pageLoaderOptions = erLhcorePageLoaderSettings::get();
?>
<script>
(function (cfg) {
    var current = null;
    var operatorLanguage = <?php
        $operatorLanguage = '';
        try {
            $operatorLanguage = (string)erLhcoreClassModelUserSetting::getSetting('user_language', 'en_EN');
        } catch (Exception $e) {}
        echo json_encode($operatorLanguage, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
    ?>;
    var english = /^en([_-]|$)/i.test(operatorLanguage || document.documentElement.lang || navigator.language || '');
    var labels = english ? {
        close: 'Close', slow: 'The page is taking too long. You can close or reload it.', loading: 'Loading…'
    } : {
        close: 'Chiudi', slow: 'La pagina sta impiegando troppo. Puoi chiudere o ricaricare.', loading: 'Caricamento in corso…'
    };
    if (cfg.message === 'Caricamento in corso…') { cfg.message = labels.loading; }

    var css = '#lhc-pl{position:fixed;inset:0;z-index:2147483647;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:16px;font:16px sans-serif;color:#fff;cursor:wait}'
        + '#lhc-pl button{cursor:pointer;padding:8px 20px;border:0;border-radius:6px;background:#fff;color:#222}'
        + '#lhc-pl button[hidden]{display:none}'
        + '.lhc-pl-spinner{width:56px;height:56px;border-radius:50%;border:6px solid rgba(255,255,255,.3);border-top-color:var(--pl);animation:lhc-pl-spin .9s linear infinite}'
        + '.lhc-pl-dots{display:flex;gap:10px}.lhc-pl-dots i{width:16px;height:16px;border-radius:50%;background:var(--pl);animation:lhc-pl-blink 1s infinite alternate}'
        + '.lhc-pl-dots i:nth-child(2){animation-delay:.2s}.lhc-pl-dots i:nth-child(3){animation-delay:.4s}'
        + '.lhc-pl-bar{width:240px;height:8px;border-radius:4px;overflow:hidden;background:rgba(255,255,255,.3)}'
        + '.lhc-pl-bar i{display:block;width:40%;height:100%;background:var(--pl);animation:lhc-pl-slide 1.2s ease-in-out infinite}'
        + '.lhc-pl-pulse{width:56px;height:56px;border-radius:50%;background:var(--pl);animation:lhc-pl-pulse 1.2s ease-out infinite}'
        + '@keyframes lhc-pl-spin{to{transform:rotate(360deg)}}'
        + '@keyframes lhc-pl-blink{to{opacity:.2}}'
        + '@keyframes lhc-pl-slide{from{transform:translateX(-100%)}to{transform:translateX(250%)}}'
        + '@keyframes lhc-pl-pulse{from{transform:scale(.4);opacity:1}to{transform:scale(1.2);opacity:0}}'
        + '@media print{#lhc-pl{display:none!important}}';

    var style = document.createElement('style');
    style.textContent = css;
    document.head.appendChild(style);

    function block(e) {
        if (!current || current.contains(e.target)) { return; }
        if (e.type === 'keydown' && (e.ctrlKey || e.metaKey || e.key === 'F5' || e.key === 'Tab')) { return; }
        e.preventDefault();
        e.stopImmediatePropagation();
    }
    ['click', 'dblclick', 'auxclick', 'keydown', 'submit'].forEach(function (t) {
        window.addEventListener(t, block, true);
    });

    function hide() {
        if (!current) { return; }
        clearTimeout(current.timer);
        current.remove();
        current = null;
    }

    function show(o, closeAfter) {
        hide();
        var box = document.createElement('div');
        box.id = 'lhc-pl';
        box.style.background = 'rgba(15,23,42,' + (o.opacity / 100) + ')';
        box.style.setProperty('--pl', o.color);

        var anim = document.createElement('div');
        anim.className = 'lhc-pl-' + o.style;
        anim.setAttribute('aria-hidden', 'true');
        anim.innerHTML = (o.style === 'dots') ? '<i></i><i></i><i></i>' : (o.style === 'bar' ? '<i></i>' : '');

        var text = document.createElement('div');
        text.setAttribute('role', 'status');
        text.textContent = o.message;

        var button = document.createElement('button');
        button.type = 'button';
        button.textContent = labels.close;
        button.hidden = closeAfter > 0;
        button.onclick = hide;

        box.appendChild(anim);
        if (o.message) { box.appendChild(text); }
        box.appendChild(button);
        box.timer = setTimeout(function () {
            text.textContent = labels.slow;
            button.hidden = false;
        }, closeAfter * 1000);
        document.documentElement.appendChild(box);
        current = box;
    }

    window.lhcPageLoader = {
        hide: hide,
        preview: function (o) { show(o, 0); clearTimeout(current.timer); }
    };

    if (!cfg.enabled) { return; }
    show(cfg, cfg.close_after);
    var initial = current;

    function ready() {
        var root = document.documentElement;
        if (root.hasAttribute('ng-app') && !(window.angular && window.angular.element(root).injector())) { return false; }
        return !(window.jQuery && window.jQuery.active > 0);
    }

    function finishWhenReady() {
        if (current !== initial) { return; }
        if (ready()) {
            hide();
            return;
        }

        // Keep the overlay only while the app is still booting or AJAX is active.
        var ticks = 0;
        var poll = setInterval(function () {
            ticks++;
            if (ready() || ticks >= 30) {
                clearInterval(poll);
                if (current === initial) { hide(); }
            }
        }, 100);
    }

    // The script may be injected after the load event, especially on cached pages.
    if (document.readyState === 'complete') {
        finishWhenReady();
    } else {
        window.addEventListener('load', finishWhenReady, {once: true});
    }
})(<?php echo json_encode($pageLoaderOptions, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT)?>);
</script>
