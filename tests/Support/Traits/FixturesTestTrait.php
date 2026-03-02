<?php

namespace App\Tests\Support\Traits;

use Closure;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Testing\TestResponse;
use RonasIT\Support\Exceptions\ForbiddenExportModeException;

trait FixturesTestTrait
{
    protected static array $sequences;
    private array $requiredExpectationParameters = [
        'emails',
        'fixture',
    ];

    public function getJsonFixture(string $fixtureName, $assoc = true)
    {
        $fixtureName = $this->prepareFixtureName($fixtureName);

        return json_decode($this->getFixture($fixtureName), $assoc);
    }

    public function getFixture(string $fixtureName, $failIfNotExists = true): string
    {
        $path = $this->getFixturePath($fixtureName);

        if (file_exists($path)) {
            return file_get_contents($path);
        }

        if ($failIfNotExists) {
            $this->fail($path . ' fixture does not exist');
        }

        return '';
    }

    public function getFixturePath(string $fixtureName): string
    {
        $class = get_class($this);
        $explodedClass = explode('\\', $class);
        $className = Arr::last($explodedClass);

        return base_path("tests/fixtures/{$className}/{$fixtureName}");
    }

    public function assertEqualsFixture(string $fixture, $data, bool $exportMode = false): void
    {
        if ($this->globalExportMode || $exportMode) {
            $this->exportJson($fixture, $data);
        }

        $fixturePath = $this->prepareFixtureName($this->getFixturePath($fixture));
        $assertFailedMessage = "Failed asserting that the provided data equal to fixture: {$fixturePath}";

        $this->assertEquals(
            expected: $this->getJsonFixture($fixture),
            actual: $data,
            message: $assertFailedMessage,
        );
    }

    public function exportJson($fixture, $data): void
    {
        if ($data instanceof TestResponse) {
            $data = $data->json();
        }

        $fixture = $this->prepareFixtureName($fixture);

        $this->exportContent(json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), $fixture);
    }

    /**
     * @throws ForbiddenExportModeException
     */
    protected function exportContent(string $content, string $fixture): void
    {
        if (config('app.fail_export_json', true)) {
            throw new ForbiddenExportModeException();
        }

        $path = $this->getFixturePath($fixture);

        $this->makeFixtureDir($path);

        file_put_contents($path, $content);
    }

    public function prepareSequences(array $except = []): void
    {
        $query = array_concat($this->getSequences(), function ($item) use ($except) {
            if (
                in_array($item->table_name, $except)
                || in_array("{$item->table_schema}.{$item->table_name}", $except)
            ) {
                return '';
            } else {
                $sequenceName = str_replace(["nextval('", "'::regclass)"], '', $item->column_default);
                $tableName = "{$item->table_schema}.{$item->table_name}";

                return "SELECT setval('{$sequenceName}', (select coalesce(max({$item->column_name}), 1) from " .
                    "{$tableName}), (case when (select max({$item->column_name}) from {$tableName}) " .
                    "is NULL then false else true end));\n";
            }
        });

        app('db.connection')->unprepared($query);
    }

    protected function getSequences()
    {
        if (empty(self::$sequences)) {
            self::$sequences = app('db.connection')
                ->table('information_schema.columns')
                ->select('table_name', 'table_schema', 'column_name', 'column_default')
                ->where('column_default', 'LIKE', 'nextval%')
                ->get()
                ->toArray();
        }

        return self::$sequences;
    }

    public function actingAs(Authenticatable $user, $guard = null): self
    {
        if (!self::$isJwtGuard) {
            return parent::actingAs($user, $guard);
        }

        $this->token = Auth::fromUser($user);

        return $this;
    }

    public function call($method, $uri, $parameters = [], $cookies = [], $files = [], $server = [], $content = null): TestResponse
    {
        if (self::$isJwtGuard && !empty($this->token)) {
            $server['HTTP_AUTHORIZATION'] = "Bearer {$this->token}";
        }

        return parent::call($method, $uri, $parameters, $cookies, $files, $server, $content);
    }

    public function json($method, $uri, array $data = [], array $headers = [], $options = 0): TestResponse
    {
        return parent::json($method, "{$uri}", $data, $headers);
    }

    protected function assertMailEquals(string $mailableClass, $emailChain, bool $exportMode = false): void
    {
        $emailChain = $this->prepareEmailChain($emailChain);
        $index = 0;

        Mail::assertQueued($mailableClass, $this->assertSentCallback($emailChain, $index, $exportMode));

        $this->assertCountMails($emailChain, $index);
    }

    protected function prepareEmailChain($emailChain): array
    {
        if (is_string($emailChain)) {
            $emailChain = $this->getJsonFixture($emailChain);
        }

        return (is_multidimensional($emailChain)) ? $emailChain : [$emailChain];
    }
    protected function assertSentCallback(array $emailChain, int &$index, bool $exportMode = false): Closure
    {
        return function ($mail) use ($emailChain, &$index, $exportMode) {
            $expectedMailData = Arr::get($emailChain, $index);
            $this->validateExpectationParameters($expectedMailData, $index);

            $this->assertSubject($expectedMailData, $mail);
            $this->assertEmailsList($expectedMailData, $mail, $index);
            $this->assertMailFixture($expectedMailData, $mail, $exportMode);
            $this->assertEmailFrom($expectedMailData, $mail);
            $this->assertAttachments($expectedMailData, $mail, $index);

            $index++;

            return true;
        };
    }

    protected function validateExpectationParameters(array $currentMail, int $index): void
    {
        foreach ($this->requiredExpectationParameters as $parameter) {
            if (!Arr::has($currentMail, $parameter)) {
                $this->fail("Missing required key \"{$parameter}\" in the input data set on the step: {$index}.");
            }
        }
    }

    protected function assertSubject(array $currentMail, Mailable $mail): void
    {
        $expectedSubject = Arr::get($currentMail, 'subject');

        if (!empty($expectedSubject)) {
            $subject = method_exists($mail, 'envelope') ? $mail->envelope()->subject : $mail->subject;

            $this->assertTrue(
                $mail->hasSubject($expectedSubject),
                "Failed assert that the expected subject \"{$expectedSubject}\" equals "
                . "to the actual \"{$subject}\"."
            );
        }
    }

    protected function assertCountMails(array $emailChain, int $index): void
    {
        $countData = count($emailChain);

        $this->assertEquals(
            $countData,
            $index,
            "Failed assert that send emails count are equals, expected send email count: {$countData}, actual {$index}."
        );
    }

    protected function assertEmailsList(array $expectedMailData, Mailable $mail, int $index): void
    {
        $sentEmails = Arr::pluck($mail->to, 'address');
        $emails = Arr::wrap($expectedMailData['emails']);

        $this->assertAddressesCount($emails, $mail, $index);
        $this->assertSentToEmailsList($sentEmails, $emails, $index);
    }

    protected function assertMailFixture(array $expectedMailData, Mailable $mail, bool $exportMode = false): void
    {
        $view = (method_exists($mail, 'content')) ? $mail->content()->view : $mail->view;
        $data = (method_exists($mail, 'content')) ? $mail->content()->with : $mail->viewData;
        $mailContent = view($view, $data)->render();

        if ($exportMode) {
            $this->exportContent($mailContent, $expectedMailData['fixture']);
        }

        $fixture = $this->getFixture($expectedMailData['fixture']);

        $this->assertEquals(
            $fixture,
            $mailContent,
            "Fixture {$expectedMailData['fixture']} does not equals rendered mail."
        );
    }

    protected function assertEmailFrom(array $currentMail, Mailable $mail): void
    {
        $expectedFrom = Arr::get($currentMail, 'from');

        if (!empty($expectedFrom)) {
            $expectedFrom = Arr::wrap($expectedFrom);

            foreach ($expectedFrom as $expected) {
                $expectedJson = json_encode($expected);
                $this->assertTrue(
                    $mail->hasFrom($expected['address'] ?? $expected, $expected['name'] ?? null),
                    "Email was not from expected address [{$expectedJson}]."
                );
            }
        }
    }

    protected function assertAttachments(array $currentMail, Mailable $mail, int $index): void
    {
        $attachments = Arr::get($currentMail, 'attachments', []);
        $className = get_class($mail);

        if (count($attachments)) {
            $this->assertTrue(
                method_exists($mail, 'assertHasAttachment'),
                "Class {$className} doesn't have method `assertHasAttachment` to check an attachment.",
            );

            foreach ($attachments as $attachment) {
                $mail->assertHasAttachment($attachment);
            }
        }
    }

    protected function assertAddressesCount(array $emails, Mailable $mail, int $index): void
    {
        $expectedAddressesCount = count($emails);
        $addressesCount = count($mail->to);

        $this->assertEquals(
            $expectedAddressesCount,
            $addressesCount,
            "Failed assert that email on the step {$index}, was sent to {$expectedAddressesCount} addresses, "
            . "actually email had sent to the {$addressesCount} addresses."
        );
    }

    protected function assertSentToEmailsList(array $sentEmails, array $emails, int $index): void
    {
        $emailList = implode(',', $sentEmails);

        foreach ($emails as $email) {
            $this->assertContains(
                $email,
                $sentEmails,
                "Block \"To\" on {$index} step doesn't contain '{$email}'. It only contains '{$emailList}'."
            );
        }
    }

    protected function mockedMail($emails, string $fixture, string $subject = '', $from = '', $attachments = []): array
    {
        return [
            'emails' => $emails,
            'fixture' => $fixture,
            'subject' => $subject,
            'from' => $from,
            'attachments' => $attachments,
        ];
    }

    protected function prepareFixtureName(string $fixtureName): string
    {
        return (str_contains($fixtureName, '.'))
            ? $fixtureName
            : "{$fixtureName}.json";
    }

    protected function makeFixtureDir(string $path): void
    {
        $dir = Str::beforeLast($path, '/');

        if (!is_dir($dir)) {
            mkdir(
                directory: $dir,
                recursive: true,
            );
        }
    }
}
