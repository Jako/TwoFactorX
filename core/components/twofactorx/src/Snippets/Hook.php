<?php
/**
 * Abstract Hook
 *
 * @package twofactorx
 * @subpackage hook
 */

namespace TreehillStudio\TwoFactorX\Snippets;

use fiHooks;
use modX;
use siHooks;

/**
 * Class Hook
 */
abstract class Hook extends Snippet
{
    /**
     * A reference to the fiHooks instance
     * @var fiHooks|siHooks $hook
     */
    protected $hook;

    /**
     * The optional property prefix for snippet properties
     * @var string $propertyPrefix
     */
    protected $propertyPrefix = 'twofactorx';

    /**
     * Creates a new Hook instance.
     *
     * @param modX $modx
     * @param fiHooks|siHooks $hook
     * @param array $properties
     */
    public function __construct(modX $modx, $hook, $properties = [])
    {
        $this->hook = &$hook;

        parent::__construct($modx, $properties);
    }

    /**
     * Only keep the default snippet properties and the set snippet parameters of FormIt, Login or SimpleSearch,
     * without the objects, the form data and the internal settings, that are added for hooks.
     *
     * @param array $properties
     * @return array
     */
    public function initProperties(array $properties = [])
    {
        $properties = array_filter($properties, function ($property) {
            return !is_object($property);
        });
        unset($properties['fields'], $properties['errors']);

        foreach (['formit', 'login', 'search'] as $name) {
            if (isset($this->hook->$name) && is_object($this->hook->$name)) {
                $class = get_class($this->hook->$name);
                $internal = new $class($this->modx);
                foreach ($internal->config as $key => $value) {
                    if ($key !== 'placeholderPrefix' && array_key_exists($key, $properties) && $properties[$key] === $value) {
                        unset($properties[$key]);
                    }
                }
            }
        }

        return parent::initProperties($properties);
    }
}
