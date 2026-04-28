<?php

namespace App\User\Infrastructure\Controller;

use App\Shared\Infrastructure\Response\ApiResponse;
use App\User\Application\Command\LoginCommand;
use App\User\Application\DTO\AuthDTO;
use App\User\Infrastructure\Request\LoginRequest;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Messenger\Stamp\HandledStamp;
use Symfony\Component\Routing\Attribute\Route;

#[OA\Tag(name: 'Auth', description: 'Authentication operations')]
#[Route('/api/auth', name: 'auth_')]
final class AuthController extends AbstractController
{
    public function __construct(
       private readonly MessageBusInterface $commandBus,
    ) {}

    #[OA\Post(
        summary: 'Login with email and password',
        requestBody: new OA\RequestBody(
            description: 'Credentials',
            required: true,
            content: new OA\JsonContent(
                required: ['email', 'password'],
                properties: [
                    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'user@example.com'),
                    new OA\Property(property: 'password', type: 'string', format: 'password', example: 'password123'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Login successful',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiSuccessResponse')
            ),
            new OA\Response(
                response: 401,
                description: 'Invalid credentials',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
            ),
            new OA\Response(
                response: 400,
                description: 'Validation error',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
            ),
        ]
    )]
    #[Route('/login', name: 'login', methods: ['POST'])]
    public function login(LoginRequest $request): JsonResponse
    {
        $payload = $request->toPayload();
        $command = new LoginCommand($payload['email'], $payload['password']);
        $envelope = $this->commandBus->dispatch($command);

        /** @var HandledStamp $handled */
        $handled = $envelope->last(HandledStamp::class);

        /** @var AuthDTO $token */
        $token = $handled?->getResult();

        return ApiResponse::success('Login successful', ['token' => $token->token]);
    }
}