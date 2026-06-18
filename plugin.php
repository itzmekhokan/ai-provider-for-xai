<?php

/**
 * Plugin Name: AI Provider for xAI
 * Plugin URI: https://github.com/khokansardar/ai-provider-for-xai
 * Description: AI Provider for xAI (Grok) for the WordPress AI Client.
 * Requires at least: 6.9
 * Requires PHP: 7.4
 * Version: 1.0.0
 * Author: Khokan Sardar
 * Author URI: https://profiles.wordpress.org/khokansardar/
 * License: GPL-2.0-or-later
 * License URI: https://spdx.org/licenses/GPL-2.0-or-later.html
 * Text Domain: ai-provider-for-xai
 *
 * @package WordPress\XaiAiProvider
 */

declare(strict_types=1);

namespace WordPress\XaiAiProvider;

use WordPress\AiClient\AiClient;
use WordPress\XaiAiProvider\Provider\XaiProvider;

if (!defined('ABSPATH')) {
    return;
}

require_once __DIR__ . '/src/autoload.php';

/**
 * Registers the AI Provider for xAI with the AI Client.
 *
 * @since 1.0.0
 *
 * @return void
 */
function register_provider(): void
{
    if (!class_exists(AiClient::class)) {
        return;
    }

    $registry = AiClient::defaultRegistry();

    if ($registry->hasProvider(XaiProvider::class)) {
        return;
    }

    $registry->registerProvider(XaiProvider::class);
}

add_action('init', __NAMESPACE__ . '\\register_provider', 5);
