<?php
/**
 * Growth contour — тексти модуля мовою сайту або адмінки.
 *
 * Основа — англійська, поверх неї — файл потрібної мови. Точної мови немає (es-mx, pt-br) — береться файл тієї ж мови (es-es, pt-pt);
 * немає й такої — лишається англійська. OpenCart 4 сам цього не робить: без файлу мови він показав би ключі замість текстів.
 */
class GrowthcontourLanguage
{
    /** Рядки мовного файлу: $dir — тека з мовами (".../language/"), $file — шлях файлу в теці мови, $code — код мови (uk-ua, uk) */
    public static function strings($dir, $file, $code)
    {
        $_ = array();
        $base = $dir . 'en-gb/' . $file;
        if (is_file($base)) {
            require($base);
        }
        $path = self::path($dir, $file, $code);
        if ($path && $path !== $base) {
            require($path);
        }
        return $_;
    }

    public static function apply($language, $dir, $file, $code)
    {
        foreach (self::strings($dir, $file, $code) as $k => $v) {
            $language->set($k, $v);
        }
    }

    private static function path($dir, $file, $code)
    {
        $code = strtolower(trim(str_replace('_', '-', (string) $code)));
        if (!preg_match('/^[a-z]{2,3}(-[a-z0-9]+)*$/', $code)) {
            return '';
        }
        if (is_file($dir . $code . '/' . $file)) {
            return $dir . $code . '/' . $file;
        }
        $short = explode('-', $code)[0];
        if ($short === 'ua') {
            $short = 'uk'; // частина українських перекладів OpenCart має код ua
        }
        $found = glob($dir . $short . '-*/' . $file);
        return $found ? $found[0] : '';
    }
}
