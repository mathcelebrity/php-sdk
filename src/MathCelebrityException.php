<?php

namespace MathCelebrity;

/** The API refused a call. getCode() is the HTTP status, $body the decoded reply, $retryAfter the seconds to wait after a 429. */
class MathCelebrityException extends \Exception
{
    /** @var mixed */
    public $body;
    /** @var string|null */
    public $error;
    /** @var int|null */
    public $retryAfter;

    public function __construct(int $status, $body = null, ?int $retryAfter = null)
    {
        $b = is_array($body) ? $body : [];
        $why = $b['error_description'] ?? $b['detail'] ?? $b['error'] ?? $b['title'] ?? '';
        parent::__construct(trim('API Error: ' . $status . ' ' . (is_string($why) ? $why : '')), $status);
        $this->body = $body;
        $this->error = $b['code'] ?? $b['error'] ?? null;
        $this->retryAfter = $retryAfter;
    }
}
