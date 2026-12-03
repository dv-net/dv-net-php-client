<?php

declare(strict_types = 1);

namespace DvNet\DvNetClient\Dto\MerchantClient\Response;

class RefundEstimateResponse
{
    public function __construct(
        public readonly string $blockedTransactionId,
        public readonly string $destinationAddress,
        public readonly string $fromAddress,
        public readonly string $amount,
        public readonly string $currencyId,
        public readonly ?string $estimatedFee,
        public readonly string $feeCurrencyId,
        public readonly bool $feeFromAmount,
        public readonly ?string $amountToReceive,
        public readonly bool $feeCovered,
        public readonly ?string $feeBalance,
        public readonly ?string $feeShortage,
        public readonly bool $activationRequired,
        public readonly bool $requiresReview,
        public readonly bool $codeRequired,
    ) {
    }
}
