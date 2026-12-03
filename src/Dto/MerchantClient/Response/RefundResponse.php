<?php

declare(strict_types = 1);

namespace DvNet\DvNetClient\Dto\MerchantClient\Response;

use DateTimeImmutable;
use DvNet\DvNetClient\Dto\MerchantClient\Dto\AmlBlockReasonDto;

class RefundResponse
{
    /**
     * @param AmlBlockReasonDto[] $blockReasons
     */
    public function __construct(
        public readonly string $id,
        public readonly string $blockedTransactionId,
        public readonly string $walletId,
        public readonly string $storeId,
        public readonly ?string $transferId,
        public readonly string $destinationAddress,
        public readonly string $status,
        public readonly ?string $email,
        public readonly string $authMethod,
        public readonly ?DateTimeImmutable $reviewedAt,
        public readonly DateTimeImmutable $createdAt,
        public readonly ?DateTimeImmutable $updatedAt,
        public readonly string $transactionId,
        public readonly string $txHash,
        public readonly string $amount,
        public readonly ?string $amountUsd,
        public readonly string $currencyId,
        public readonly string $currencyCode,
        public readonly string $blockchain,
        public readonly string $fromAddress,
        public readonly string $toAddress,
        public readonly string $riskLevel,
        public readonly string $score,
        public readonly array $blockReasons,
        public readonly ?DateTimeImmutable $executeAfter,
        public readonly ?string $lastError,
    ) {
    }
}
