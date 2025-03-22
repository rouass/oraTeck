<?php
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Str;

    function getStatusCode(string $status, string $configKey): int
    {
        $statusMap = [
            config("constants.{$configKey}.valid") => Response::HTTP_OK,
            config("constants.{$configKey}.expired") => Response::HTTP_GONE,
            config("constants.{$configKey}.used") => Response::HTTP_CONFLICT,
        ];

        return $statusMap[$status] ?? Response::HTTP_BAD_REQUEST;
    }

    function generateToken(): string
    {
        return Str::random(config('constants.token_length'));
    }