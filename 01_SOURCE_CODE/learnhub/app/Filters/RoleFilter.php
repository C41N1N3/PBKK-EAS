<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('logged_in')) {
            return redirect()->to('/login')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        $allowedRoles = $arguments ?? [];
        $currentRole  = (string) session()->get('role');

        if (! in_array($currentRole, $allowedRoles, true)) {
            $response = service('response');

            return $response->setStatusCode(403)
                ->setBody(view('errors/html/error_403', [
                    'role'    => $currentRole,
                    'allowed' => $allowedRoles,
                ]));
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
