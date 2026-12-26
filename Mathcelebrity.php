<?php
// For projects without Composer: require this file. The class name MathCelebrityAPI of version 1.0 keeps working.
foreach (['MathCelebrityException', 'Http', 'MathCelebrityAPI', 'MathCelebrityOAuth'] as $mcFile) {
    require_once __DIR__ . '/src/' . $mcFile . '.php';
}
foreach (['MathCelebrityAPI', 'MathCelebrityOAuth', 'MathCelebrityException'] as $mcFile) {
    if (!class_exists($mcFile, false)) {
        class_alias('MathCelebrity\\' . $mcFile, $mcFile);
    }
}
unset($mcFile);
