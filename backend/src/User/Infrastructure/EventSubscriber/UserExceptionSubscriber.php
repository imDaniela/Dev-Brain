<?php

namespace App\User\Infrastructure\EventSubscriber;

use App\Shared\Infrastructure\Response\ApiResponse;
use App\User\Domain\Exception\UserException;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\KernelEvents;

final class UserExceptionSubscriber implements EventSubscriberInterface
{
    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::EXCEPTION => 'onKernelException',
        ];
    }

    public function onKernelException(ExceptionEvent $event): void
    {
        $exception = $event->getThrowable();

        if (!$exception instanceof UserException) {
            return;
        }

        $event->setResponse(
            ApiResponse::error($exception->getMessage(), $exception->getHttpCode())
        );
    }
}