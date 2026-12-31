<?php
function action_icon($name) {
    $paths = [
        'folder' => 'M3 5h7l2 3h9v12H3z M3 11h18',
        'edit' => 'M4 20l1-5L17 3l4 4L9 19z M14 6l4 4',
        'eye' => 'M2 12Q12-4 22 12Q12 28 2 12Z M15 12a3 3 0 1 1-6 0 3 3 0 1 1 6 0',
        'file' => 'M5 2h9l5 5v15H5z M14 2v6h5 M9 12h6 M9 16h6',
        'ban' => 'M22 12a10 10 0 1 1-20 0 10 10 0 1 1 20 0 M5 5l14 14',
        'activate' => 'M12 7a4 4 0 1 1-8 0 4 4 0 1 1 8 0 M2 21a6 6 0 0 1 12 0 M15 11l2 2 5-5',
        'trash' => 'M3 6h18 M9 6V3h6v3 M6 6l1 15h10l1-15 M10 10v7 M14 10v7'
    ];
    echo '<svg aria-hidden="true" viewBox="0 0 24 24"><path d="' . $paths[$name] . '"/></svg>';
}
