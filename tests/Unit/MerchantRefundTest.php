<?php

declare(strict_types = 1);

namespace Unit;

use DateTimeImmutable;
use DvNet\DvNetClient\Dto\MerchantClient\Dto\AmlBlockReasonDto;
use DvNet\DvNetClient\Exceptions\DvNetNetworkException;
use DvNet\DvNetClient\MerchantClient;
use DvNet\DvNetClient\MerchantMapper;
use DvNet\DvNetClient\SimpleHttp\Response;
use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;

class MerchantRefundTest extends TestCase
{
    private const HOST = 'https://dv-net.example';
    private const API_KEY = 'test-key';
    private const BLOCKED_ID = 'e0d54333-5d21-4947-ae00-b334fef67855';
    private const REFUND_ID = '7d79915d-8433-4ad0-92e4-8e073fa375e6';
    private const REFUND_PATH = '/api/v1/external/blocked-transactions/' . self::BLOCKED_ID . '/refund';
    private const DESTINATION = 'refund-address';

    public function testEstimateRefund(): void
    {
        $client = $this->makeClient('POST', self::REFUND_PATH . '/estimate', ['destination_address' => self::DESTINATION], [
            'data' => [
                'blocked_transaction_id' => self::BLOCKED_ID,
                'destination_address' => self::DESTINATION,
                'from_address' => 'wallet-address',
                'amount' => '0.123456789012345678',
                'currency_id' => 'ETH',
                'estimated_fee' => '0.001',
                'fee_currency_id' => 'ETH',
                'fee_from_amount' => false,
                'amount_to_receive' => null,
                'fee_covered' => false,
                'fee_balance' => '0',
                'fee_shortage' => '0.001',
                'activation_required' => false,
                'requires_review' => true,
                'code_required' => true,
            ],
        ]);

        $estimate = $client->estimateRefund(self::BLOCKED_ID, self::DESTINATION);

        self::assertSame(self::BLOCKED_ID, $estimate->blockedTransactionId);
        self::assertSame('0.123456789012345678', $estimate->amount);
        self::assertSame('0.001', $estimate->estimatedFee);
        self::assertSame('0.001', $estimate->feeShortage);
        self::assertFalse($estimate->feeCovered);
        self::assertTrue($estimate->codeRequired);
        self::assertNull($estimate->amountToReceive);
    }

    public function testSendRefundCodeAcceptsNullData(): void
    {
        $client = $this->makeClient('POST', self::REFUND_PATH . '/send-code', ['destination_address' => self::DESTINATION], [
            'code' => 200,
            'message' => 'confirmation code has been sent to the wallet email',
            'data' => null,
        ]);

        $client->sendRefundCode(self::BLOCKED_ID, self::DESTINATION);
    }

    public function testSendRefundCodePropagatesRateLimitError(): void
    {
        $client = $this->makeClient('POST', self::REFUND_PATH . '/send-code', ['destination_address' => self::DESTINATION], [
            'message' => 'too many requests',
        ], statusCode: 429);

        $this->expectException(DvNetNetworkException::class);
        $this->expectExceptionCode(429);

        $client->sendRefundCode(self::BLOCKED_ID, self::DESTINATION);
    }

    public function testCreateRefundWithoutCode(): void
    {
        $client = $this->makeClient('POST', self::REFUND_PATH, ['destination_address' => self::DESTINATION], [
            'data' => self::refundData() + ['execute_after' => '2026-12-03T13:00:00Z'],
        ]);

        $refund = $client->createRefund(self::BLOCKED_ID, self::DESTINATION);

        self::assertSame(self::REFUND_ID, $refund->id);
        self::assertSame('scheduled', $refund->status);
        self::assertNull($refund->amountUsd);
        self::assertNull($refund->reviewedAt);
        self::assertNull($refund->transferId);
        self::assertEquals(new DateTimeImmutable('2026-12-03T13:00:00Z'), $refund->executeAfter);
        self::assertEquals([new AmlBlockReasonDto('TOTAL_RISK_SCORE', '0.90', '0.95')], $refund->blockReasons);
    }

    public function testCreateRefundWithCode(): void
    {
        $client = $this->makeClient('POST', self::REFUND_PATH, ['destination_address' => self::DESTINATION, 'code' => '012345'], [
            'data' => array_replace(self::refundData(), ['status' => 'pending_review', 'auth_method' => 'api_email']),
        ]);

        $refund = $client->createRefund(self::BLOCKED_ID, self::DESTINATION, code: '012345');

        self::assertSame('pending_review', $refund->status);
        self::assertSame('api_email', $refund->authMethod);
        self::assertNull($refund->executeAfter);
    }

    public function testGetRefundUsesRefundIdAndRequestOverrides(): void
    {
        $client = $this->makeClient('GET', '/api/v1/external/refunds/' . self::REFUND_ID, null, [
            'data' => array_replace(self::refundData(), [
                'status' => 'failed',
                'amount_usd' => 0,
                'block_reasons' => null,
                'last_error' => 'insufficient funds',
            ]),
        ], host: 'https://override.example', apiKey: 'override-key');

        $refund = $client->getRefund(self::REFUND_ID, xApiKey: 'override-key', host: 'https://override.example');

        self::assertSame(self::REFUND_ID, $refund->id);
        self::assertSame(self::BLOCKED_ID, $refund->blockedTransactionId);
        self::assertSame('0', $refund->amountUsd);
        self::assertSame([], $refund->blockReasons);
        self::assertSame('insufficient funds', $refund->lastError);
        self::assertEquals(new DateTimeImmutable('2026-12-03T12:00:00Z'), $refund->createdAt);
    }

    private static function refundData(): array
    {
        return [
            'id' => self::REFUND_ID,
            'blocked_transaction_id' => self::BLOCKED_ID,
            'wallet_id' => 'wallet-id',
            'store_id' => 'store-id',
            'transfer_id' => null,
            'destination_address' => self::DESTINATION,
            'status' => 'scheduled',
            'email' => null,
            'auth_method' => 'api',
            'reviewed_at' => null,
            'created_at' => '2026-12-03T12:00:00Z',
            'updated_at' => null,
            'transaction_id' => 'transaction-id',
            'tx_hash' => 'tx-hash',
            'amount' => '0.123456789012345678',
            'amount_usd' => null,
            'currency_id' => 'ETH',
            'currency_code' => 'ETH',
            'blockchain' => 'ethereum',
            'from_address' => 'sender-address',
            'to_address' => 'wallet-address',
            'risk_level' => 'high',
            'score' => '0.95',
            'block_reasons' => [['risk_type' => 'TOTAL_RISK_SCORE', 'threshold' => '0.90', 'value' => '0.95']],
        ];
    }

    private function makeClient(
        string $method,
        string $path,
        ?array $body,
        array $payload,
        int $statusCode = 200,
        string $host = self::HOST,
        string $apiKey = self::API_KEY,
    ): MerchantClient {
        $httpClient = $this->createMock(ClientInterface::class);
        $httpClient->expects($this->once())->method('sendRequest')->willReturnCallback(
            static function (RequestInterface $request) use ($method, $host, $path, $apiKey, $body, $statusCode, $payload): Response {
                self::assertSame($method, $request->getMethod());
                self::assertSame($host . $path, (string) $request->getUri());
                self::assertSame($apiKey, $request->getHeaderLine('x-api-key'));

                if ($body === null) {
                    self::assertSame('', (string) $request->getBody());
                } else {
                    self::assertSame('application/json', $request->getHeaderLine('Content-Type'));
                    self::assertSame($body, json_decode((string) $request->getBody(), true, flags: JSON_THROW_ON_ERROR));
                }

                $response = new Response(statusCode: $statusCode);
                $response->getBody()->write(json_encode($payload, JSON_THROW_ON_ERROR));
                $response->getBody()->rewind();

                return $response;
            },
        );

        return new MerchantClient($httpClient, new MerchantMapper(), self::HOST, self::API_KEY);
    }
}
