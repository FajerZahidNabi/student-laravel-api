<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentApiController extends Controller
{
    public function register(Request $req)
{
    // Read raw request body and attempt to decode JSON
    $raw = $req->getContent();
    $data = json_decode($raw, true);

    // Fall back to normal input() if JSON decode failed
    $username = $data['username'] ?? $req->input('username');
    $password = $data['password'] ?? $req->input('password');

    if (!$username || !$password) {
        return response()->json([
            'ok'    => false,
            'data'  => 'username and password required',
            'debug' => [
                'raw'  => $raw,
                'json' => $data,
                'input' => $req->all()
            ]
        ], 400);
    }

    // If we get here, success (keep your real registration logic here)
    return response()->json(['ok' => true, 'data' => 'registered']);
}



    public function login(Request $req)
    {
        $username = $req->input('username');
        $password = $req->input('password');

        if (!$username || !$password) {
            return response()->json(['ok' => false, 'data' => 'username and password required'], 400);
        }

        // stub: generate a fake token for testing (replace with real auth later)
        $token = bin2hex(random_bytes(8));
        return response()->json(['ok' => true, 'data' => ['token' => $token, 'user' => $username]]);
    }

    public function addStudent(Request $req)
    {
        // Authentication check placeholder: implement real check later
        $name = $req->input('name');
        $age  = (int)$req->input('age', 0);
        if (!$name || $age <= 0) {
            return response()->json(['ok' => false, 'data' => 'name and valid age required'], 400);
        }

        $row = ['id' => rand(1, 9999), 'name' => $name, 'age' => $age];
        return response()->json(['ok' => true, 'data' => $row], 201);
    }

    public function updateStudent(Request $req)
    {
        $id = (int)$req->input('id', 0);
        if ($id <= 0) return response()->json(['ok' => false, 'data' => 'valid id required'], 400);

        $row = ['id' => $id, 'name' => $req->input('name'), 'age' => (int)$req->input('age', 0)];
        return response()->json(['ok' => true, 'data' => $row]);
    }

    public function deleteStudent(Request $req)
    {
        $id = (int)$req->input('id', 0);
        if ($id <= 0) return response()->json(['ok' => false, 'data' => 'valid id required'], 400);

        return response()->json(['ok' => true, 'data' => 'deleted']);
    }

    public function listStudents(Request $req)
    {
        $rows = [
            ['id' => 1, 'name' => 'Johnny Doe', 'age' => 22],
        ];
        return response()->json(['ok' => true, 'data' => $rows]);
    }
}
