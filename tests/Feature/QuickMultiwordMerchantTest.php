<?php

namespace Tests\Feature;

use App\Support\QuickMerchantMatching;
use Tests\TestCase;

class QuickMultiwordMerchantTest extends TestCase
{
    public function test_nonadjacent_words_match(): void
    {
        $rule = '@all:["APPLE.COM/BILL","CA"]';

        $this->assertTrue(QuickMerchantMatching::matches(
            'APPLE.COM/BILL 866-712-7753 CA Card 15', $rule
        ));

        $this->assertTrue(QuickMerchantMatching::matches(
            'CA APPLE.COM/BILL purchase', $rule
        ));

        $this->assertFalse(QuickMerchantMatching::matches(
            'APPLE.COM/BILL purchase in OR', $rule
        ));
    }

    public function test_legacy_phrases_still_work(): void
    {
        $this->assertTrue(QuickMerchantMatching::matches(
            'PACIFIC POWER PAYMENT', 'Pacific Power'
        ));

        $this->assertFalse(QuickMerchantMatching::matches(
            'PACIFIC SOMETHING POWER', 'Pacific Power'
        ));
    }

    public function test_malformed_and_empty_rules_do_not_match(): void
    {
        $this->assertFalse(QuickMerchantMatching::matches(
            'APPLE.COM/BILL CA', '@all:invalid'
        ));

        $this->assertFalse(QuickMerchantMatching::matches(
            'APPLE.COM/BILL CA', ''
        ));

        $this->assertFalse(QuickMerchantMatching::matches(
            'APPLE.COM/BILL CA', '@all:["","CA"]'
        ));
    }
}
