<?php

/**
 * @internal
 */
class Archipelago_Internal_Registry_UnactivatedIslandRegistry extends Archipelago_Internal_Registry_Registry
{
    /**
     * @return void
     */
    public function add(Archipelago_Internal_Island $island)
    {
        parent::add($island);

        $island->getBootstrapper()->onRegister();
    }

    /**
     * @param string $name
     * @return void
     */
    public function remove($name)
    {
        if (array_key_exists($name, $this->map)) {
            unset($this->map[$name]);
        }
    }
}
