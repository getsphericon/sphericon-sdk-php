<?php

namespace Sphericon\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Store\BackedModel;
use Microsoft\Kiota\Abstractions\Store\BackingStore;
use Microsoft\Kiota\Abstractions\Store\BackingStoreFactorySingleton;
use Microsoft\Kiota\Abstractions\Types\Date;

/**
 * What one advertising campaign spent on one day, as one origin gave it
*/
class AdSpendResource implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new AdSpendResource and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AdSpendResource
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AdSpendResource {
        return new AdSpendResource();
    }

    /**
     * Gets the accountId property value. The ad account; null when the origin named none
     * @return AdSpendResource_accountId|null
    */
    public function getAccountId(): ?AdSpendResource_accountId {
        $val = $this->getBackingStore()->get('accountId');
        if (is_null($val) || $val instanceof AdSpendResource_accountId) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'accountId'");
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
     * Gets the campaignId property value. The campaign's id at its platform; null when the origin gave only the name
     * @return AdSpendResource_campaignId|null
    */
    public function getCampaignId(): ?AdSpendResource_campaignId {
        $val = $this->getBackingStore()->get('campaignId');
        if (is_null($val) || $val instanceof AdSpendResource_campaignId) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'campaignId'");
    }

    /**
     * Gets the campaignName property value. The campaign's name; null when the origin gave only the id
     * @return AdSpendResource_campaignName|null
    */
    public function getCampaignName(): ?AdSpendResource_campaignName {
        $val = $this->getBackingStore()->get('campaignName');
        if (is_null($val) || $val instanceof AdSpendResource_campaignName) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'campaignName'");
    }

    /**
     * Gets the clicks property value. How often the ads were clicked; null when unknown
     * @return AdSpendResource_clicks|null
    */
    public function getClicks(): ?AdSpendResource_clicks {
        $val = $this->getBackingStore()->get('clicks');
        if (is_null($val) || $val instanceof AdSpendResource_clicks) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'clicks'");
    }

    /**
     * Gets the createdAt property value. Creation timestamp
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        $val = $this->getBackingStore()->get('createdAt');
        if (is_null($val) || $val instanceof DateTime) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'createdAt'");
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
            'accountId' => fn(ParseNode $n) => $o->setAccountId($n->getObjectValue([AdSpendResource_accountId::class, 'createFromDiscriminatorValue'])),
            'campaignId' => fn(ParseNode $n) => $o->setCampaignId($n->getObjectValue([AdSpendResource_campaignId::class, 'createFromDiscriminatorValue'])),
            'campaignName' => fn(ParseNode $n) => $o->setCampaignName($n->getObjectValue([AdSpendResource_campaignName::class, 'createFromDiscriminatorValue'])),
            'clicks' => fn(ParseNode $n) => $o->setClicks($n->getObjectValue([AdSpendResource_clicks::class, 'createFromDiscriminatorValue'])),
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'currency' => fn(ParseNode $n) => $o->setCurrency($n->getStringValue()),
            'day' => fn(ParseNode $n) => $o->setDay($n->getDateValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'impressions' => fn(ParseNode $n) => $o->setImpressions($n->getObjectValue([AdSpendResource_impressions::class, 'createFromDiscriminatorValue'])),
            'origin' => fn(ParseNode $n) => $o->setOrigin($n->getEnumValue(AdSpendOrigin::class)),
            'spend' => fn(ParseNode $n) => $o->setSpend($n->getStringValue()),
            'updatedAt' => fn(ParseNode $n) => $o->setUpdatedAt($n->getDateTimeValue()),
        ];
    }

    /**
     * Gets the id property value. Unique identifier: it stays when the row is sent again
     * @return string|null
    */
    public function getId(): ?string {
        $val = $this->getBackingStore()->get('id');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'id'");
    }

    /**
     * Gets the impressions property value. How often the ads were shown; null when unknown
     * @return AdSpendResource_impressions|null
    */
    public function getImpressions(): ?AdSpendResource_impressions {
        $val = $this->getBackingStore()->get('impressions');
        if (is_null($val) || $val instanceof AdSpendResource_impressions) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'impressions'");
    }

    /**
     * Gets the origin property value. Where the row came from. Rows of two origins stand side by side, unless a Connection replaces the others
     * @return AdSpendOrigin|null
    */
    public function getOrigin(): ?AdSpendOrigin {
        $val = $this->getBackingStore()->get('origin');
        if (is_null($val) || $val instanceof AdSpendOrigin) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'origin'");
    }

    /**
     * Gets the spend property value. What the campaign spent that day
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
     * Gets the updatedAt property value. Last update timestamp
     * @return DateTime|null
    */
    public function getUpdatedAt(): ?DateTime {
        $val = $this->getBackingStore()->get('updatedAt');
        if (is_null($val) || $val instanceof DateTime) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'updatedAt'");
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
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('currency', $this->getCurrency());
        $writer->writeDateValue('day', $this->getDay());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeObjectValue('impressions', $this->getImpressions());
        $writer->writeEnumValue('origin', $this->getOrigin());
        $writer->writeStringValue('spend', $this->getSpend());
        $writer->writeDateTimeValue('updatedAt', $this->getUpdatedAt());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the accountId property value. The ad account; null when the origin named none
     * @param AdSpendResource_accountId|null $value Value to set for the accountId property.
    */
    public function setAccountId(?AdSpendResource_accountId $value): void {
        $this->getBackingStore()->set('accountId', $value);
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
     * Sets the campaignId property value. The campaign's id at its platform; null when the origin gave only the name
     * @param AdSpendResource_campaignId|null $value Value to set for the campaignId property.
    */
    public function setCampaignId(?AdSpendResource_campaignId $value): void {
        $this->getBackingStore()->set('campaignId', $value);
    }

    /**
     * Sets the campaignName property value. The campaign's name; null when the origin gave only the id
     * @param AdSpendResource_campaignName|null $value Value to set for the campaignName property.
    */
    public function setCampaignName(?AdSpendResource_campaignName $value): void {
        $this->getBackingStore()->set('campaignName', $value);
    }

    /**
     * Sets the clicks property value. How often the ads were clicked; null when unknown
     * @param AdSpendResource_clicks|null $value Value to set for the clicks property.
    */
    public function setClicks(?AdSpendResource_clicks $value): void {
        $this->getBackingStore()->set('clicks', $value);
    }

    /**
     * Sets the createdAt property value. Creation timestamp
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->getBackingStore()->set('createdAt', $value);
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
     * Sets the id property value. Unique identifier: it stays when the row is sent again
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->getBackingStore()->set('id', $value);
    }

    /**
     * Sets the impressions property value. How often the ads were shown; null when unknown
     * @param AdSpendResource_impressions|null $value Value to set for the impressions property.
    */
    public function setImpressions(?AdSpendResource_impressions $value): void {
        $this->getBackingStore()->set('impressions', $value);
    }

    /**
     * Sets the origin property value. Where the row came from. Rows of two origins stand side by side, unless a Connection replaces the others
     * @param AdSpendOrigin|null $value Value to set for the origin property.
    */
    public function setOrigin(?AdSpendOrigin $value): void {
        $this->getBackingStore()->set('origin', $value);
    }

    /**
     * Sets the spend property value. What the campaign spent that day
     * @param string|null $value Value to set for the spend property.
    */
    public function setSpend(?string $value): void {
        $this->getBackingStore()->set('spend', $value);
    }

    /**
     * Sets the updatedAt property value. Last update timestamp
     * @param DateTime|null $value Value to set for the updatedAt property.
    */
    public function setUpdatedAt(?DateTime $value): void {
        $this->getBackingStore()->set('updatedAt', $value);
    }

}
