<?php
// Usage: wpx eval-file fetch-fonts.php <manifest.json>
// Manifest: [{"family":"cairo","file":"Cairo[slnt,wght].ttf"}, ...]
// Downloads https://github.com/google/fonts/raw/main/ofl/<family>/<file> with WordPress'
// HTTP transport (download_url) and moves it into tools/fonts-lab/<family>/<file>.
// Prints one JSON object per line: {family,file,ok,bytes,sig,url,error}
$manifest = isset($args[0]) ? $args[0] : '';
if (!$manifest || !file_exists($manifest)) { echo json_encode(array('fatal' => 'manifest not found: ' . $manifest)) . "\n"; return; }
$items = json_decode(file_get_contents($manifest), true);
if (!is_array($items)) { echo json_encode(array('fatal' => 'manifest is not valid JSON')) . "\n"; return; }
$base = 'D:/local-sites/store-demo-1/tools/fonts-lab/';
foreach ($items as $it) {
    $family = preg_replace('/[^a-z0-9]/', '', strtolower($it['family']));
    $file = $it['file'];
    $url = 'https://github.com/google/fonts/raw/main/ofl/' . $family . '/' . rawurlencode($file);
    $row = array('family' => $family, 'file' => $file, 'ok' => false, 'bytes' => 0, 'sig' => '', 'url' => $url, 'error' => '');
    $tmp = download_url($url, 120);
    if (is_wp_error($tmp)) {
        $row['error'] = $tmp->get_error_code() . ': ' . $tmp->get_error_message();
        echo json_encode($row, JSON_UNESCAPED_SLASHES) . "\n";
        continue;
    }
    $dir = $base . $family;
    if (!is_dir($dir)) { wp_mkdir_p($dir); }
    $dest = $dir . '/' . $file;
    if (file_exists($dest)) { @unlink($dest); }
    if (!@rename($tmp, $dest)) {
        if (!@copy($tmp, $dest)) { $row['error'] = 'could not move temp file to ' . $dest; @unlink($tmp); echo json_encode($row, JSON_UNESCAPED_SLASHES) . "\n"; continue; }
        @unlink($tmp);
    }
    $row['bytes'] = filesize($dest);
    $fh = fopen($dest, 'rb'); $head = fread($fh, 4); fclose($fh);
    $row['sig'] = bin2hex($head);
    $row['sig_ascii'] = preg_replace('/[^ -~]/', '.', $head);
    $row['ok'] = true;
    echo json_encode($row, JSON_UNESCAPED_SLASHES) . "\n";
}
