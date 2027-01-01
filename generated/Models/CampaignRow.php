<?php

namespace Sphericon\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Store\BackedModel;
use Microsoft\Kiota\Abstractions\Store\BackingStore;
use Microsoft\Kiota\Abstractions\Store\BackingStoreFactorySingleton;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

/**
 * A row of the report of campaigns
*/
class CampaignRow implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new CampaignRow and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CampaignRow
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CampaignRow {
        return new CampaignRow();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        $val = $this->getBackingStore()->get('additionalData');
        if (is_null($val) || is_array($val)) {
            /** @var array<string, mixed>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'additionalData'");
    }

    /**
     * Gets the BackingStore property value. Stores model information.
     * @return BackingStore
    */
    public function getBackingStore(): BackingStore {
        return $this->backingStore;
    }

    /**
     * Gets the campaignId property value. The campaign's id at its platform; null when only its name is known, or the row is of no campaign
     * @return CampaignRow_campaignId|null
    */
    public function getCampaignId(): ?CampaignRow_campaignId {
        $val = $this->getBackingStore()->get('campaignId');
        if (is_null($val) || $val instanceof CampaignRow_campaignId) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'campaignId'");
    }

    /**
     * Gets the campaignName property value. The campaign's name; null when only its id is known, or the row is of no campaign
     * @return CampaignRow_campaignName|null
    */
    public function getCampaignName(): ?CampaignRow_campaignName {
        $val = $this->getBackingStore()->get('campaignName');
        if (is_null($val) || $val instanceof CampaignRow_campaignName) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'campaignName'");
    }

    /**
     * Gets the clicks property value. How often the ads were clicked, as far as known; null when unknown
     * @return CampaignRow_clicks|null
    */
    public function getClicks(): ?CampaignRow_clicks {
        $val = $this->getBackingStore()->get('clicks');
        if (is_null($val) || $val instanceof CampaignRow_clicks) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'clicks'");
    }

    /**
     * Gets the costOfNewBuyer property value. Spend ÷ new buyers, in the Reporting currency; null with no new buyer, or unless all the spend is in it
     * @return MoneyAmount|null
    */
    public function getCostOfNewBuyer(): ?MoneyAmount {
        $val = $this->getBackingStore()->get('costOfNewBuyer');
        if (is_null($val) || $val instanceof MoneyAmount) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'costOfNewBuyer'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'campaignId' => fn(ParseNode $n) => $o->setCampaignId($n->getObjectValue([CampaignRow_campaignId::class, 'createFromDiscriminatorValue'])),
            'campaignName' => fn(ParseNode $n) => $o->setCampaignName($n->getObjectValue([CampaignRow_campaignName::class, 'createFromDiscriminatorValue'])),
            'clicks' => fn(ParseNode $n) => $o->setClicks($n->getObjectValue([CampaignRow_clicks::class, 'createFromDiscriminatorValue'])),
            'costOfNewBuyer' => fn(ParseNode $n) => $o->setCostOfNewBuyer($n->getObjectValue([MoneyAmount::class, 'createFromDiscriminatorValue'])),
            'impressions' => fn(ParseNode $n) => $o->setImpressions($n->getObjectValue([CampaignRow_impressions::class, 'createFromDiscriminatorValue'])),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(CampaignRowKind::class)),
            'nameShared' => fn(ParseNode $n) => $o->setNameShared($n->getBooleanValue()),
            'newBuyers' => fn(ParseNode $n) => $o->setNewBuyers($n->getIntegerValue()),
            'newContacts' => fn(ParseNode $n) => $o->setNewContacts($n->getIntegerValue()),
            'orders' => fn(ParseNode $n) => $o->setOrders($n->getIntegerValue()),
            'overlap' => fn(ParseNode $n) => $o->setOverlap($n->getObjectValue([CampaignOverlap::class, 'createFromDiscriminatorValue'])),
            'returnOnAdSpend' => fn(ParseNode $n) => $o->setReturnOnAdSpend($n->getObjectValue([CampaignRow_returnOnAdSpend::class, 'createFromDiscriminatorValue'])),
            'revenue' => fn(ParseNode $n) => $o->setRevenue($n->getStringValue()),
            'spend' => fn(ParseNode $n) => $o->setSpend($n->getCollectionOfObjectValues([CampaignAmount::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the impressions property value. How often the ads were shown, as far as known; null when unknown
     * @return CampaignRow_impressions|null
    */
    public function getImpressions(): ?CampaignRow_impressions {
        $val = $this->getBackingStore()->get('impressions');
        if (is_null($val) || $val instanceof CampaignRow_impressions) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'impressions'");
    }

    /**
     * Gets the kind property value. What a row of the report of campaigns is of
     * @return CampaignRowKind|null
    */
    public function getKind(): ?CampaignRowKind {
        $val = $this->getBackingStore()->get('kind');
        if (is_null($val) || $val instanceof CampaignRowKind) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'kind'");
    }

    /**
     * Gets the nameShared property value. Several campaigns have this name, and visits gave it without `utm_id`. What came by it is in the row of thename; with an Order there, `costOfNewBuyer` and `returnOnAdSpend` of all of them are null. Add `utm_id` to the links
     * @return bool|null
    */
    public function getNameShared(): ?bool {
        $val = $this->getBackingStore()->get('nameShared');
        if (is_null($val) || is_bool($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'nameShared'");
    }

    /**
     * Gets the newBuyers property value. Contacts whose first Order ever was placed in the period
     * @return int|null
    */
    public function getNewBuyers(): ?int {
        $val = $this->getBackingStore()->get('newBuyers');
        if (is_null($val) || is_int($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'newBuyers'");
    }

    /**
     * Gets the newContacts property value. Contacts whose first source came in the period
     * @return int|null
    */
    public function getNewContacts(): ?int {
        $val = $this->getBackingStore()->get('newContacts');
        if (is_null($val) || is_int($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'newContacts'");
    }

    /**
     * Gets the orders property value. Orders placed in the period, in the Reporting currency
     * @return int|null
    */
    public function getOrders(): ?int {
        $val = $this->getBackingStore()->get('orders');
        if (is_null($val) || is_int($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'orders'");
    }

    /**
     * Gets the overlap property value. The spend may be counted twice on these days; null with none
     * @return CampaignOverlap|null
    */
    public function getOverlap(): ?CampaignOverlap {
        $val = $this->getBackingStore()->get('overlap');
        if (is_null($val) || $val instanceof CampaignOverlap) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'overlap'");
    }

    /**
     * Gets the returnOnAdSpend property value. Revenue ÷ spend; null unless all the spend is in the Reporting currency and above zero
     * @return CampaignRow_returnOnAdSpend|null
    */
    public function getReturnOnAdSpend(): ?CampaignRow_returnOnAdSpend {
        $val = $this->getBackingStore()->get('returnOnAdSpend');
        if (is_null($val) || $val instanceof CampaignRow_returnOnAdSpend) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'returnOnAdSpend'");
    }

    /**
     * Gets the revenue property value. What those Orders came to, less their refunds and cancellations to date, in the Reporting currency
     * @return string|null
    */
    public function getRevenue(): ?string {
        $val = $this->getBackingStore()->get('revenue');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'revenue'");
    }

    /**
     * Gets the spend property value. What was spent, by currency. Empty when unknown, which is not zero.
     * @return array<CampaignAmount>|null
    */
    public function getSpend(): ?array {
        $val = $this->getBackingStore()->get('spend');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, CampaignAmount::class);
            /** @var array<CampaignAmount>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'spend'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('campaignId', $this->getCampaignId());
        $writer->writeObjectValue('campaignName', $this->getCampaignName());
        $writer->writeObjectValue('clicks', $this->getClicks());
        $writer->writeObjectValue('costOfNewBuyer', $this->getCostOfNewBuyer());
        $writer->writeObjectValue('impressions', $this->getImpressions());
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeBooleanValue('nameShared', $this->getNameShared());
        $writer->writeIntegerValue('newBuyers', $this->getNewBuyers());
        $writer->writeIntegerValue('newContacts', $this->getNewContacts());
        $writer->writeIntegerValue('orders', $this->getOrders());
        $writer->writeObjectValue('overlap', $this->getOverlap());
        $writer->writeObjectValue('returnOnAdSpend', $this->getReturnOnAdSpend());
        $writer->writeStringValue('revenue', $this->getRevenue());
        $writer->writeCollectionOfObjectValues('spend', $this->getSpend());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->getBackingStore()->set('additionalData', $value);
    }

    /**
     * Sets the BackingStore property value. Stores model information.
     * @param BackingStore $value Value to set for the BackingStore property.
    */
    public function setBackingStore(BackingStore $value): void {
        $this->backingStore = $value;
    }

    /**
     * Sets the campaignId property value. The campaign's id at its platform; null when only its name is known, or the row is of no campaign
     * @param CampaignRow_campaignId|null $value Value to set for the campaignId property.
    */
    public function setCampaignId(?CampaignRow_campaignId $value): void {
        $this->getBackingStore()->set('campaignId', $value);
    }

    /**
     * Sets the campaignName property value. The campaign's name; null when only its id is known, or the row is of no campaign
     * @param CampaignRow_campaignName|null $value Value to set for the campaignName property.
    */
    public function setCampaignName(?CampaignRow_campaignName $value): void {
        $this->getBackingStore()->set('campaignName', $value);
    }

    /**
     * Sets the clicks property value. How often the ads were clicked, as far as known; null when unknown
     * @param CampaignRow_clicks|null $value Value to set for the clicks property.
    */
    public function setClicks(?CampaignRow_clicks $value): void {
        $this->getBackingStore()->set('clicks', $value);
    }

    /**
     * Sets the costOfNewBuyer property value. Spend ÷ new buyers, in the Reporting currency; null with no new buyer, or unless all the spend is in it
     * @param MoneyAmount|null $value Value to set for the costOfNewBuyer property.
    */
    public function setCostOfNewBuyer(?MoneyAmount $value): void {
        $this->getBackingStore()->set('costOfNewBuyer', $value);
    }

    /**
     * Sets the impressions property value. How often the ads were shown, as far as known; null when unknown
     * @param CampaignRow_impressions|null $value Value to set for the impressions property.
    */
    public function setImpressions(?CampaignRow_impressions $value): void {
        $this->getBackingStore()->set('impressions', $value);
    }

    /**
     * Sets the kind property value. What a row of the report of campaigns is of
     * @param CampaignRowKind|null $value Value to set for the kind property.
    */
    public function setKind(?CampaignRowKind $value): void {
        $this->getBackingStore()->set('kind', $value);
    }

    /**
     * Sets the nameShared property value. Several campaigns have this name, and visits gave it without `utm_id`. What came by it is in the row of thename; with an Order there, `costOfNewBuyer` and `returnOnAdSpend` of all of them are null. Add `utm_id` to the links
     * @param bool|null $value Value to set for the nameShared property.
    */
    public function setNameShared(?bool $value): void {
        $this->getBackingStore()->set('nameShared', $value);
    }

    /**
     * Sets the newBuyers property value. Contacts whose first Order ever was placed in the period
     * @param int|null $value Value to set for the newBuyers property.
    */
    public function setNewBuyers(?int $value): void {
        $this->getBackingStore()->set('newBuyers', $value);
    }

    /**
     * Sets the newContacts property value. Contacts whose first source came in the period
     * @param int|null $value Value to set for the newContacts property.
    */
    public function setNewContacts(?int $value): void {
        $this->getBackingStore()->set('newContacts', $value);
    }

    /**
     * Sets the orders property value. Orders placed in the period, in the Reporting currency
     * @param int|null $value Value to set for the orders property.
    */
    public function setOrders(?int $value): void {
        $this->getBackingStore()->set('orders', $value);
    }

    /**
     * Sets the overlap property value. The spend may be counted twice on these days; null with none
     * @param CampaignOverlap|null $value Value to set for the overlap property.
    */
    public function setOverlap(?CampaignOverlap $value): void {
        $this->getBackingStore()->set('overlap', $value);
    }

    /**
     * Sets the returnOnAdSpend property value. Revenue ÷ spend; null unless all the spend is in the Reporting currency and above zero
     * @param CampaignRow_returnOnAdSpend|null $value Value to set for the returnOnAdSpend property.
    */
    public function setReturnOnAdSpend(?CampaignRow_returnOnAdSpend $value): void {
        $this->getBackingStore()->set('returnOnAdSpend', $value);
    }

    /**
     * Sets the revenue property value. What those Orders came to, less their refunds and cancellations to date, in the Reporting currency
     * @param string|null $value Value to set for the revenue property.
    */
    public function setRevenue(?string $value): void {
        $this->getBackingStore()->set('revenue', $value);
    }

    /**
     * Sets the spend property value. What was spent, by currency. Empty when unknown, which is not zero.
     * @param array<CampaignAmount>|null $value Value to set for the spend property.
    */
    public function setSpend(?array $value): void {
        $this->getBackingStore()->set('spend', $value);
    }

}
