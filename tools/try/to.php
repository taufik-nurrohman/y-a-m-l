<?php session_start();

if ('taufik-nurrohman.com' !== ($_SERVER['HTTP_HOST'] ?? 0) && !in_array($_SERVER['REMOTE_ADDR'] ?? 0, ['127.0.0.1', '::1'], true)) {
    exit;
}

error_reporting(E_ALL);

ini_set('display_errors', true);
ini_set('display_startup_errors', true);
ini_set('html_errors', 1);

date_default_timezone_set('Asia/Jakarta');

define('D', DIRECTORY_SEPARATOR);
define('PATH', __DIR__);

require __DIR__ . D . '..' . D . '..' . D . 'to.php';

if ('POST' === $_SERVER['REQUEST_METHOD']) {
    $_SESSION['batch'] = $batch = !empty($_POST['batch']);
    if (($token = $_POST['token'] ?? 0) !== ($_SESSION['token'][filemtime(__FILE__)] ?? 1)) {
        $_SESSION['alert'] = 'Invalid token.';
        header('location: to.php');
        exit;
    }
    if (is_array($content = $_POST['content'] ?? "")) {
        $_SESSION['alert'] = 'Parameter <code>content</code> must be a scalar.';
        header('location: from.php');
        exit;
    }
    if (strlen($content) > 102400) {
        $_SESSION['alert'] = 'For security reasons, the maximum content size has been limited to 100 KiB.';
        header('location: to.php');
        exit;
    }
    $_SESSION['r'][0] = $content;
    $t = hrtime(true);
    $content = x\y_a_m_l\to(json_decode($content), ['batch' => $batch, 'tab' => 2]);
    $t = (hrtime(true) - $t) / 1e6;
    $_SESSION['r'][1] = $content;
    $_SESSION['t'][0] = 0;
    $_SESSION['t'][1] = $t;
    header('location: to.php');
    exit;
}

$value = <<<'JSON'
{
  "string_plain": "Hello World",
  "string_empty": "",
  "string_utf8": "Halo dunia 🌏 こんにちは",
  "string_multiline": "Line one\nLine two\n  Indented line\n",
  "string_tab_quotes": "Tab:\there, \"double\" and 'single'",
  "integer": 42,
  "integer_negative": -17,
  "float": 3.14159,
  "float_exp": 6.02e+23,
  "bool_true": true,
  "bool_false": false,
  "null_value": null,
  "must_stay_string": {
    "yes": "yes",
    "off": "off",
    "true": "true",
    "null": "null",
    "tilde": "~",
    "number": "123",
    "leading_zero": "012",
    "version": "1.10",
    "time": "12:30:00",
    "date": "2026-12-30"
  },
  "special": {
    "colon": "key: value",
    "hash": "not # a comment",
    "dash": "- not a list",
    "asterisk": "*not_an_alias",
    "ampersand": "&not_an_anchor",
    "braces": "{not a map}",
    "padded": "  spaces around  ",
    "windows_path": "C:\\Users\\dev\\project",
    "url": "http://example.com/path?a=1&b=2#anchor",
    "key with spaces": "ok"
  },
  "empty_list": [],
  "empty_object": {},
  "nested_list": [[1, 2], [3, [4, 5]], []],
  "users": [
    { "id": 1, "name": "Alice", "roles": ["admin", "editor"] },
    { "id": 2, "name": "Bob", "roles": [] }
  ],
  "deep": { "level1": { "level2": { "level3": { "value": "found" } } } }
}
JSON;

$s = '<!DOCTYPE html>';
$s .= '<html dir="ltr">';
$s .= '<head>';
$s .= '<meta charset="utf-8">';
$s .= '<meta content="width=device-width" name="viewport">';
$s .= '<title>';
$s .= 'JSON to YAML';
$s .= '</title>';
$s .= '<style>';
$s .= 'button,input,select,textarea{font:inherit}button,input[type=checkbox],input[type=radio],label,select{cursor:pointer}.c-s,.c-t{opacity:.5;position:relative}.c-s::before{bottom:0;content:\'·\';left:0;position:absolute;right:0;text-align:center;top:0}.c-t::before{bottom:0;content:\'→\';left:0;position:absolute;right:0;text-align:center;top:0}';
$s .= '</style>';
$s .= '</head>';
$s .= '<body style="margin:0;padding:1em;">';

$s .= '<form method="post">';

if ($alert = $_SESSION['alert'] ?? "") {
    $s .= '<p role="alert" style="color:#f00;margin:0 0 1em;">';
    $s .= $alert;
    $s .= '</p>';
}

$s .= '<div role="group" style="display:flex;flex-wrap:wrap;gap:1em;min-width:0;">';

$s .= '<textarea name="content" placeholder="' . htmlspecialchars($value) . '" spellcheck="false" style="background:#ffc;border:1px solid rgb(0 0 0/.25);box-sizing:border-box;color:#000;flex:1 1 500px;font:normal normal 100%/1.25 monospace;margin:0;min-height:500px;outline:0;padding:.5em;resize:vertical;tab-size:4;white-space:pre-wrap;word-wrap:break-word;">' . htmlspecialchars($_SESSION['r'][0] ?? $value) . '</textarea>';

if ("" !== trim($_SESSION['r'][1] ?? "")) {
    $s .= '<pre style="background:#fff;border:1px solid rgb(0 0 0/.25);color:#000;flex:1 1 500px;font:normal normal 100%/1.25 monospace;margin:0;padding:.5em;tab-size:4;white-space:pre-wrap;word-wrap:break-word;">';
    $s .= htmlspecialchars($_SESSION['r'][1] ?? "");
    $s .= '</pre>';
}

$s .= '</div>';

if ("" !== trim($_SESSION['r'][1] ?? "")) {
    $slow = ($time = $_SESSION['t'][1] ?? 0) >= 1;
    $s .= '<p style="color:#' . ($slow ? '800' : '080') . ';">Parsed in ' . round($time, 2) . ' ms.</p>';
}

$s .= '<p style="display:flex;flex-wrap:wrap;gap:.75em;">';
$s .= '<button type="submit">';
$s .= 'Test';
$s .= '</button>';
$s .= ' ';
$s .= '<label style="align-items:center;display:flex;gap:.25em;">';
$s .= '<input' . (empty($_SESSION['batch']) ? "" : ' checked') . ' name="batch" type="checkbox" value="1">';
$s .= ' ';
$s .= 'Multiple documents';
$s .= '</label>';
$s .= '</p>';

$s .= '<input name="token" type="hidden" value="' . ($_SESSION['token'][filemtime(__FILE__)] = bin2hex(random_bytes(16))) . '">';

$s .= '</form>';

$s .= '</body>';
$s .= '</html>';

unset($_SESSION['alert'], $_SESSION['batch'], $_SESSION['r'], $_SESSION['t']);

echo $s;