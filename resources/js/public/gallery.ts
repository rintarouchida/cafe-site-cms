/**
 * ギャラリーの拡大表示。閉じる操作(Esc)と、閉じた後のフォーカスの戻りは
 * ブラウザー標準の <dialog> に任せる。スクリプトが動かなくても、リンク先で大きな画像を見られる。
 */
const dialog = document.querySelector<HTMLDialogElement>('[data-lightbox]');
const links = [
    ...document.querySelectorAll<HTMLAnchorElement>('[data-lightbox-link]'),
];

if (dialog && links.length) {
    const image = dialog.querySelector('img')!;
    const caption = dialog.querySelector('[data-caption]')!;
    let current = 0;

    const show = (index: number) => {
        current = (index + links.length) % links.length;
        const link = links[current];
        image.src = link.href;
        image.alt = link.querySelector('img')?.alt ?? '';
        caption.textContent = link.dataset.captionText ?? '';
    };

    links.forEach((link, index) =>
        link.addEventListener('click', (event) => {
            if (event.metaKey || event.ctrlKey || event.shiftKey) {
                return;
            }

            event.preventDefault();
            show(index);
            dialog.showModal();
        }),
    );

    dialog
        .querySelector('[data-prev]')
        ?.addEventListener('click', () => show(current - 1));
    dialog
        .querySelector('[data-next]')
        ?.addEventListener('click', () => show(current + 1));
    dialog
        .querySelector('[data-close]')
        ?.addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            dialog.close();
        }
    });
    dialog.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowLeft') {
            show(current - 1);
        }

        if (event.key === 'ArrowRight') {
            show(current + 1);
        }
    });
}
