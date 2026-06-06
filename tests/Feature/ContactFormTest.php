<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_form_stores_valid_message(): void
    {
        $response = $this->post(route('kontak.store'), [
            'nama' => 'Mahasiswa Demo',
            'email' => 'mahasiswa@example.test',
            'subjek' => 'Pertanyaan SIM ORMAWA',
            'pesan' => 'Saya ingin bertanya mengenai layanan informasi ORMAWA.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Mahasiswa Demo',
            'email' => 'mahasiswa@example.test',
            'subject' => 'Pertanyaan SIM ORMAWA',
            'status' => 'unread',
        ]);
    }

    public function test_contact_form_rejects_invalid_email(): void
    {
        $this->post(route('kontak.store'), [
            'nama' => 'Mahasiswa Demo',
            'email' => 'bukan-email',
            'subjek' => 'Pertanyaan',
            'pesan' => 'Isi pesan valid dan cukup panjang.',
        ])->assertSessionHasErrors('email');
    }

    public function test_contact_form_rejects_empty_message(): void
    {
        $this->post(route('kontak.store'), [
            'nama' => 'Mahasiswa Demo',
            'email' => 'mahasiswa@example.test',
            'subjek' => 'Pertanyaan',
            'pesan' => '',
        ])->assertSessionHasErrors('pesan');
    }

    public function test_contact_form_is_rate_limited(): void
    {
        for ($i = 0; $i < 3; $i++) {
            $this->post(route('kontak.store'), [
                'nama' => 'Mahasiswa Demo',
                'email' => "mahasiswa{$i}@example.test",
                'subjek' => 'Pertanyaan',
                'pesan' => 'Isi pesan valid dan cukup panjang.',
            ])->assertRedirect();
        }

        $this->post(route('kontak.store'), [
            'nama' => 'Mahasiswa Demo',
            'email' => 'mahasiswa4@example.test',
            'subjek' => 'Pertanyaan',
            'pesan' => 'Isi pesan valid dan cukup panjang.',
        ])->assertTooManyRequests();
    }
}
