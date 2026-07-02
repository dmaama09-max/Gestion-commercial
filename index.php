<?php

require_once __DIR__.'/models/database.php';

require_once __DIR__.'/utils/functions.php';
require_once __DIR__.'/utils/validator.php';
require_once __DIR__.'/utils/errors.php';

require_once __DIR__.'/services/produitService.php';
require_once __DIR__.'/services/clientService.php';
require_once __DIR__.'/services/commandeService.php';
require_once __DIR__.'/services/paiementService.php';

require_once __DIR__.'/controllers/produitController.php';
require_once __DIR__.'/controllers/clientController.php';
require_once __DIR__.'/controllers/commandeController.php';
require_once __DIR__.'/controllers/paiementController.php';