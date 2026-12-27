<?php

// Messages
require dirname(__FILE__) . '/src/Archipelago/Island/Inner/Request.php';
require dirname(__FILE__) . '/src/Archipelago/Island/Inner/Response.php';
require dirname(__FILE__) . '/src/Archipelago/Island/Outer/Request.php';
require dirname(__FILE__) . '/src/Archipelago/Island/Outer/Response.php';

// Ingress
require dirname(__FILE__) . '/src/Archipelago/Island/Inner/Ingress.php';

// Boundary
require dirname(__FILE__) . '/src/Archipelago/Island/Boundary/Bootstrapper.php';
require dirname(__FILE__) . '/src/Archipelago/Island/Boundary/Configurator.php';
require dirname(__FILE__) . '/src/Archipelago/Island/Boundary/Adapter.php';

// Null boundary
require dirname(__FILE__) . '/src/Archipelago/Internal/Boundary/NullBootstrapper.php';
require dirname(__FILE__) . '/src/Archipelago/Internal/Boundary/NullConfigurator.php';
require dirname(__FILE__) . '/src/Archipelago/Internal/Boundary/NullAdapter.php';

// Island
require dirname(__FILE__) . '/src/Archipelago/Island.php';

// Archipelago
require dirname(__FILE__) . '/src/Archipelago.php';
