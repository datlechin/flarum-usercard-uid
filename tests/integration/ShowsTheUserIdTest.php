<?php

/*
 * This file is part of datlechin/flarum-usercard-uid.
 *
 * Copyright (c) 2022 Ngo Quoc Dat.
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

namespace Datlechin\UserCardUID\Tests\integration;

use Flarum\Locale\Translator;
use Flarum\Testing\integration\RetrievesAuthorizedUsers;
use Flarum\Testing\integration\TestCase;
use PHPUnit\Framework\Attributes\Test;

class ShowsTheUserIdTest extends TestCase
{
    use RetrievesAuthorizedUsers;

    protected function setUp(): void
    {
        parent::setUp();

        $this->extension('datlechin-usercard-uid');

        $this->prepareDatabase([
            'users' => [$this->normalUser()],
        ]);
    }

    #[Test]
    public function the_forum_sends_the_label_to_the_browser(): void
    {
        $response = $this->send($this->request('GET', '/'));

        $this->assertSame(200, $response->getStatusCode());

        $locale = (string) file_get_contents($this->tmpDir().'/public/assets/forum-en.js');

        $this->assertStringContainsString('"datlechin-usercard-uid.forum.user.id_text":"User ID: {id}"', $locale);
    }

    #[Test]
    public function the_label_shows_the_id(): void
    {
        $translator = $this->app()->getContainer()->make(Translator::class);

        $this->assertSame('User ID: 2', $translator->trans('datlechin-usercard-uid.forum.user.id_text', ['id' => '2']));
    }

    #[Test]
    public function a_guest_gets_the_id_with_the_profile(): void
    {
        $this->assertSame('2', $this->profileId('normal'));
    }

    #[Test]
    public function a_member_gets_the_id_with_another_users_profile(): void
    {
        $this->assertSame('1', $this->profileId('admin', 2));
    }

    private function profileId(string $username, ?int $actorId = null): mixed
    {
        $request = $this->request('GET', "/api/users/$username", $actorId ? ['authenticatedAs' => $actorId] : [])
            ->withQueryParams(['bySlug' => 'true']);

        $response = $this->send($request);

        $this->assertSame(200, $response->getStatusCode());

        $body = json_decode((string) $response->getBody(), true);

        return is_array($body) && is_array($body['data'] ?? null) ? $body['data']['id'] ?? null : null;
    }
}
