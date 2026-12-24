const $ = (selector, root = document) => root.querySelector(selector);
const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];

$$('[data-toggle]').forEach((button) => button.addEventListener('click', () => $(button.dataset.toggle)?.classList.toggle('open')));

const header = $('[data-header]');
if (header) {
    const onScroll = () => header.classList.toggle('solid', window.scrollY > 40);
    addEventListener('scroll', onScroll, { passive: true });
    onScroll();
}

$$('[data-autosubmit]').forEach((el) => el.addEventListener('change', () => el.form.submit()));
$$('form[data-confirm]').forEach((form) => form.addEventListener('submit', (e) => confirm(form.dataset.confirm) || e.preventDefault()));

// YouTube loads only after a click, which keeps pages fast.
$$('[data-youtube]').forEach((button) => button.addEventListener('click', () => {
    const frame = document.createElement('iframe');
    frame.src = `https://www.youtube-nocookie.com/embed/${button.dataset.youtube}?autoplay=1`;
    frame.allow = 'autoplay; encrypted-media; picture-in-picture';
    frame.allowFullscreen = true;
    frame.title = button.getAttribute('aria-label');
    button.replaceWith(frame);
}));

// Full-screen image preview
const box = $('[data-lightbox]');
const links = $$('[data-zoom]');
if (box && links.length) {
    let index = 0;
    const show = (i) => {
        index = (i + links.length) % links.length;
        $('img', box).src = links[index].href;
        $('img', box).alt = links[index].dataset.caption || '';
        $('figcaption', box).textContent = links[index].dataset.caption || '';
        box.hidden = false;
        document.body.style.overflow = 'hidden';
    };
    const close = () => { box.hidden = true; document.body.style.overflow = ''; };
    links.forEach((link, i) => link.addEventListener('click', (e) => { e.preventDefault(); show(i); }));
    $('[data-close]', box).addEventListener('click', close);
    $('[data-prev]', box).addEventListener('click', () => show(index - 1));
    $('[data-next]', box).addEventListener('click', () => show(index + 1));
    addEventListener('keydown', (e) => {
        if (box.hidden) return;
        if (e.key === 'Escape') close();
        if (e.key === 'ArrowLeft') show(index - 1);
        if (e.key === 'ArrowRight') show(index + 1);
    });
}

// Drag and drop upload with preview
$$('[data-dropzone]').forEach((zone) => {
    const input = $('input[type=file]', zone);
    const previews = $('.previews', zone);
    const render = () => {
        previews.replaceChildren(...[...input.files].map((file) => {
            if (!file.type.startsWith('image/')) return Object.assign(document.createElement('span'), { textContent: file.name });
            return Object.assign(document.createElement('img'), { src: URL.createObjectURL(file), alt: file.name });
        }));
    };
    input.addEventListener('change', render);
    ['dragenter', 'dragover'].forEach((type) => zone.addEventListener(type, (e) => { e.preventDefault(); zone.classList.add('over'); }));
    ['dragleave', 'drop'].forEach((type) => zone.addEventListener(type, (e) => { e.preventDefault(); zone.classList.remove('over'); }));
    zone.addEventListener('drop', (e) => {
        const data = new DataTransfer();
        [...e.dataTransfer.files].slice(0, input.multiple ? 20 : 1).forEach((file) => data.items.add(file));
        input.files = data.files;
        render();
    });
});

// Drag to reorder
$$('[data-sortable]').forEach((list) => {
    let dragged = null;
    list.addEventListener('dragstart', (e) => { dragged = e.target.closest('[draggable=true]'); });
    list.addEventListener('dragover', (e) => {
        const target = e.target.closest('[draggable=true]');
        if (!dragged || !target || target === dragged) return;
        e.preventDefault();
        const children = [...list.children];
        target[children.indexOf(dragged) < children.indexOf(target) ? 'after' : 'before'](dragged);
    });
    list.addEventListener('dragend', () => {
        dragged = null;
        if (!list.dataset.sortable) return;
        fetch(list.dataset.sortable, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': $('meta[name=csrf-token]').content },
            body: JSON.stringify({ ids: $$('[data-id]', list).map((row) => row.dataset.id), offset: list.dataset.offset }),
        }).then((r) => { if (!r.ok) alert('The new order could not be saved. Reload and try again.'); });
    });
});
