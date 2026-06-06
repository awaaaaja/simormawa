<?php

namespace Tests\Browser;

use App\Models\User;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class AuditBrowserTest extends DuskTestCase
{
    public function test_guest_redirects_to_admin_login(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->logout()
                ->visit('/admin')
                ->waitForLocation('/admin/login')
                ->assertPathIs('/admin/login')
                ->assertSee('Masuk');
        });
    }

    public function test_super_admin_can_login_to_dashboard(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->signIn($browser, 'superadmin@simormawa.test');

            $browser->assertPathIs('/admin')
                ->assertSee('Dasbor')
                ->assertSee('Selamat Datang');
        });
    }

    public function test_admin_hima_scope_only_shows_own_proposals(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->signInDirectly($browser, 'hima@simormawa.test');

            $browser->visit('/admin/proposals')
                ->waitForText('Workshop Pemrograman Web')
                ->assertSee('Workshop Pemrograman Web')
                ->assertSee('Kompetisi Coding Antar Kampus')
                ->assertDontSee('Festival Seni Mahasiswa');
        });
    }

    public function test_mpm_can_view_proposals_but_cannot_create_structure(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->signInDirectly($browser, 'mpm@simormawa.test');

            $browser->visit('/admin/proposals')
                ->waitForText('Proposal')
                ->assertSee('Workshop Pemrograman Web')
                ->visit('/admin/ormawa-members/create')
                ->assertSee('403');
        });
    }

    public function test_bem_cannot_manage_structure_or_export_all_proposals(): void
    {
        $this->browse(function (Browser $browser): void {
            $this->signInDirectly($browser, 'bem@simormawa.test');

            $browser->visit('/admin/ormawa-members/create')
                ->assertSee('403')
                ->visit('/export/proposal/pdf')
                ->assertSee('403');
        });
    }

    public function test_public_pages_render_without_horizontal_overflow(): void
    {
        $pages = [
            '/',
            '/profil',
            '/ormawa',
            '/ormawa/hima-informatika',
            '/berita',
            '/berita/mpm-gelar-forum-aspirasi-mahasiswa-bulanan',
            '/kalender',
            '/aspirasi',
            '/arsip',
            '/galeri',
            '/kontak',
        ];

        $this->browse(function (Browser $browser) use ($pages): void {
            foreach ($pages as $page) {
                $browser->visit($page)
                    ->assertDontSee('Server Error')
                    ->assertScript('return document.documentElement.scrollWidth <= document.documentElement.clientWidth', true)
                    ->resize(390, 844)
                    ->assertScript('return document.documentElement.scrollWidth <= document.documentElement.clientWidth', true)
                    ->resize(1280, 900);
            }
        });
    }

    public function test_public_search_and_filters_work(): void
    {
        $this->browse(function (Browser $browser): void {
            $browser->visit('/ormawa?q=Informatika')
                ->waitForText('HIMA Informatika')
                ->assertSee('HIMA Informatika')
                ->assertDontSee('UKM Seni')
                ->visit('/ormawa?jenis=UKM')
                ->waitForText('UKM Seni')
                ->assertSee('UKM Seni')
                ->assertSee('UKM Olahraga')
                ->assertDontSee('HIMA Informatika')
                ->visit('/berita?kategori=Prestasi%20Mahasiswa')
                ->waitForText('BEM Adzkia Raih Penghargaan ORMAWA Terbaik')
                ->assertSee('BEM Adzkia Raih Penghargaan ORMAWA Terbaik')
                ->assertDontSee('MPM Gelar Forum Aspirasi Mahasiswa Bulanan');
        });
    }

    public function test_contact_form_submits_and_persists_message(): void
    {
        $email = 'browser-contact-'.now()->timestamp.'@example.test';

        $this->browse(function (Browser $browser) use ($email): void {
            $browser->visit('/kontak')
                ->script([
                    "document.querySelector('input[name=nama]').value = 'Mahasiswa Browser';",
                    "document.querySelector('input[name=email]').value = '{$email}';",
                    "document.querySelector('input[name=subjek]').value = 'Uji Kontak Browser';",
                    "document.querySelector('textarea[name=pesan]').value = 'Pesan ini dikirim dari pengujian browser SIM ORMAWA.';",
                    "document.querySelector('form[action$=\"/kontak\"]').submit();",
                ]);

            $browser
                ->waitForText('Pesan berhasil dikirim')
                ->assertSee('Pesan berhasil dikirim');
        });

        $this->assertDatabaseHas('contact_messages', [
            'email' => $email,
            'subject' => 'Uji Kontak Browser',
        ]);
    }

    private function signIn(Browser $browser, string $email): void
    {
        $browser->driver->manage()->deleteAllCookies();

        $browser
            ->visit('/admin/login')
            ->waitFor('#form\\.email')
            ->click('#form\\.email')
            ->keys('#form\\.email', $email)
            ->click('#form\\.password')
            ->keys('#form\\.password', 'password')
            ->press('Masuk')
            ->waitForLocation('/admin')
            ->waitForText('Dasbor');
    }

    private function signInDirectly(Browser $browser, string $email): void
    {
        $userId = User::where('email', $email)->value('id');

        $browser->driver->manage()->deleteAllCookies();

        $browser->visit('/_dusk/login/'.$userId)
            ->visit('/admin')
            ->waitForText('Dasbor');
    }
}
