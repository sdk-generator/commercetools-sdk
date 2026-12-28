<?php

declare(strict_types=1);

namespace SdkTests;

use \CommercetoolsSDK\Api\ByProjectKey\Extensions\ValidateApi;
use \CommercetoolsSDK\Collections\ExtensionTriggerArray;
use \CommercetoolsSDK\Collections\ExtensionTrigger\Actions;
use \CommercetoolsSDK\DTOs\{ExtensionDraft, ExtensionTrigger, HttpDestination};
use \CommercetoolsSDK\Enums\{ExtensionAction, ExtensionResourceTypeId};
use \GuzzleHttp\Psr7\Response;
use \PHPUnit\Framework\TestCase;
use \Psr\Http\Message\RequestInterface;
use \SDKClient\Authentication\{Bearer, Security};
use \SDKClient\Transport\Transport;
use \SDKRuntime\Connector;

final class ExtensionValidateTest extends TestCase
{
    public function testValidationUsesTheTypedDraftAndAcceptsAnEmptyObject(): void
    {
        $transport = $this->createMock(Transport::class);
        $transport->expects($this->once())->method('send')
            ->willReturnCallback(static function (RequestInterface $request): Response {
                self::assertSame('POST', $request->getMethod());
                self::assertSame('/fixture-project/extensions/validate', $request->getUri()->getPath());
                self::assertSame('Bearer fixture-token', $request->getHeaderLine('Authorization'));
                self::assertJsonStringEqualsJsonString(
                    '{"destination":{"type":"HTTP","url":"https://receiver.example.test/extension"},
                      "triggers":[{"resourceTypeId":"cart","actions":["Create"]}]}',
                    (string) $request->getBody(),
                );

                return new Response(200, ['Content-Type' => 'application/json'], '{}');
            });

        $connector = new Connector(
            'https://api.example.test',
            http_errors: true,
            transport: $transport,
            security: new Security(['oauth_2_0' => new Bearer('fixture-token')]),
        );

        $destination = new HttpDestination();
        $destination->type = 'HTTP';
        $destination->url = 'https://receiver.example.test/extension';
        $trigger = new ExtensionTrigger();
        $trigger->resourceTypeId = ExtensionResourceTypeId::Cart;
        $trigger->actions = new Actions([ExtensionAction::Create]);
        $draft = new ExtensionDraft();
        $draft->destination = $destination;
        $draft->triggers = new ExtensionTriggerArray([$trigger]);

        ValidateApi::postByProjectKey('fixture-project', $draft, connector: $connector);
    }
}
