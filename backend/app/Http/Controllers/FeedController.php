<?php

namespace App\Http\Controllers;

use App\Models\Form;
use App\Models\FormField;
use Illuminate\Http\JsonResponse;

class FeedController extends Controller
{
    public function consume(string $filePath): JsonResponse
    {
        // baca JSON dari file
        $json = file_get_contents($filePath);

        if (!$json) {
            return response()->json(['message' => 'File tidak ditemukan'], 404);
        }

        $sections = json_decode($json, true);

        if (!$sections) {
            return response()->json(['message' => 'JSON tidak valid'], 422);
        }

        foreach ($sections as $section) {
            // simpan atau update form per section
            $form = Form::updateOrCreate(
                ['external_id' => $section['id']],
                ['name'        => $section['name']],
            );

            foreach ($section['payloads'] as $payload) {
                FormField::updateOrCreate(
                    ['external_id' => $payload['id']],
                    [
                        'form_id'     => $form->id,
                        'external_id' => $payload['id'],
                        'label'       => $payload['label'],
                        'type'        => $payload['type'],
                        'sub_type'    => $payload['sub_type'] ?? null,
                        'description' => $payload['description'] ?? null,
                        'options'     => $payload['options'] ?? null,
                        'parent_id'   => $payload['parent_id'],
                        'orm_only'    => $payload['orm_only'],
                    ]
                );
            }
        }

        return response()->json(['message' => 'Feed berhasil dikonsumsi']);
    }
}