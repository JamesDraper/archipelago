<?php

/**
 * @internal
 */
class Archipelago_Internal_IslandFactory
{
    /**
     * @var self|null
     */
    private static $instance = null;

    /**
     * @var Archipelago_Internal_Validator_Validator
     */
    private $validator;

    /**
     * @var Archipelago_Internal_Boundary_NullBootstrapper
     */
    private $nullBootstrapper;

    /**
     * @var Archipelago_Internal_Boundary_NullConfigurator
     */
    private $nullConfigurator;

    /**
     * @var Archipelago_Internal_Boundary_NullAdapter
     */
    private $nullAdapter;

    /**
     * @return self
     */
    public static function getInstance()
    {
        if (self::$instance === null) {
            require_once dirname(__FILE__) . '/ExceptionFactory/TypeExceptionFactory.php';
            require_once dirname(__FILE__) . '/ExceptionFactory/BadValueExceptionFactory.php';

            $typeExceptionFactory = Archipelago_Internal_ExceptionFactory_TypeExceptionFactory::getInstance();
            $badValueExceptionFactory = Archipelago_Internal_ExceptionFactory_BadValueExceptionFactory::getInstance();

            $validator = new Archipelago_Internal_Validator_Validator(
                new Archipelago_Internal_Validator_NameValidator($typeExceptionFactory, $badValueExceptionFactory),
                new Archipelago_Internal_Validator_IngressValidator($typeExceptionFactory),
                new Archipelago_Internal_Validator_BootstrapperValidator($typeExceptionFactory),
                new Archipelago_Internal_Validator_ConfiguratorValidator($typeExceptionFactory),
                new Archipelago_Internal_Validator_AdapterValidator($typeExceptionFactory)
            );

            $nullBootstrapper = new Archipelago_Internal_Boundary_NullBootstrapper();
            $nullConfigurator = new Archipelago_Internal_Boundary_NullConfigurator();
            $nullAdapter = new Archipelago_Internal_Boundary_NullAdapter($typeExceptionFactory);

            self::$instance = new self($validator, $nullBootstrapper, $nullConfigurator, $nullAdapter);
        }

        return self::$instance;
    }

    public function __construct(
        Archipelago_Internal_Validator_Validator $validator,
        Archipelago_Internal_Boundary_NullBootstrapper $nullBootstrapper,
        Archipelago_Internal_Boundary_NullConfigurator $nullConfigurator,
        Archipelago_Internal_Boundary_NullAdapter $nullAdapter
    ) {
        $this->validator = $validator;
        $this->nullBootstrapper = $nullBootstrapper;
        $this->nullConfigurator = $nullConfigurator;
        $this->nullAdapter = $nullAdapter;
    }

    /**
     * @return Archipelago_Internal_Island
     * @throws Archipelago_BadValueException
     * @throws Archipelago_TypeException
     */
    public function make(Archipelago_Island $island)
    {
        require_once dirname(__FILE__) . '/Island.php';

        $name = $island->getName();
        $ingress = $island->getIngress();
        $bootstrapper = $island->getBootstrapper();
        $configurator = $island->getConfigurator();
        $adapter = $island->getAdapter();

        $this->validator->validate($island, $name, $ingress, $bootstrapper, $configurator, $adapter);

        $bootstrapper = (null === $bootstrapper)
            ? $this->nullBootstrapper
            : $bootstrapper;

        $configurator = (null === $configurator)
            ? $this->nullConfigurator
            : $configurator;

        $adapter = (null === $adapter)
            ? $this->nullAdapter
            : $adapter;

        return new Archipelago_Internal_Island($name, $ingress, $bootstrapper, $configurator, $adapter);
    }
}
