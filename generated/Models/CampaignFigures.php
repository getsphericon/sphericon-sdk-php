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
 * What campaigns cost and brought in the period
*/
class CampaignFigures implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new CampaignFigures and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CampaignFigures
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CampaignFigures {
        return new CampaignFigures();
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
     * Gets the clicks property value. How often the ads were clicked, as far as known; null when unknown
     * @return CampaignFigures_clicks|null
    */
    public function getClicks(): ?CampaignFigures_clicks {
        $val = $this->getBackingStore()->get('clicks');
        if (is_null($val) || $val instanceof CampaignFigures_clicks) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'clicks'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'clicks' => fn(ParseNode $n) => $o->setClicks($n->getObjectValue([CampaignFigures_clicks::class, 'createFromDiscriminatorValue'])),
            'impressions' => fn(ParseNode $n) => $o->setImpressions($n->getObjectValue([CampaignFigures_impressions::class, 'createFromDiscriminatorValue'])),
            'newBuyers' => fn(ParseNode $n) => $o->setNewBuyers($n->getIntegerValue()),
            'newContacts' => fn(ParseNode $n) => $o->setNewContacts($n->getIntegerValue()),
            'orders' => fn(ParseNode $n) => $o->setOrders($n->getIntegerValue()),
            'revenue' => fn(ParseNode $n) => $o->setRevenue($n->getStringValue()),
            'spend' => fn(ParseNode $n) => $o->setSpend($n->getCollectionOfObjectValues([CampaignAmount::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the impressions property value. How often the ads were shown, as far as known; null when unknown
     * @return CampaignFigures_impressions|null
    */
    public function getImpressions(): ?CampaignFigures_impressions {
        $val = $this->getBackingStore()->get('impressions');
        if (is_null($val) || $val instanceof CampaignFigures_impressions) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'impressions'");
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
        $writer->writeObjectValue('clicks', $this->getClicks());
        $writer->writeObjectValue('impressions', $this->getImpressions());
        $writer->writeIntegerValue('newBuyers', $this->getNewBuyers());
        $writer->writeIntegerValue('newContacts', $this->getNewContacts());
        $writer->writeIntegerValue('orders', $this->getOrders());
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
     * Sets the clicks property value. How often the ads were clicked, as far as known; null when unknown
     * @param CampaignFigures_clicks|null $value Value to set for the clicks property.
    */
    public function setClicks(?CampaignFigures_clicks $value): void {
        $this->getBackingStore()->set('clicks', $value);
    }

    /**
     * Sets the impressions property value. How often the ads were shown, as far as known; null when unknown
     * @param CampaignFigures_impressions|null $value Value to set for the impressions property.
    */
    public function setImpressions(?CampaignFigures_impressions $value): void {
        $this->getBackingStore()->set('impressions', $value);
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
