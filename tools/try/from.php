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

require __DIR__ . D . '..' . D . '..' . D . 'from.php';

if ('POST' === $_SERVER['REQUEST_METHOD']) {
    if (($token = $_POST['token'] ?? 0) !== ($_SESSION['token'][filemtime(__FILE__)] ?? 1)) {
        $_SESSION['alert'] = 'Invalid token.';
        header('location: from.php');
        exit;
    }
    if (is_array($content = $_POST['content'] ?? "")) {
        $_SESSION['alert'] = 'Parameter <code>content</code> must be a scalar.';
        header('location: from.php');
        exit;
    }
    if (strlen($content) > 102400) {
        $_SESSION['alert'] = 'For security reasons, the maximum content size has been limited to 100 KiB.';
        header('location: from.php');
        exit;
    }
    $_SESSION['r'][0] = $content;
    $t = hrtime(true);
    $content = x\y_a_m_l\from($content);
    $t = (hrtime(true) - $t) / 1e6;
    $_SESSION['r'][1] = var_export($content, true);
    $_SESSION['t'][0] = 0;
    $_SESSION['t'][1] = $t;
    header('location: from.php');
    exit;
}

$value = <<<'YAML'
%YAML 1.2
---
# Scalars
string_plain: Hello World
string_single: 'It''s a "quoted" string'
string_double: "Tab:\t Newline:\n Unicode: \u00e9"
string_empty: ""
string_utf8: "Halo dunia 🌏 こんにちは"
integer: 42
integer_negative: -17
integer_hex: 0x1F
integer_octal: 0o17
float: 3.14159
float_exp: 6.02e+23
float_inf: .inf
float_nan: .nan
bool_true: true
bool_false: false
null_word: null
null_tilde: ~
null_empty:

# Ambiguous values (results differ between YAML 1.1 and 1.2)
ambiguous:
  yes_value: yes
  no_value: no
  on_value: on
  off_value: off
  leading_zero: 012
  version: 1.10
  time_like: 12:30:00
  date_like: 2026-12-30
  quoted_number: "123"

# Special characters
special:
  url: http://example.com/path?a=1&b=2#anchor
  colon_in_string: "key: value"
  hash_in_string: "not # a comment"
  inline_comment: value # this is a comment
  windows_path: 'C:\Users\dev\project'
  "key with spaces": ok
  123: numeric key

# Multiline strings
literal_keep_newlines: |
  Line one
  Line two
    Indented line
literal_strip: |-
  No trailing newline
folded: >
  These lines are folded
  into a single line.

  This is a new paragraph.
plain_multiline: this plain scalar
  continues on the next line

# Collections
list_block:
  - apple
  - banana
  - - nested_a
    - nested_b
list_flow: [1, two, 3.0, true, null]
map_flow: {name: Alice, age: 30}
empty_list: []
empty_map: {}
users:
  - id: 1
    name: Alice
    roles: [admin, editor]
  - id: 2
    name: Bob
    roles: []
deep:
  level1:
    level2:
      level3:
        value: found

# Anchors and aliases
alias_list: &colors [red, green]
alias_copy: *colors
YAML;

$s = '<!DOCTYPE html>';
$s .= '<html dir="ltr">';
$s .= '<head>';
$s .= '<meta charset="utf-8">';
$s .= '<meta content="width=device-width" name="viewport">';
$s .= '<title>';
$s .= 'YAML to JSON';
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
$s .= '</p>';

$s .= '<input name="token" type="hidden" value="' . ($_SESSION['token'][filemtime(__FILE__)] = bin2hex(random_bytes(16))) . '">';

$s .= '</form>';

$s .= '</body>';
$s .= '</html>';

unset($_SESSION['alert'], $_SESSION['r'], $_SESSION['t']);

echo $s;