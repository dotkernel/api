<?php

declare(strict_types=1);

use Api\Admin\Command\AdminCreateCommand;
use Api\App\Command\TokenGenerateCommand;
use Core\App\Command\RouteListCommand;
use Dot\Cli\FileLockerInterface;

return [
    'dot_cli'                  => [
        'version'  => '1.0.0',
        'name'     => 'Dotkernel CLI',
        'commands' => [
            RouteListCommand::DEFAULT_NAME     => RouteListCommand::class,
            AdminCreateCommand::DEFAULT_NAME   => AdminCreateCommand::class,
            TokenGenerateCommand::DEFAULT_NAME => TokenGenerateCommand::class,
        ],
    ],
    FileLockerInterface::class => [
        'enabled' => true,
        'dirPath' => getcwd() . '/data/lock',
    ],
];
