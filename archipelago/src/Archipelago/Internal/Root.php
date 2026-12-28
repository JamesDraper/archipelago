<?php

/**
 * @internal
 */
class Archipelago_Internal_Root
{
    /**
     * @var self|null
     */
    private static $instance = null;

    /**
     * @var Archipelago_Internal_Registry_UnactivatedIslandRegistry
     */
    private $unactivatedRegistry;

    /**
     * @var Archipelago_Internal_Registry_ActivatedIslandRegistry
     */
    private $activatedRegistry;

    /**
     * @var Archipelago_Internal_IslandFactory
     */
    private $islandFactory;

    /**
     * @var Archipelago_Internal_Invoker
     */
    private $invoker;

    /**
     * @return self
     */
    public static function getInstance()
    {
        if (self::$instance === null) {
            require_once dirname(__FILE__) . '/Registry/Registry.php';
            require_once dirname(__FILE__) . '/Registry/UnactivatedIslandRegistry.php';
            require_once dirname(__FILE__) . '/Registry/ActivatedIslandRegistry.php';
            require_once dirname(__FILE__) . '/IslandFactory.php';
            require_once dirname(__FILE__) . '/Invoker.php';

            $typeExceptionFactory = Archipelago_Internal_ExceptionFactory_TypeExceptionFactory::getInstance();

            $validator = new Archipelago_Internal_Validator_Validator(
                new Archipelago_Internal_Validator_NameValidator($typeExceptionFactory),
                new Archipelago_Internal_Validator_IngressValidator($typeExceptionFactory),
                new Archipelago_Internal_Validator_BootstrapperValidator($typeExceptionFactory),
                new Archipelago_Internal_Validator_ConfiguratorValidator($typeExceptionFactory),
                new Archipelago_Internal_Validator_AdapterValidator($typeExceptionFactory)
            );

            $nullBootstrapper = new Archipelago_Internal_Boundary_NullBootstrapper();
            $nullConfigurator = new Archipelago_Internal_Boundary_NullConfigurator();
            $nullAdapter = new Archipelago_Internal_Boundary_NullAdapter($typeExceptionFactory);

            $islandFactory = new Archipelago_Internal_IslandFactory($validator, $nullBootstrapper, $nullConfigurator, $nullAdapter);

            $unactivatedIslandRegistry = Archipelago_Internal_Registry_UnactivatedIslandRegistry::getInstance();
            $activatedIslandRegistry = Archipelago_Internal_Registry_ActivatedIslandRegistry::getInstance();
            $invoker = new Archipelago_Internal_Invoker($typeExceptionFactory);

            self::$instance = new self(
                $unactivatedIslandRegistry,
                $activatedIslandRegistry,
                $islandFactory,
                $invoker
            );
        }

        return self::$instance;
    }

    public function __construct(
        Archipelago_Internal_Registry_UnactivatedIslandRegistry $unactivatedRegistry,
        Archipelago_Internal_Registry_ActivatedIslandRegistry $activatedRegistry,
        Archipelago_Internal_IslandFactory $islandFactory,
        Archipelago_Internal_Invoker $invoker
    ) {
        $this->unactivatedRegistry = $unactivatedRegistry;
        $this->activatedRegistry = $activatedRegistry;
        $this->islandFactory = $islandFactory;
        $this->invoker = $invoker;
    }

    /**
     * @param string $name
     * @return Archipelago_Island_Outer_Response
     * @throws Archipelago_BadValueException
     * @throws Archipelago_TypeException
     */
    public function run($name, Archipelago_Island_Outer_Request $request)
    {
        $unactivatedIsland = $this->unactivatedRegistry->get($name);

        if (null !== $unactivatedIsland) {
            $this->activatedRegistry->add($unactivatedIsland);
            $this->unactivatedRegistry->remove($name);

            $activatedIsland = $unactivatedIsland;
        } else {
            $activatedIsland = $this->activatedRegistry->get($name);

            if (null === $activatedIsland) {
                throw new Archipelago_BadValueException(sprintf('No island registered named "%s".', $name));
            }
        }

        return $this->invoker->invoke(
            $activatedIsland->getAdapter(),
            $activatedIsland->getIngress(),
            $request
        );
    }

    /**
     * @return void
     * @throws Archipelago_BadValueException
     * @throws Archipelago_TypeException
     */
    public function register(Archipelago_Island $island)
    {
        $internalIsland = $this->islandFactory->make($island);
        $name = $internalIsland->getName();

        if ((null !== $this->unactivatedRegistry->get($name)) || (null !== $this->activatedRegistry->get($name))) {
            throw new Archipelago_BadValueException(sprintf(
                'Island already registered named "%s".',
                $name
            ));
        }

        $this->unactivatedRegistry->add($internalIsland);
    }
}
