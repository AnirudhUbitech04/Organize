<?php

// namespace App\Filters;

// use CodeIgniter\HTTP\RequestInterface;
// use CodeIgniter\HTTP\ResponseInterface;
// use CodeIgniter\Filters\FilterInterface;

// class Cors implements FilterInterface
// {
//     public function before(RequestInterface $request, $arguments = null)
//     {
//         $origin = $request->getHeaderLine('Origin');

//         if ($origin) {
//             header('Access-Control-Allow-Origin: ' . $origin);
//             header('Vary: Origin');
//         }

//         header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE');
//         header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
//         header('Access-Control-Allow-Credentials: true');

//         // Preflight OPTIONS request handle
//         if ($request->getMethod() === 'OPTIONS') {
//             http_response_code(200); 
//             echo 'OK';
//             exit();
//         }
//     }

//     public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
//     {
//     }
// }
