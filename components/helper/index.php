<?php

declare(strict_types=1);

namespace Uwuzu\Components;

require_once __DIR__ . '/escape_html.php';
require_once __DIR__ . '/filter_attributes.php';
require_once __DIR__ . '/filter_classes.php';
require_once __DIR__ . '/minify_html.php';

class Helper
{
    use Helper\EscapeHtml;
    use Helper\FilterAttributes;
    use Helper\FilterClasses;
    use Helper\MinifyHtml;
}
