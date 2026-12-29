<?php
// The old plain-text handler trimmed leading NUL bytes, so legacy stories cannot start with this marker.
const RICH_STORY = "\0BlogHub:1:";

function clean_story_html($html) {
    require_once __DIR__ . '/../vendor/htmlpurifier/library/HTMLPurifier.auto.php';
    $config = HTMLPurifier_Config::createDefault();
    $config->set('Cache.DefinitionImpl', null);
    $config->set('HTML.TidyLevel', 'none');
    $config->set(
        'HTML.Allowed',
        'p[class],h2[class],h3[class],strong,em,u,s,ol,ul,li[class],blockquote[class],br,a[href]'
    );
    $classes = ['ql-align-center', 'ql-align-right', 'ql-align-justify'];
    for ($i = 1; $i <= 8; $i++) {
        $classes[] = 'ql-indent-' . $i;
    }
    $config->set('Attr.AllowedClasses', $classes);
    $config->set('URI.AllowedSchemes', ['http' => true, 'https' => true]);
    $purifier = new HTMLPurifier($config);
    $clean = $purifier->purify($html);

    // Purifier can also allow relative paths. Keep only absolute HTTP(S) destinations.
    if (!str_contains($clean, '<a')) {
        return $clean;
    }
    $doc = new DOMDocument();
    $doc->loadHTML(
        '<meta charset="utf-8"><body>' . $clean . '</body>',
        LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING
    );
    foreach ($doc->getElementsByTagName('a') as $link) {
        $url = $link->getAttribute('href');
        if (
            !filter_var($url, FILTER_VALIDATE_URL)
            || !in_array(strtolower(parse_url($url, PHP_URL_SCHEME) ?? ''), ['http', 'https'], true)
        ) {
            $link->removeAttribute('href');
            continue;
        }
        $link->setAttribute('target', '_blank');
        $link->setAttribute('rel', 'noopener noreferrer');
    }
    $result = '';
    foreach ($doc->getElementsByTagName('body')->item(0)->childNodes as $child) {
        $result .= $doc->saveHTML($child);
    }
    return $result;
}

// Preserve Unicode inside the existing latin1 TEXT column.
function encoded_story($html) {
    return RICH_STORY . mb_encode_numericentity($html, [128, 0x10FFFF, 0, 0x1FFFFF], 'UTF-8');
}

function story_html($stored) {
    if (str_starts_with($stored, RICH_STORY)) {
        return clean_story_html(substr($stored, strlen(RICH_STORY)));
    }
    return htmlspecialchars($stored);
}
