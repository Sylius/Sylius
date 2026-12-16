<?php

/**
 * Returns the importmap for this application.
 *
 * - "path" is a path inside the asset mapper system. Use the
 *     "debug:asset-map" command to see the full list of paths.
 *
 * - "entrypoint" (JavaScript only) set to true for any module that will
 *     be used as an "entrypoint" (and passed to the importmap() Twig function).
 *
 * The "importmap:require" command can be used to add new entries to this file.
 */
return [
    'admin' => [
        'path' => './assets/admin.js',
        'entrypoint' => true,
    ],
    '@hotwired/stimulus' => [
        'version' => '3.2.2',
    ],
    '@symfony/stimulus-bundle' => [
        'path' => './vendor/symfony/stimulus-bundle/assets/dist/loader.js',
    ],
    '@symfony/ux-live-component' => [
        'path' => './vendor/symfony/ux-live-component/assets/dist/live_controller.js',
    ],
    'apexcharts' => [
        'version' => '3.54.1',
    ],
    'infinite-tree' => [
        'version' => '1.18.0',
    ],
    'slugify' => [
        'version' => '1.6.8',
    ],
    'stimulus-use' => [
        'version' => '0.53.1',
    ],
    'classnames' => [
        'version' => '2.5.1',
    ],
    'element-class' => [
        'version' => '0.2.2',
    ],
    'is-dom' => [
        'version' => '1.1.0',
    ],
    'flattree' => [
        'version' => '0.11.1',
    ],
    'escape-html' => [
        'version' => '1.0.3',
    ],
    'html5-tag' => [
        'version' => '0.3.0',
    ],
    'is-object' => [
        'version' => '1.0.1',
    ],
    'is-window' => [
        'version' => '1.0.2',
    ],
    'tom-select' => [
        'version' => '2.7.0',
    ],
    '@orchidjs/sifter' => [
        'version' => '1.1.0',
    ],
    '@orchidjs/unicode-variants' => [
        'version' => '1.2.2',
    ],
    'tom-select/dist/css/tom-select.default.min.css' => [
        'version' => '2.7.0',
        'type' => 'css',
    ],
    'tom-select/dist/css/tom-select.default.css' => [
        'version' => '2.7.0',
        'type' => 'css',
    ],
    'tom-select/dist/css/tom-select.bootstrap4.css' => [
        'version' => '2.7.0',
        'type' => 'css',
    ],
    'tom-select/dist/css/tom-select.bootstrap5.css' => [
        'version' => '2.7.0',
        'type' => 'css',
    ],
];
