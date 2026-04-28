<?php

namespace App\User\Infrastructure\Controller;

use App\Shared\Infrastructure\Response\ApiResponse;
use App\User\Application\Collection\UserCollection;
use App\User\Application\Command\CreateUserCommand;
use App\User\Application\Command\DeleteUserCommand;
use App\User\Application\Command\UpdateUserCommand;
use App\User\Application\DTO\UserDTO;
use App\User\Application\Query\GetAllUsersQuery;
use App\User\Application\Query\GetUserByIdQuery;
use App\User\Infrastructure\Request\CreateUserRequest;
use App\User\Infrastructure\Request\UpdateUserRequest;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Messenger\Stamp\HandledStamp;

#[OA\Tag(name: 'Users', description: 'User management operations')]
#[Route('/api/users', name: 'users_')]
final class UserController extends AbstractController
{
    public function __construct(
        private readonly MessageBusInterface $commandBus,
        private readonly MessageBusInterface $queryBus,
    ) {}

    #[OA\Get(
        summary: 'List all users with pagination',
        parameters: [
            new OA\Parameter(
                name: 'page',
                description: 'Page number (default: 1)',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'integer', default: 1)
            ),
            new OA\Parameter(
                name: 'limit',
                description: 'Items per page (default: 20, max: 100)',
                in: 'query',
                required: false,
                schema: new OA\Schema(type: 'integer', default: 20)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Users retrieved successfully',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiSuccessResponse')
            ),
        ]
    )]
    #[Route('', name: 'list', methods: ['GET'])]
    public function list(Request $request): JsonResponse
    {
        $page = (int) $request->query->get('page', 1);
        $limit = (int) $request->query->get('limit', 20);
        $limit = min(max($limit, 1), 100);

        $query = new GetAllUsersQuery($page, $limit);
        $envelope = $this->queryBus->dispatch($query);
            
        /** @var HandledStamp $handled */
        $handled = $envelope->last(HandledStamp::class);
        
        /** @var UserCollection $userCollection */
        $userCollection = $handled?->getResult();

        return ApiResponse::success('Users retrieved successfully', [
            'items' => $userCollection->toArray(),
            'count' => $userCollection->count(),
        ]);
    }

    #[OA\Get(
        summary: 'Get user by ID',
        parameters: [
            new OA\Parameter(
                name: 'id',
                description: 'User ID',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'User retrieved successfully',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiSuccessResponse')
            ),
            new OA\Response(
                response: 404,
                description: 'User not found',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
            ),
        ]
    )]
    #[Route('/{id}', name: 'get', methods: ['GET'])]
    public function get(int $id): JsonResponse
    {
        $query = new GetUserByIdQuery($id);
        $envelope = $this->queryBus->dispatch($query);
        
        /** @var HandledStamp $handled */
        $handled = $envelope->last(HandledStamp::class);
        
        /** @var UserDTO $user */
        $user = $handled?->getResult();

        return ApiResponse::success('User retrieved successfully', $user->jsonSerialize());
    }

    #[OA\Post(
        summary: 'Create a new user',
        requestBody: new OA\RequestBody(
            description: 'User data',
            required: true,
            content: new OA\JsonContent(
                required: ['email', 'password'],
                properties: [
                    new OA\Property(property: 'email', type: 'string', example: 'user@example.com'),
                    new OA\Property(property: 'password', type: 'string', format: 'password', example: 'password123', minLength: 8),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'User created successfully',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiSuccessResponse')
            ),
            new OA\Response(
                response: 400,
                description: 'Validation error',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
            ),
            new OA\Response(
                response: 409,
                description: 'User already exists',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
            ),
        ]
    )]
    #[Route('', name: 'create', methods: ['POST'])]
    public function create(CreateUserRequest $request): JsonResponse
    {
        $payload = $request->toPayload();
        $command = new CreateUserCommand($payload['email'], $payload['password']);
        $envelope = $this->commandBus->dispatch($command);

        /** @var HandledStamp $handled */
        $handled = $envelope->last(HandledStamp::class);

        /** @var UserDTO $user */
        $user = $handled?->getResult();

        return ApiResponse::created('User created successfully', $user->jsonSerialize());
    }

    #[OA\Put(
        summary: 'Update an existing user',
        parameters: [
            new OA\Parameter(
                name: 'id',
                description: 'User ID',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
        ],
        requestBody: new OA\RequestBody(
            description: 'User data (all fields optional - only provided fields will be updated)',
            required: false,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'email', type: 'string', example: 'newemail@example.com'),
                    new OA\Property(property: 'password', type: 'string', format: 'password', example: 'newpassword123', minLength: 8),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'User updated successfully',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiSuccessResponse')
            ),
            new OA\Response(
                response: 400,
                description: 'Validation error',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
            ),
            new OA\Response(
                response: 404,
                description: 'User not found',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
            ),
            new OA\Response(
                response: 409,
                description: 'User already exists',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
            ),
        ]
    )]
    #[Route('/{id}', name: 'update', methods: ['PUT'])]
    public function update(UpdateUserRequest $request, int $id): JsonResponse
    {
        $payload = $request->toPayload();
        $payload['id'] = $id;

        $command = new UpdateUserCommand($payload['id'], $payload['email'], $payload['password']);
        $envelope = $this->commandBus->dispatch($command);
        
        /** @var HandledStamp $handled */
        $handled = $envelope->last(HandledStamp::class);
        
        /** @var UserDTO $user */
        $user = $handled?->getResult();

        return ApiResponse::success('User updated successfully', $user->jsonSerialize());
    }

    #[OA\Delete(
        summary: 'Delete a user',
        parameters: [
            new OA\Parameter(
                name: 'id',
                description: 'User ID',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
        ],
        responses: [
            new OA\Response(
                response: 204,
                description: 'User deleted successfully'
            ),
            new OA\Response(
                response: 404,
                description: 'User not found',
                content: new OA\JsonContent(ref: '#/components/schemas/ApiErrorResponse')
            ),
        ]
    )]
    #[Route('/{id}', name: 'delete', methods: ['DELETE'])]
    public function delete(int $id): JsonResponse
    {
        $command = new DeleteUserCommand($id);
        $this->commandBus->dispatch($command);

        return ApiResponse::noContent('User deleted successfully');
    }
}