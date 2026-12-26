<?php

namespace MathCelebrity;

/** @internal */
final class Http
{
    const VERSION = '1.1.0';

    public static function post(string $url, string $body, array $headers, int $timeout)
    {
        $wait = null;
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $body,
            CURLOPT_FOLLOWLOCATION => false,          // a key or token cannot travel to another address
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => $timeout,
            CURLOPT_USERAGENT => 'MathCelebrity-PHP-SDK/' . self::VERSION,
            CURLOPT_HTTPHEADER => array_merge(['Accept: application/json'], $headers),
            CURLOPT_HEADERFUNCTION => function ($c, $line) use (&$wait) {
                if (preg_match('/^Retry-After:\s*(\d+)/i', $line, $m)) {
                    $wait = (int) $m[1];
                }
                return strlen($line);
            },
        ]);
        $text = curl_exec($ch);
        if ($text === false) {
            throw new MathCelebrityException(0, ['error' => curl_error($ch)]);
        }
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $data = $text === '' ? null : json_decode($text, true);
        if ($status < 200 || $status > 299) {
            throw new MathCelebrityException($status, $data ?? $text, $wait);
        }
        if ($data === null && $text !== '' && trim($text) !== 'null') {
            throw new MathCelebrityException($status, ['error' => 'The reply was not JSON']);
        }
        return $data;
    }
}
