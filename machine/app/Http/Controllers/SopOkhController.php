<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SopOkhController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $sops = config('sop_okh.sops', []);

        $data = [];

        foreach ($sops as $code => $sop) {
            $data[] = [
                'code' => $code,
                'unit' => $sop['unit'],
                'title' => $sop['title'],
                'number' => $sop['number'],
                'created_at' => $sop['created_at'],
                'total_steps' => count($sop['steps']),
            ];
        }

        return response()->json([
            'status' => 'success',
            'data' => $data,
        ]);
    }

    public function show($code)
    {
        $sops = config('sop_okh.sops', []);

        if (!array_key_exists($code, $sops)) {
            abort(404);
        }

        return response()->json([
            'status' => 'success',
            'data' => array_merge(
                ['code' => $code],
                $sops[$code]
            ),
        ]);
    }
}
