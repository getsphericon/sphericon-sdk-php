<?php

namespace Sphericon\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Store\BackedModel;
use Microsoft\Kiota\Abstractions\Store\BackingStore;
use Microsoft\Kiota\Abstractions\Store\BackingStoreFactorySingleton;
use Microsoft\Kiota\Abstractions\Types\Date;

/**
 * What one campaign spent on one day. The account, the campaign and the day name the row: sent again,it replaces the one before whole
*/
class AdSpendInput implements BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new AdSpendInput and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AdSpendInput
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AdSpendInput {
        return new AdSpendInput();
    }

    /**
     * Gets the accountId property value. The ad account, when you know it. It is a part of the row's name: send it always or never
     * @return AdPlatformId|null
    */
    public function getAccountId(): ?AdPlatformId {
        $val = $this->getBackingStore()->get('accountId');
        if (is_null($val) || $val instanceof AdPlatformId) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'accountId'");
    }

    /**
     * Gets the BackingStore property value. Stores model information.
     * @return BackingStore
    */
    public function getBackingStore(): BackingStore {
        return $this->backingStore;
    }

    /**
     * Gets the campaignId property value. The campaign's id at its platform, which names the campaign. Send it whenever you know it: acampaign can be renamed
     * @return AdPlatformId|null
    */
    public function getCampaignId(): ?AdPlatformId {
        $val = $this->getBackingStore()->get('campaignId');
        if (is_null($val) || $val instanceof AdPlatformId) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'campaignId'");
    }

    /**
     * Gets the campaignName property value. The campaign's name. Without `campaignId` it names the campaign, letter for letter: a row with an idand the same name is the same campaign, and the one sent last replaces the other. A name thatseveral ids have that day is refused
     * @return AdCampaignName|null
    */
    public function getCampaignName(): ?AdCampaignName {
        $val = $this->getBackingStore()->get('campaignName');
        if (is_null($val) || $val instanceof AdCampaignName) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'campaignName'");
    }

    /**
     * Gets the clicks property value. How often the ads were clicked; unknown when omitted
     * @return AdSpendCount|null
    */
    public function getClicks(): ?AdSpendCount {
        $val = $this->getBackingStore()->get('clicks');
        if (is_null($val) || $val instanceof AdSpendCount) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'clicks'");
    }

    /**
     * Gets the currency property value. The currency of `spend`
     * @return string|null
    */
    public function getCurrency(): ?string {
        $val = $this->getBackingStore()->get('currency');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'currency'");
    }

    /**
     * Gets the day property value. The day, in the ad account's own time zone
     * @return Date|null
    */
    public function getDay(): ?Date {
        $val = $this->getBackingStore()->get('day');
        if (is_null($val) || $val instanceof Date) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'day'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'accountId' => fn(ParseNode $n) => $o->setAccountId($n->getObjectValue([AdPlatformId::class, 'createFromDiscriminatorValue'])),
            'campaignId' => fn(ParseNode $n) => $o->setCampaignId($n->getObjectValue([AdPlatformId::class, 'createFromDiscriminatorValue'])),
            'campaignName' => fn(ParseNode $n) => $o->setCampaignName($n->getObjectValue([AdCampaignName::class, 'createFromDiscriminatorValue'])),
            'clicks' => fn(ParseNode $n) => $o->setClicks($n->getObjectValue([AdSpendCount::class, 'createFromDiscriminatorValue'])),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'day' => fn(ParseNode $n) => $o->setDay($n->getDateValue()),
            'impressions' => fn(ParseNode $n) => $o->setImpressions($n->getObjectValue([AdSpendCount::class, 'createFromDiscriminatorValue'])),
            'spend' => fn(ParseNode $n) => $o->setSpend($n->getStringValue()),
        ];
    }

    /**
     * Gets the impressions property value. How often the ads were shown; unknown when omitted
     * @return AdSpendCount|null
    */
    public function getImpressions(): ?AdSpendCount {
        $val = $this->getBackingStore()->get('impressions');
        if (is_null($val) || $val instanceof AdSpendCount) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'impressions'");
    }

    /**
     * Gets the spend property value. What the campaign spent that day, a decimal in the main unit of the currency with no more placesthan the currency has: `12.50` for USD, `1250` for JPY. Never negative
     * @return string|null
    */
    public function getSpend(): ?string {
        $val = $this->getBackingStore()->get('spend');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'spend'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('accountId', $this->getAccountId());
        $writer->writeObjectValue('campaignId', $this->getCampaignId());
        $writer->writeObjectValue('campaignName', $this->getCampaignName());
        $writer->writeObjectValue('clicks', $this->getClicks());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeDateValue('day', $this->getDay());
        $writer->writeObjectValue('impressions', $this->getImpressions());
        $writer->writeStringValue('spend', $this->getSpend());
    }

    /**
     * Sets the accountId property value. The ad account, when you know it. It is a part of the row's name: send it always or never
     * @param AdPlatformId|null $value Value to set for the accountId property.
    */
    public function setAccountId(?AdPlatformId $value): void {
        $this->getBackingStore()->set('accountId', $value);
    }

    /**
     * Sets the BackingStore property value. Stores model information.
     * @param BackingStore $value Value to set for the BackingStore property.
    */
    public function setBackingStore(BackingStore $value): void {
        $this->backingStore = $value;
    }

    /**
     * Sets the campaignId property value. The campaign's id at its platform, which names the campaign. Send it whenever you know it: acampaign can be renamed
     * @param AdPlatformId|null $value Value to set for the campaignId property.
    */
    public function setCampaignId(?AdPlatformId $value): void {
        $this->getBackingStore()->set('campaignId', $value);
    }

    /**
     * Sets the campaignName property value. The campaign's name. Without `campaignId` it names the campaign, letter for letter: a row with an idand the same name is the same campaign, and the one sent last replaces the other. A name thatseveral ids have that day is refused
     * @param AdCampaignName|null $value Value to set for the campaignName property.
    */
    public function setCampaignName(?AdCampaignName $value): void {
        $this->getBackingStore()->set('campaignName', $value);
    }

    /**
     * Sets the clicks property value. How often the ads were clicked; unknown when omitted
     * @param AdSpendCount|null $value Value to set for the clicks property.
    */
    public function setClicks(?AdSpendCount $value): void {
        $this->getBackingStore()->set('clicks', $value);
    }

    /**
     * Sets the currency property value. The currency of `spend`
     * @param string|null $value Value to set for the currency property.
    */
    public function setCurrency(?string $value): void {
        $this->getBackingStore()->set('currency', $value);
    }

    /**
     * Sets the day property value. The day, in the ad account's own time zone
     * @param Date|null $value Value to set for the day property.
    */
    public function setDay(?Date $value): void {
        $this->getBackingStore()->set('day', $value);
    }

    /**
     * Sets the impressions property value. How often the ads were shown; unknown when omitted
     * @param AdSpendCount|null $value Value to set for the impressions property.
    */
    public function setImpressions(?AdSpendCount $value): void {
        $this->getBackingStore()->set('impressions', $value);
    }

    /**
     * Sets the spend property value. What the campaign spent that day, a decimal in the main unit of the currency with no more placesthan the currency has: `12.50` for USD, `1250` for JPY. Never negative
     * @param string|null $value Value to set for the spend property.
    */
    public function setSpend(?string $value): void {
        $this->getBackingStore()->set('spend', $value);
    }

}
