<?php
// Rendering helpers (view layer)

function render_doctype_head(string $title): void {
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8" />';
    echo '<meta name="viewport" content="width=device-width,initial-scale=1" />';
    echo '<title>' . htmlspecialchars($title) . '</title>';
    echo '<link rel="stylesheet" href="assets/css/lab.css?v=' . LAB_VERSION . '" />';
    echo '</head><body>';
}

function render_page_header(string $heading, string $subtitle = ''): void {
    echo '<header class="sub-header"><h1><span class="accent">' . htmlspecialchars($heading) . '</span> SSRF</h1>';
    if ($subtitle) echo '<p class="desc">' . htmlspecialchars($subtitle) . '</p>';
    echo '</header><main class="container section">';
}

function render_footer(string $note = ''): void {
    $note = $note ?: 'Educational demo. Harden production: egress filtering, allowlists, metadata isolation.';
    echo '</main><footer class="footer"><p class="note">' . htmlspecialchars($note) . '</p></footer></body></html>';
}

function render_panel_start(string $title): void {
    echo '<section class="panel"><h2>' . htmlspecialchars($title) . '</h2>';
}

function render_panel_end(): void { echo '</section>'; }

function render_form(string $action, string $label, string $fieldName, string $default, string $submitText, string $backLink = 'index.php'): void {
    echo '<form method="post" action="' . htmlspecialchars($action) . '">';
    echo '<label class="label" for="' . htmlspecialchars($fieldName) . '">' . htmlspecialchars($label) . '</label>';
    echo '<input class="input" id="' . htmlspecialchars($fieldName) . '" name="' . htmlspecialchars($fieldName) . '" type="text" value="' . htmlspecialchars($default) . '" />';
    echo '<div style="margin-top:12px; display:flex; gap:10px;">';
    echo '<button class="btn" name="read" value="1" type="submit">' . htmlspecialchars($submitText) . '</button>';
    echo '<a class="btn secondary" href="' . htmlspecialchars($backLink) . '">Back</a>';
    echo '</div></form>';
}

function render_output(string $data, bool $success = true): void {
    $class = $success ? 'good' : 'bad';
    echo '<div class="output mono">' . htmlspecialchars($data) . '</div>';
}

function render_note(string $text, bool $success = false): void {
    $class = $success ? 'good' : 'bad';
    echo '<p class="note ' . $class . '">' . htmlspecialchars($text) . '</p>';
}
?>