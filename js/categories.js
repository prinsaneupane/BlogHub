const track = document.querySelector('.category-container');

if (track && track.children.length) {
    const arrows = document.querySelector('.category-arrows');
    const [previous, next] = arrows.children;
    let step, last;

    function update() {
        const current = Math.round(track.scrollLeft / step);
        previous.disabled = current <= 0;
        next.disabled = current >= last;
    }

    function layout() {
        step = track.firstElementChild.getBoundingClientRect().width +
            parseFloat(getComputedStyle(track).columnGap);
        last = Math.round((track.scrollWidth - track.clientWidth) / step);
        arrows.hidden = last === 0;
        update();
    }

    previous.onclick = () => track.scrollBy({ left: -step });
    next.onclick = () => track.scrollBy({ left: step });
    track.addEventListener('scroll', update);
    new ResizeObserver(layout).observe(track);
}
