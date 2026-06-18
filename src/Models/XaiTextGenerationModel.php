<?php

declare(strict_types=1);

namespace WordPress\XaiAiProvider\Models;

use WordPress\AiClient\Providers\Http\DTO\Request;
use WordPress\AiClient\Providers\Http\Enums\HttpMethodEnum;
use WordPress\AiClient\Providers\OpenAiCompatibleImplementation\AbstractOpenAiCompatibleTextGenerationModel;
use WordPress\XaiAiProvider\Provider\XaiProvider;

/**
 * Class for an xAI (Grok) text generation model using the Chat Completions API.
 *
 * xAI exposes an OpenAI-compatible `chat/completions` endpoint, so the shared
 * OpenAI-compatible base class handles request and response transformation. Only
 * the provider-specific request construction needs to be implemented here.
 *
 * @since 1.0.0
 */
class XaiTextGenerationModel extends AbstractOpenAiCompatibleTextGenerationModel
{
    /**
     * {@inheritDoc}
     *
     * @since 1.0.0
     */
    protected function createRequest(
        HttpMethodEnum $method,
        string $path,
        array $headers = [],
        $data = null
    ): Request {
        return new Request(
            $method,
            XaiProvider::url($path),
            $headers,
            $data,
            $this->getRequestOptions()
        );
    }
}
