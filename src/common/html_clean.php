<?php
// 에디터 본문에서 스크립트 등을 제거 : 허용한 태그·속성·스타일만 남김
function clean_html($html) {
    if (trim((string) $html) === '') return '';
    $doc = new DOMDocument();
    $prev = libxml_use_internal_errors(true);
    $doc->loadHTML('<?xml encoding="utf-8"?><html><body>' . $html . '</body></html>', LIBXML_PARSEHUGE);
    libxml_clear_errors();
    libxml_use_internal_errors($prev);
    $body = $doc->getElementsByTagName('body')->item(0);
    return $body ? clean_html_nodes($body) : '';
}

function clean_html_nodes($node) {
    $allowed = ['p', 'div', 'span', 'br', 'hr', 'b', 'strong', 'i', 'em', 'u', 's', 'strike', 'sub', 'sup', 'font',
        'a', 'img', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'ul', 'ol', 'li', 'blockquote', 'pre',
        'table', 'thead', 'tbody', 'tr', 'th', 'td'];
    // 안의 글자까지 버리는 태그
    $dropped = ['script', 'style', 'iframe', 'object', 'embed', 'template', 'noscript', 'svg', 'math'];

    $out = '';
    foreach ($node->childNodes as $child) {
        if ($child instanceof DOMText) {
            $out .= htmlspecialchars($child->nodeValue, ENT_NOQUOTES | ENT_SUBSTITUTE, 'UTF-8');
            continue;
        }
        if (!$child instanceof DOMElement) continue;

        $tag = strtolower($child->nodeName);
        if (in_array($tag, $dropped, true)) continue;
        if (!in_array($tag, $allowed, true)) {
            $out .= clean_html_nodes($child); // 그 밖의 태그는 내용만 남김
            continue;
        }

        $attrs = '';
        foreach ($child->attributes as $attr) {
            $name = strtolower($attr->name);
            $value = $attr->value;
            if ($name === 'style') {
                $value = clean_style($value);
                if ($value === '') continue;
            } elseif ($name === 'href' && $tag === 'a') {
                // http, https, mailto, tel, 사이트 안 주소만 허용 (javascript: 등 차단)
                $plain = preg_replace('/[\x00-\x20]+/', '', $value);
                if (preg_match('/^[a-z][a-z0-9+.\-]*:/i', $plain) && !preg_match('/^(https?|mailto|tel):/i', $plain)) continue;
            } elseif ($name === 'src' && $tag === 'img') {
                if (!preg_match('#^(data:image/(png|jpe?g|gif|webp);base64,|https?://)#i', $value)) continue;
            } elseif (!in_array($name, ['alt', 'title', 'target', 'align', 'color', 'face', 'size', 'colspan', 'rowspan'], true)) {
                continue;
            }
            $attrs .= ' ' . $name . '="' . htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '"';
        }

        $void = $tag === 'br' || $tag === 'hr' || $tag === 'img';
        $out .= "<$tag$attrs>" . ($void ? '' : clean_html_nodes($child) . "</$tag>");
    }
    return $out;
}

function clean_style($style) {
    $props = ['text-align', 'text-decoration', 'text-decoration-line', 'font-size', 'font-weight', 'font-style', 'font-family',
        'color', 'background-color', 'line-height', 'width', 'height', 'max-width', 'float', 'margin-left'];
    $kept = [];
    foreach (explode(';', $style) as $rule) {
        $parts = explode(':', $rule, 2);
        if (count($parts) !== 2) continue;
        $prop = strtolower(trim($parts[0]));
        $value = trim($parts[1]);
        if (!in_array($prop, $props, true) || preg_match('/url\s*\(|expression|[\\\\@<>]/i', $value)) continue;
        $kept[] = "$prop: $value";
    }
    return implode('; ', $kept);
}
