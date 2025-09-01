<?php

namespace Akiraz2\EditorJs;

/**
 * Class ConfigLoader
 *
 * @package EditorJS
 */
class ConfigLoader
{
    public array $tools = [];

    /**
     * ConfigLoader constructor
     *
     * @param array $configuration – configuration data
     *
     * @throws EditorJSException
     */
    public function __construct(array $configuration)
    {
        if (empty($configuration)) {
            throw new EditorJSException("Configuration data is empty");
        }
        if (!isset($configuration['tools'])) {
            throw new EditorJSException('Tools not found in configuration');
        }
        $this->loadTools($configuration);
    }

    /**
     * Load settings for tools from configuration
     *
     * @param array $config
     *
     * @throws EditorJSException
     */
    private function loadTools($config)
    {
        foreach ($config['tools'] as $toolName => $toolData) {
            if (isset($this->tools[$toolName])) {
                throw new EditorJSException("Duplicate tool $toolName in configuration");
            }

            $this->tools[$toolName] = $this->loadTool($toolData);
        }
    }

    /**
     * Load settings for tool
     *
     * @param array $data
     *
     * @return array
     */
    private function loadTool($data)
    {
        return $data;
    }
}
