<?php

$router->post('/test', function (\Illuminate\Http\Request $request) {
    $this->validate($request, [
        'jari' => 'required|numeric'
    ]);

    $jari = $request->input('jari');
    $luas = pi() * $jari * $jari;

    return response()->json([
        'Luas Lingkaran' => round($luas, 2)
    ]);
});

