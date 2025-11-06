<?php

namespace App\Security;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Symfony\Component\Security\Http\EntryPoint\AuthenticationEntryPointInterface;

class AccessDeniedEntryPoint implements AuthenticationEntryPointInterface
{
    public function start(Request $request, ?\Symfony\Component\Security\Core\Exception\AuthenticationException $authException = null): Response
    {
        // Throw AccessDeniedException which Symfony will convert to 403 Forbidden
        throw new AccessDeniedException('The user doesn\'t have ROLE_USER.');
    }
}

