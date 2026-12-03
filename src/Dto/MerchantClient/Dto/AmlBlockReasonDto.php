<?php

declare(strict_types = 1);

namespace DvNet\DvNetClient\Dto\MerchantClient\Dto;

class AmlBlockReasonDto
{
    public function __construct(
        public readonly string $riskType,
        public readonly string $threshold,
        public readonly string $value,
    ) {
    }
}
