<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Period\PrimeKit\ArgsResolver;
use Period\PrimeKit\ArrayUtil;
use Period\PrimeKit\ImageUtil;
use Period\PrimeKit\TemplateFormatter;
use Period\PrimeKit\Value;

// Configuration composition, not domain-specific policy.
$options = (new ArgsResolver())->resolve(
    ['display' => ['locale' => 'en', 'labels' => ['short', 'long']], 'limit' => 10],
    ['display' => ['locale' => 'ja', 'labels' => ['short']], 'limit' => 0]
);
$result = [
    'options' => $options,
    'explicit_null' => ArrayUtil::get(['label' => null], 'label', 'default'),
    'missing' => ArrayUtil::get([], 'label', 'default'),
    'limit' => Value::fallback($options['limit'], 10),
    'aspect_ratio' => ImageUtil::aspectRatio(1920, 1080),
    'plain_text' => (new TemplateFormatter())->format('Locale: {{ locale }}', ['locale' => $options['display']['locale']]),
];
echo json_encode($result, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), PHP_EOL;
