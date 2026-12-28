<?php

/**
 * @internal
 */
class Archipelago_Internal_Registry_ActivatedIslandRegistry extends Archipelago_Internal_Registry_Registry
{
    /**
     * @return void
     */
    public function add(Archipelago_Internal_Island $island)
    {
        parent::add($island);

        $island->getBootstrapper()->onFirstRun();

        $configurator = $island->getConfigurator();
        $ingress = $island->getIngress();

        $configurator->configure($ingress);
    }
}
