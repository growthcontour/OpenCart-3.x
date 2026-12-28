<?php
/**
 * Growth contour — стан замовлення із системи: оплата, відправлення (ТТН), серійні номери / IMEI.
 *
 * Система передає повний стан подією order_updated. Він зберігається в окремій таблиці й показується
 * на сторінці замовлення: покупцю — те, що дозволено в налаштуваннях модуля, в адмінці — все.
 */
class GrowthcontourOrderInfo
{
    const STATES = 'pending,partial,paid,partially_refunded,refunded';
    const SHIP = 'created,in_transit,delivered,returned';

    /** Дані системи → перевірений запис. Адреса відстеження — лише https, довжини обмежені */
    public static function normalize($data)
    {
        $str = function ($v, $len) {
            return is_scalar($v) ? mb_substr(trim((string) $v), 0, $len) : '';
        };
        $list = function ($v, $max) {
            return is_array($v) ? array_slice(array_values(array_filter($v, 'is_array')), 0, $max) : array();
        };
        $p = isset($data['payment']) && is_array($data['payment']) ? $data['payment'] : array();
        $state = isset($p['state']) ? (string) $p['state'] : '';
        $out = array(
            'payment' => array(
                'state' => in_array($state, explode(',', self::STATES), true) ? $state : 'pending',
                'total' => isset($p['total']) ? (float) $p['total'] : 0.0,
                'paid' => isset($p['paid']) ? (float) $p['paid'] : 0.0,
                'refunded' => isset($p['refunded']) ? (float) $p['refunded'] : 0.0,
                'currency' => isset($p['currency']) && preg_match('/^[A-Z]{3}$/', (string) $p['currency']) ? (string) $p['currency'] : '',
            ),
            'shipments' => array(),
            'serials' => array(),
        );
        foreach ($list(isset($data['shipments']) ? $data['shipments'] : null, 50) as $s) {
            $number = $str(isset($s['number']) ? $s['number'] : '', 64);
            if ($number === '') {
                continue;
            }
            $url = $str(isset($s['url']) ? $s['url'] : '', 500);
            $st = isset($s['state']) ? (string) $s['state'] : '';
            $out['shipments'][] = array(
                'carrier' => $str(isset($s['carrier_name']) ? $s['carrier_name'] : (isset($s['carrier']) ? $s['carrier'] : ''), 100),
                'number' => $number,
                'state' => in_array($st, explode(',', self::SHIP), true) ? $st : 'created',
                'url' => preg_match('~^https://[^\s"<>]+$~i', $url) ? $url : '',
            );
        }
        $labels = array('imei' => 'IMEI', 'vin' => 'VIN', 'serial' => 'S/N');
        foreach ($list(isset($data['serials']) ? $data['serials'] : null, 200) as $s) {
            $numbers = array();
            foreach (isset($s['numbers']) && is_array($s['numbers']) ? array_slice($s['numbers'], 0, 500) : array() as $n) {
                if ($str($n, 140) !== '') {
                    $numbers[] = $str($n, 140);
                }
            }
            if ($numbers) {
                $type = isset($s['type']) ? (string) $s['type'] : '';
                $out['serials'][] = array('name' => $str(isset($s['name']) ? $s['name'] : '', 255), 'label' => isset($labels[$type]) ? $labels[$type] : 'S/N', 'numbers' => $numbers);
            }
        }
        return $out;
    }

    /**
     * Таблиця "Оплата і доставка". $t — тексти (info_*), $show — що показувати, $money — function (сума, валюта).
     * Немає що показати — порожній рядок.
     */
    public static function html($info, $t, $show, $money)
    {
        $e = function ($v) {
            return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
        };
        $rows = array();
        if (in_array('payment', $show, true)) {
            $p = $info['payment'];
            $text = '<b>' . $e($t['info_pay_' . $p['state']]) . '</b>';
            $part = $p['state'] === 'partially_refunded' ? $p['refunded'] : $p['paid'];
            if (in_array($p['state'], array('partial', 'partially_refunded'), true) && $p['total'] > 0) {
                $text .= ' (' . $e(sprintf($t['info_amount'], $money($part, $p['currency']), $money($p['total'], $p['currency']))) . ')';
            }
            $rows[] = array($e($t['info_payment']), $text);
        }
        if (in_array('shipments', $show, true)) {
            foreach ($info['shipments'] as $s) {
                $text = '<b>' . $e($s['number']) . '</b> - ' . $e($t['info_ship_' . $s['state']]);
                if ($s['url'] !== '') {
                    $text .= '<br><a href="' . $e($s['url']) . '" target="_blank" rel="noopener noreferrer">' . $e($t['info_track']) . '</a>';
                }
                $rows[] = array($e($s['carrier']), $text);
            }
        }
        if (in_array('serials', $show, true)) {
            foreach ($info['serials'] as $s) {
                $rows[] = array($e($s['name'] !== '' ? $s['name'] : $t['info_serials']), $e($s['label'] . ': ' . implode(', ', $s['numbers'])));
            }
        }
        if (!$rows) {
            return '';
        }
        $html = '';
        foreach ($rows as $r) {
            $html .= '<tr><td style="width:35%">' . $r[0] . '</td><td style="word-break:break-word">' . $r[1] . '</td></tr>';
        }
        return '<table class="table table-bordered">' . $html . '</table>';
    }

    private $db;

    public function __construct($registry)
    {
        $this->db = $registry->get('db');
    }

    public function install()
    {
        $this->db->query(
            "CREATE TABLE IF NOT EXISTS `" . DB_PREFIX . "growthcontour_order_info` (
              `order_id` INT(11) NOT NULL,
              `info` MEDIUMTEXT NOT NULL,
              `date_modified` DATETIME NOT NULL,
              PRIMARY KEY (`order_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
        );
    }

    public function save($order_id, $data)
    {
        $this->install();
        $json = json_encode(self::normalize($data), JSON_UNESCAPED_UNICODE | (defined('JSON_INVALID_UTF8_SUBSTITUTE') ? JSON_INVALID_UTF8_SUBSTITUTE : 0));
        $this->db->query("REPLACE INTO `" . DB_PREFIX . "growthcontour_order_info` SET order_id = '" . (int) $order_id . "', info = '" . $this->db->escape($json) . "', date_modified = NOW()");
    }

    public function get($order_id)
    {
        $this->install();
        $r = $this->db->query("SELECT info FROM `" . DB_PREFIX . "growthcontour_order_info` WHERE order_id = '" . (int) $order_id . "'")->row;
        $info = $r ? json_decode($r['info'], true) : null;
        return is_array($info) ? $info : null;
    }

    /**
     * Вставити блок у готову сторінку: перед історією замовлення, у нестандартній темі — після останньої таблиці.
     * Шаблони теми не змінюються.
     */
    public static function inject($page, $block, $admin)
    {
        if ($admin) {
            $places = array('~<div class="(?:panel panel-default|card)[^"]*">\s*<div class="(?:panel-heading|card-header)">\s*(?:<h3[^>]*>\s*)?<i class="[^"]*fa-comment~i');
        } else {
            $places = array('~(?:<h[1-6][^>]*>[^<]*</h[1-6]>\s*)?<div[^>]*id="history"~i', '~<div class="buttons\b~i');
        }
        foreach ($places as $re) {
            if (preg_match($re, $page, $m, PREG_OFFSET_CAPTURE)) {
                return substr($page, 0, $m[0][1]) . $block . substr($page, $m[0][1]);
            }
        }
        $at = strripos($page, '</table>');
        return $at === false ? $page : substr($page, 0, $at + 8) . $block . substr($page, $at + 8);
    }
}
