<?php

declare(strict_types=1);

namespace SdkTests;

use CommercetoolsSDK\ByProjectKey\Extensions\Validate;
use CommercetoolsSDK\Client;
use CommercetoolsSDK\Collections\ActionEnumArray;
use CommercetoolsSDK\Collections\Extension\TriggerArray;
use CommercetoolsSDK\Configuration;
use CommercetoolsSDK\DTOs\Extension\Draft;
use CommercetoolsSDK\DTOs\Extension\Trigger;
use CommercetoolsSDK\DTOs\HttpDestination;
use CommercetoolsSDK\Enums\ActionEnum;
use CommercetoolsSDK\Enums\ResourceTypeIdEnum;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use SDKGenerator\Runtime\Security\SecurityCredentials;

final class ExtensionValidateTest extends TestCase
{
    public function testValidationUsesTheTypedDraftAndAcceptsAnEmptyObject(): void
    {
        $transport = $this->createMock(ClientInterface::class);
        $transport->expects($this->once())
            ->method('sendRequest')
            ->willReturnCallback(static function (RequestInterface $request): ResponseInterface {
                self::assertSame('POST', $request->getMethod());
                self::assertSame('/fixture-project/extensions/validate', $request->getUri()->getPath());
                self::assertSame('Bearer fixture-token', $request->getHeaderLine('Authorization'));
                $wire = json_decode((string) $request->getBody(), true, 512, JSON_THROW_ON_ERROR);
                self::assertSame([
                    'destination' => ['type' => 'HTTP', 'url' => 'https://receiver.example.test/extension'],
                    'triggers' => [['resourceTypeId' => 'cart', 'actions' => ['Create']]],
                ], [
                    'destination' => ['type' => $wire['destination']['type'], 'url' => $wire['destination']['url']],
                    'triggers' => [[
                        'resourceTypeId' => $wire['triggers'][0]['resourceTypeId'],
                        'actions' => $wire['triggers'][0]['actions'],
                    ]],
                ]);
                return new Response(200, ['Content-Type' => 'application/json'], '{}');
            });

        $configuration = new Configuration();
        $configuration->baseUrl = 'https://api.example.test';
        $configuration->httpClient = $transport;
        $configuration->securityCredentials = new SecurityCredentials(['oauth_2_0' => 'fixture-token']);
        Client::configure($configuration);

        $destination = new HttpDestination();
        $destination->type = 'HTTP';
        $destination->url = 'https://receiver.example.test/extension';
        $trigger = new Trigger();
        $trigger->resourceTypeId = ResourceTypeIdEnum::Cart;
        $trigger->actions = new ActionEnumArray([ActionEnum::Create]);
        $draft = new Draft();
        $draft->destination = $destination;
        $draft->triggers = new TriggerArray([$trigger]);

        Validate::post('fixture-project', $draft);
    }
}
