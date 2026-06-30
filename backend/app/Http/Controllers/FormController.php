<?php

namespace App\Http\Controllers;

use App\Models\Form;
use App\Models\FormSubmission;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FormController extends Controller
{
    // GET /api/form/{id}
    public function show(string $id): JsonResponse
    {
        $form = Form::where('external_id', $id)
            ->with('fields')
            ->first();

        if (!$form) {
            return response()->json(['message' => 'Form tidak ditemukan'], 404);
        }

        // reshape ke struktur yang diharapkan Vue (array of sections)
        $sections = Form::where('external_id', 'LIKE', $id . '%')
            ->with('fields')
            ->get()
            ->map(fn($f) => [
                'id'       => $f->external_id,
                'name'     => $f->name,
                'payloads' => $f->fields->map(fn($field) => [
                    'id'          => $field->external_id,
                    'label'       => $field->label,
                    'type'        => $field->type,
                    'sub_type'    => $field->sub_type,
                    'description' => $field->description,
                    'options'     => $field->options ?? [],
                    'parent_id'   => $field->parent_id,
                    'orm_only'    => $field->orm_only,
                    'answer'      => ['name' => '', 'value' => ''],
                ])
            ]);

        return response()->json($sections);
    }

    // POST /api/submit/{id}
    public function submit(Request $request, string $id): JsonResponse
    {
        $form = Form::where('external_id', $id)->first();

        if (!$form) {
            return response()->json(['message' => 'Form tidak ditemukan'], 404);
        }

        FormSubmission::create([
            'form_id' => $form->id,
            'answers' => $request->input('answers'),
        ]);

        return response()->json(['message' => 'Form berhasil dikirim']);
    }
}