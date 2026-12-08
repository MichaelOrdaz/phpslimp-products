<?php

use App\Interfaces\VerificationMailerInterface;
use Monolog\Handler\StreamHandler;
use Monolog\Level;
use Monolog\Logger;
use PHPMailer\PHPMailer\PHPMailer;
use Psr\Container\ContainerInterface;
use Psr\Http\Message\ResponseFactoryInterface;
use Slim\Psr7\Factory\ResponseFactory;

return [
    'hardcode.value' => 'test',
    Psr\Log\LoggerInterface::class => DI\factory(function () {
        $log = new Logger('slim');
        $log->pushHandler(new StreamHandler(__DIR__ . '/../../storage/app.log', Level::Debug));
        return $log;
    }),
    ResponseFactoryInterface::class => function (ContainerInterface $container) {
        return $container->get(ResponseFactory::class);
    },
    PDO::class => DI\factory(function () {
        $host = $_ENV['DB_HOST'];
        $username = $_ENV['DB_USER'];
        $password = $_ENV['DB_PASSWORD'];
        $database = $_ENV['DB_DATABASE'];
        $port = $_ENV['DB_PORT'];
        return new PDO("mysql:dbname={$database};host={$host};port={$port}", $username, $password);
    }),
    \PHPMailer\PHPMailer\PHPMailer::class => DI\factory(function () {
        $mailer = new PHPMailer(true);
        $mailer->isSMTP();
        $mailer->Host = $_ENV['MAIL_HOST'];
        $mailer->SMTPAuth = false;
        $mailer->Username = $_ENV['MAIL_USERNAME'];
        $mailer->Password = $_ENV['MAIL_PASSWORD'];
        $mailer->SMTPSecure = false;
        $mailer->Port = $_ENV['MAIL_PORT'];

        $mailer->setFrom('from@example.com', 'Mailer');
        return $mailer;
    }),
    VerificationMailerInterface::class => DI\autowire(\App\Services\PhpMailerService::class),
    
];

