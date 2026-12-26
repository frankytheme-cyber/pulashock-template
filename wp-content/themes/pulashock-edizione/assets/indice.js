(() => {
    const title = document.querySelector('.reading .entry-content > #indice');
    const list = title?.nextElementSibling;
    if (!list?.matches('ul,ol')) return;
    const links = [...list.querySelectorAll('a[href^="#"]')];
    const sections = links.map(link => document.getElementById(link.hash.slice(1)));
    if (!sections.length || sections.some(section => !section)) return;

    const content = title.parentElement;
    const sidebar = content.parentElement.querySelector('.article-sidebar');
    const marker = document.createComment('indice');
    title.before(marker);
    const nav = document.createElement('nav');
    nav.className = 'reading-guide';
    nav.setAttribute('aria-labelledby', title.id);
    const desktop = matchMedia('(min-width: 1030px)');
    let frame;
    function highlight() {
        frame = null;
        const top = window.innerHeight * .25;
        let active = -1;
        sections.forEach((section, i) => {
            if (section.getBoundingClientRect().top <= top) active = i;
        });
        links.forEach((link, i) => {
            if (i === active) link.setAttribute('aria-current', 'location');
            else link.removeAttribute('aria-current');
        });
    }
    function onScroll() {
        if (!frame) frame = requestAnimationFrame(highlight);
    }
    function layout() {
        if (desktop.matches) {
            nav.append(title, list);
            if (sidebar) sidebar.prepend(nav);
            else content.before(nav);
            window.addEventListener('scroll', onScroll, {passive: true});
            highlight();
        } else {
            window.removeEventListener('scroll', onScroll);
            cancelAnimationFrame(frame);
            frame = null;
            marker.after(title, list);
            nav.remove();
            links.forEach(link => link.removeAttribute('aria-current'));
        }
    }
    desktop.addEventListener('change', layout);
    layout();
})();
