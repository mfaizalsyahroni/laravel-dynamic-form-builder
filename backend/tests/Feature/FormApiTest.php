<?php

namespace Tests\Feature;

use App\Models\Form;
use App\Models\FormField;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FormApiTest extends TestCase
{
    use RefreshDatabase;
    public function test_can_get_form(): void
    {
        $form = Form::create([
            'external_id' => 'test-form-1',
            'name' => 'Test Form',
        ]);

        FormField::create([
            'form_id' => $form->id,
            'external_id' => 'test-field',
            'label' => 'Test Field',
            'type' => 'text',
            'orm_only' => 'no',
        ]);

        $response = $this->getJson("/api/forms/{$form->external_id}");

        $response
            ->assertStatus(200)
            ->assertJsonStructure([
                '*' => ['id', 'name', 'payloads']
            ]);
    }


    public function test_can_submit_form(): void
    {
        $form = Form::create([
            'external_id' => 'test-form-2',
            'name' => 'Test Form',
        ]);

        $payload = [
            'answers' => [
                'test-field' => 'test value'
            ]
        ];

        $response = $this->postJson(
            "/api/forms/{$form->external_id}/submit",
            $payload
        );

        $response
            ->assertStatus(200)
            ->assertJson(['message' => 'Form berhasil dikirim']);

        $this->assertDatabaseHas('form_submissions', [
            'form_id' => $form->id
        ]);
    }


    public function test_form_not_found(): void
    {
        $this->getJson('/api/forms/not-found')
            ->assertNotFound()
            ->assertJson([
                'message' => 'Form Not Found'
            ]);
    }

}