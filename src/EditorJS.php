<?php

namespace Akiraz2\EditorJs;

/**
 * Class EditorJS
 *
 * @package EditorJS
 */
class EditorJS
{
    /**
     * @var array $blocks - blocks classes
     */
    public array $blocks = [];

    /**
     * @var array $config - list for block's classes
     */
    public array $config;

    /**
     * @var BlockHandler
     */
    public BlockHandler $handler;

    /**
     * EditorJS constructor.
     *
     *
     * @param array $json
     * @param mixed $configuration
     *
     * @throws EditorJSException ()
     */
    public function __construct(array $json, array $configuration)
    {
        $this->handler = new BlockHandler($configuration);
        if (empty($json)) {
            throw new EditorJSException('JSON is empty');
        }

        /**
         * Check if blocks param is missing in data
         */
        if (!is_array($json['blocks'])) {
            throw new EditorJSException('Blocks is not an array');
        }

        if (!isset($json['blocks'])) {
            throw new EditorJSException('Field `blocks` is missing');
        }

        foreach ($json['blocks'] as $blockData) {
            if (is_array($blockData)) {
                $this->blocks[] = $blockData;
            } else {
                throw new EditorJSException('Block must be an Array');
            }
        }

        /**
         * Validate blocks structure
         */
        $this->validateBlocks();
    }

    /**
     * Sanitize and return array of blocks according to the Handler's rules.
     *
     * @return array
     */
    public function getBlocks()
    {
        $sanitizedBlocks = [];

        foreach ($this->blocks as $block) {
            $sanitizedBlock = $this->handler->sanitizeBlock(
                $block['type'],
                $block['data'],
                $block["tunes"] ?? []
            );
            if (!empty($sanitizedBlock)) {
                array_push($sanitizedBlocks, $sanitizedBlock);
            }
        }

        return $sanitizedBlocks;
    }

    /**
     * Validate blocks structure according to the Handler's rules.
     *
     * @return bool
     */
    private function validateBlocks()
    {
        foreach ($this->blocks as $block) {
            if (!$this->handler->validateBlock($block['type'], $block['data'])) {
                return false;
            }
        }

        return true;
    }
}
