=== AI Provider for xAI ===

Contributors: wordpressdotorg
Requires at least: 6.9
Tested up to: 7.0
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPL-2.0-or-later
License URI: https://spdx.org/licenses/GPL-2.0-or-later.html
Tags: ai, xai, grok, llm

AI Provider for xAI (Grok) for the WordPress AI Client.

== Description ==

This plugin provides the xAI (Grok) implementation for the WordPress AI Client. It registers xAI as an available AI provider, allowing other plugins built on the WordPress AI Client to generate text using xAI's Grok models.

The plugin connects to xAI's OpenAI-compatible Chat Completions API. Bring your own API key from the [xAI console](https://console.x.ai/).

Supported capabilities:

* Text generation (chat) with the Grok model family
* Multimodal (image) input for vision-capable models, such as the Grok 4 family
* Function calling and JSON / structured output

== Frequently Asked Questions ==

= Does this plugin work on its own? =

No, this plugin requires the PHP AI Client (and a consuming AI feature plugin) to be installed and activated. It provides the xAI-specific implementation that the PHP AI Client uses.

= Where do I get an API key? =

Create an API key in the [xAI console](https://console.x.ai/). The key is configured through the AI Client / Connectors interface, not in this plugin directly.

== Changelog ==

= 1.0.0 =

* Initial release. Adds xAI (Grok) text generation support to the WordPress AI Client.
