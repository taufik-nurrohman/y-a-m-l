<?php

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

if (array_key_exists('c', $_GET) && !is_string($_GET['c'])) {
    header('location: from.php');
    exit;
}

if (array_key_exists('test', $_GET) && !is_string($_GET['test'])) {
    header('location: from.php');
    exit;
}

if (array_key_exists('view', $_GET) && !is_string($_GET['view'])) {
    header('location: from.php');
    exit;
}

$test = basename($_GET['test'] ?? 'scalar');
$view = $_GET['view'] ?? 'php';

$files = glob(__DIR__ . D . 'from' . D . $test . D . '*.yaml', GLOB_NOSORT);

usort($files, static function ($a, $b) {
    $a = dirname($a) . D . basename($a, '.yaml');
    $b = dirname($b) . D . basename($b, '.yaml');
    return strnatcmp($a, $b);
});

// <https://github.com/mecha-cms/mecha/blob/v3.2.0/engine/f.php#L20-L35>
if (!function_exists('array_is_list')) {
    // PHP < 8.1
    function array_is_list(array $array): bool {
        if (!$array) {
            return true;
        }
        $key = -1;
        foreach ($array as $k => $v) {
            if ($k !== ++$key) {
                return false;
            }
        }
        return true;
    }
}

// <https://github.com/mecha-cms/mecha/blob/v3.2.0/engine/f.php#L1606-L1671>
function php_export($value, $d = "", $key_as_string = false, $is_object = null) {
    if (is_object($value)) {
        if ($value instanceof stdClass) {
            return '(object) ' . php_export((array) $value, $d, true, true);
        }
        return trim(strtr(var_export($value, true), [
            "\n " . $d => "\n" . $d,
            ",\n" . $d . ')' => "\n" . $d . ')'
        ]), "\\");
    }
    if (is_array($value)) {
        $r = [];
        if (!$is_object && array_is_list($value)) {
            foreach ($value as $k => $v) {
                $r[] = php_export($v, $d . '  ', $key_as_string);
            }
        } else {
            foreach ($value as $k => $v) {
                $k = php_export($k);
                if ($key_as_string && is_numeric($k)) {
                    $k = "'" . $k . "'";
                }
                $r[] = $k . ' => ' . php_export($v, $d . '  ', $key_as_string);
            }
        }
        if (!$r) {
            return 'array()';
        }
        return "array(\n  " . $d . implode(",\n" . $d . '  ', $r) . "\n" . $d . ')';
    }
    $value = var_export($value, true);
    if ("''" === $value) {
        return '""';
    }
    if ('NULL' === $value) {
        return 'null';
    }
    return $value;
}

$s = '<!DOCTYPE html>';
$s .= '<html dir="ltr">';
$s .= '<head>';
$s .= '<meta charset="utf-8">';
$s .= '<meta content="width=device-width" name="viewport">';
$s .= '<title>';
$s .= 'YAML to Data';
$s .= '</title>';
$s .= '<style>';
if (!empty($_GET['c'])) {
    $s .= <<<'CSS'
.c-e,
.c-n,
.c-s,
.c-t {
  opacity: 0.5;
  position: relative;
}
.c-e {
  opacity: 1;
  color: #f00;
}
.c-n {
  opacity: 1;
  color: #090;
}
.c-e::before {
  bottom: 0;
  content: '␄';
  left: 0;
  position: absolute;
  right: 0;
  text-align: center;
  top: 0;
}
.c-n::before {
  bottom: 0;
  content: '␤';
  left: 0;
  position: absolute;
  right: 0;
  text-align: center;
  top: 0;
}
.c-s::before {
  bottom: 0;
  content: '·';
  left: 0;
  position: absolute;
  right: 0;
  text-align: center;
  top: 0;
}
.c-t::before {
  bottom: 0;
  content: '→';
  left: 0;
  position: absolute;
  right: 0;
  text-align: center;
  top: 0;
}
CSS;
}
$s .= '</style>';
$s .= '</head>';
$s .= '<body style="margin:0;padding:1em;">';

$s .= '<form method="get">';

$s .= '<fieldset>';
$s .= '<legend>';
$s .= 'Navigation';
$s .= '</legend>';
$s .= '<p>';
$s .= '<a href="to.php">Data to YAML</a>';
$s .= '</p>';
$s .= '</fieldset>';

$s .= '<fieldset>';
$s .= '<legend>';
$s .= 'Batch';
$s .= '</legend>';
$s .= '<p style="display:flex;flex-wrap:wrap;gap:.25em;">';
$s .= '<button' . ('*' === $test ? ' disabled' : "") . ' name="test" type="submit" value="*">';
$s .= '*';
$s .= '</button>';
foreach (glob(__DIR__ . D . 'from' . D . '*', GLOB_ONLYDIR) as $v) {
    $s .= ' ';
    $s .= '<button' . ($test === ($n = basename($v)) ? ' disabled' : "") . ' name="test" type="submit" value="' . htmlspecialchars($n) . '">';
    $s .= htmlspecialchars($n);
    $s .= '</button>';
}
$s .= '</p>';
$s .= '</fieldset>';

$s .= '<fieldset>';
$s .= '<legend>';
$s .= 'View';
$s .= '</legend>';
$s .= '<p style="display:flex;flex-wrap:wrap;gap:.25em;">';
$s .= '<label>';
$s .= '<input' . (empty($_GET['c']) ? "" : ' checked') . ' name="c" type="checkbox" value="1">';
$s .= ' ';
$s .= 'Show control characters';
$s .= '</label>';
$s .= '</p>';
$s .= '<p style="display:flex;flex-wrap:wrap;gap:.25em;">';
$s .= '<select name="view">';
$s .= '<option' . ('json' === $view ? ' selected' : "") . ' value="json">JSON</option>';
$s .= '<option' . ('php' === $view ? ' selected' : "") . ' value="php">PHP</option>';
$s .= '</select>';
$s .= ' ';
$s .= '<button name="test" type="submit" value="' . $test . '">';
$s .= 'Update';
$s .= '</button>';
$s .= '</p>';
$s .= '</fieldset>';

$s .= '</form>';

$error_count = 0;
foreach ($files as $v) {
    $error = false;
    $raw = file_get_contents($v);
    $s .= '<h1 id="' . ($n = basename(dirname($v)) . ':' . basename($v, '.yaml')) . '"><a aria-hidden="true" href="#' . $n . '">&sect;</a> ' . strtr($v, [PATH . D => '.' . D]) . '</h1>';
    $s .= '<div role="group" style="display:flex;flex-wrap:wrap;gap:1em;">';
    $s .= '<pre style="background:#ccc;border:1px solid rgb(0 0 0/.25);color:#000;flex:1 1 500px;font:normal normal 100%/1.25 monospace;margin:0;padding:.5em;tab-size:4;white-space:pre-wrap;word-wrap:break-word;">';
    $s .= strtr(htmlspecialchars($raw), [
        "\n" => '<span class="c-n">' . "\n" . '</span>',
        "\t" => '<span class="c-t">' . "\t" . '</span>',
        ' ' => '<span class="c-s"> </span>'
    ]);
    $s .= '<span class="c-e">' . "\n" . '</span></pre>';
    if ('json' === $view) {
        $s .= '<pre style="background:#cfc;border:1px solid rgb(0 0 0/.25);color:#000;flex:1 1 500px;font:normal normal 100%/1.25 monospace;margin:0;padding:.5em;tab-size:4;white-space:pre-wrap;word-wrap:break-word;">';
        $start = hrtime(true);
        $content = x\y_a_m_l\from($raw);
        $end = hrtime(true);
        $content = strtr(json_encode($content, JSON_PRETTY_PRINT), ['    ' => '  ']);
        $s .= strtr(htmlspecialchars($content), [
            "\n" => '<span class="c-n">' . "\n" . '</span>',
            "\t" => '<span class="c-t">' . "\t" . '</span>',
            ' ' => '<span class="c-s"> </span>'
        ]);
        $s .= '<span class="c-e">' . "\n" . '</span></pre>';
    } else if ('php' === $view) {
        $s .= '<div style="display:flex;flex:1 1 500px;flex-direction:column;gap:1em;">';
        $a = $b = "";
        $a .= '<pre style="background:#cfc;border:1px solid rgba(0 0 0/.25);color:#000;flex:1;font:normal normal 100%/1.25 monospace;margin:0;padding:.5em;tab-size:4;white-space:pre-wrap;word-wrap:break-word;">';
        $start = hrtime(true);
        $content = x\y_a_m_l\from($raw, ['lot' => [
            '!php/const' => function ($v) {
                return is_string($v) && defined($v) ? constant($v) : null;
            }
        ]]);
        $end = hrtime(true);
        $content = '<?' . "php\n\nreturn " . php_export($content) . ';';
        $a .= strtr(htmlspecialchars($content), [
            "\n" => '<span class="c-n">' . "\n" . '</span>',
            "\t" => '<span class="c-t">' . "\t" . '</span>',
            ' ' => '<span class="c-s"> </span>'
        ]);
        $a .= '<span class="c-e">' . "\n" . '</span></pre>';
        if (is_file($f = dirname($v) . D . pathinfo($v, PATHINFO_FILENAME) . '.php')) {
            $test = strtr(file_get_contents($f), [
                "\r\n" => "\n",
                "\r" => "\n"
            ]);
            if ($error = $content !== $test) {
                $b .= '<pre style="background:#cff;border:1px solid rgb(0 0 0/.25);color:#000;flex:1;font:normal normal 100%/1.25 monospace;margin:1em 0 0;padding:.5em;tab-size:4;white-space:pre-wrap;word-wrap:break-word;">';
                $b .= strtr(htmlspecialchars($test), [
                    "\n" => '<span class="c-n">' . "\n" . '</span>',
                    "\t" => '<span class="c-t">' . "\t" . '</span>',
                    ' ' => '<span class="c-s"> </span>'
                ]);
                $b .= '<span class="c-e">' . "\n" . '</span></pre>';
            }
        } else {
            // file_put_contents($f, $content);
            $error = false; // No test file to compare
        }
        $s .= ($error ? strtr($a, [':#cfc;' => ':#fcc;']) : $a) . $b;
        // $s .= '<pre><code>' . json_encode($lot, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . '</code></pre>';
        $s .= '</div>';
    }
    $s .= '</div>';
    $time = round(($end - $start) / 1e6, 2);
    if ($error) {
        $error_count += 1;
    }
    $slow = $time >= 1;
    $s .= '<p style="color:#' . ($slow ? '800' : '080') . ';">Parsed in ' . $time . ' ms.</p>';
}

$s .= '</body>';
$s .= '</html>';

if ($error_count) {
    $s = strtr($s, ['</title>' => ' (' . $error_count . ')</title>']);
}

echo $s;